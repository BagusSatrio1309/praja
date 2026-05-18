<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KelompokShift;
use App\Models\Jabatan;
use App\Models\Pegawai;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Jadwal;
use Carbon\Carbon;

class KelompokShiftController extends Controller
{
    /**
     * Tampilkan daftar kelompok shift
     */
    public function index()
    {
        $kelompokShift = KelompokShift::with(['jabatan', 'pegawai'])
            ->withCount(['pegawai', 'jadwal'])
            ->orderBy('jabatan_id')
            ->orderBy('nama_kelompok')
            ->paginate(20);

        return view('admin.jadwal-pegawai.kelompok_shift.index', compact('kelompokShift'));
    }

    public function create(Request $request)
    {
        $jabatans = Jabatan::orderBy('nama_jabatan')->get();
        
        // Ambil jabatan yang dipilih dari query string
        $selectedJabatan = $request->input('jabatan_id');
        $pegawais = collect(); // Default kosong
        
        // Jika jabatan sudah dipilih, load pegawainya
        if ($selectedJabatan) {
            $pegawais = Pegawai::where('jabatan_id', $selectedJabatan)
                ->where('status_pekerja', 'shift')
                ->whereNull('kelompok_shift_id')
                ->orderBy('nama_pegawai')
                ->get();
        }
        
        return view('admin.jadwal-pegawai.kelompok_shift.create', compact('jabatans', 'pegawais', 'selectedJabatan'));
    }

public function store(Request $request)
{
    $request->validate([
        'jabatan_id' => 'required|exists:jabatans,id',
        'nama_kelompok' => [
            'required',
            'string',
            'max:50',
            function ($attribute, $value, $fail) use ($request) {
                $exists = KelompokShift::where('nama_kelompok', $value)
                    ->where('jabatan_id', $request->jabatan_id)
                    ->exists();
                if ($exists) {
                    $fail("Nama kelompok '{$value}' sudah digunakan untuk jabatan ini.");
                }
            },
        ],
        'pegawai_ids' => 'nullable|array|max:2', // Ubah jadi nullable, hapus min:2
        'pegawai_ids.*' => 'exists:pegawais,no_id_card'
    ], [
        'pegawai_ids.max' => 'Kelompok shift hanya boleh memiliki maksimal 2 pegawai.',
        'nama_kelompok.max' => 'Nama kelompok maksimal 50 karakter.',
    ]);

    DB::beginTransaction();
    try {
        // Buat kelompok shift dulu
        $kelompokShift = KelompokShift::create([
            'jabatan_id' => $request->jabatan_id,
            'nama_kelompok' => $request->nama_kelompok
        ]);

        // Assign pegawai ke kelompok JIKA ada yang dipilih
        $assignedCount = 0;
        if ($request->has('pegawai_ids') && !empty($request->pegawai_ids)) {
            $validPegawais = Pegawai::whereIn('no_id_card', $request->pegawai_ids)
                ->where('status_pekerja', 'shift')
                ->where('jabatan_id', $request->jabatan_id)
                ->whereNull('kelompok_shift_id')
                ->get();

            foreach ($validPegawais as $pegawai) {
                $pegawai->update(['kelompok_shift_id' => $kelompokShift->id]);
                $assignedCount++;
            }

            if ($assignedCount > 0) {
                Log::info("Kelompok shift '{$kelompokShift->nama_kelompok}' dibuat dengan {$assignedCount} pegawai: " . 
                    $validPegawais->pluck('nama_pegawai')->implode(', '));
            }
        }

        DB::commit();

        $message = $assignedCount > 0 
            ? "Kelompok '{$kelompokShift->nama_kelompok}' berhasil dibuat dengan {$assignedCount} pegawai."
            : "Kelompok '{$kelompokShift->nama_kelompok}' berhasil dibuat tanpa anggota.";

        return redirect()->route('admin.kelompok-shift.index')
            ->with('success', $message);
            
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error creating kelompok shift: ' . $e->getMessage());
        return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
    }
}

    public function show($id)
    {
        $kelompokShift = KelompokShift::with(['jabatan', 'pegawai.jabatan'])
            ->withCount(['pegawai', 'jadwal'])
            ->findOrFail($id);

        // Statistik kelompok
        $stats = [
            'total_anggota' => $kelompokShift->pegawai_count,
            'total_jadwal' => $kelompokShift->jadwal_count,
            'anggota_laki' => $kelompokShift->pegawai()->where('jenis_kelamin', 'L')->count(),
            'anggota_perempuan' => $kelompokShift->pegawai()->where('jenis_kelamin', 'P')->count(),
        ];

        return view('admin.jadwal-pegawai.kelompok_shift.show', compact('kelompokShift', 'stats'));
    }

    public function edit($id)
{
    $kelompokShift = KelompokShift::with(['jabatan', 'pegawai'])->findOrFail($id);
    $jabatans = Jabatan::orderBy('nama_jabatan')->get();
    
    // Ambil pegawai yang tersedia untuk ditambahkan (jika anggota < 2)
    $availablePegawais = collect();
    if ($kelompokShift->pegawai->count() < 2) {
        $availablePegawais = Pegawai::where('jabatan_id', $kelompokShift->jabatan_id)
            ->where('status_pekerja', 'shift')
            ->whereNull('kelompok_shift_id')
            ->orderBy('nama_pegawai')
            ->get();
    }

    return view('admin.jadwal-pegawai.kelompok_shift.edit', compact('kelompokShift', 'jabatans', 'availablePegawais'));
}


    public function update(Request $request, $id)
{
    $kelompokShift = KelompokShift::withCount(['pegawai', 'jadwal'])->findOrFail($id);

    $request->validate([
        'jabatan_id' => 'required|exists:jabatans,id',
        'nama_kelompok' => [
            'required',
            'string',
            'max:50',
            function ($attribute, $value, $fail) use ($request, $id) {
                $exists = KelompokShift::where('nama_kelompok', $value)
                    ->where('jabatan_id', $request->jabatan_id)
                    ->where('id', '!=', $id)
                    ->exists();
                if ($exists) {
                    $fail("Nama kelompok '{$value}' sudah digunakan untuk jabatan ini.");
                }
            },
        ],
        'pegawai_ids' => 'nullable|array|max:2',
        'pegawai_ids.*' => 'exists:pegawais,no_id_card'
    ], [
        'pegawai_ids.max' => 'Kelompok shift hanya boleh memiliki maksimal 2 pegawai.',
        'nama_kelompok.max' => 'Nama kelompok maksimal 50 karakter.',
    ]);

    DB::beginTransaction();
    try {
        // Cegah ganti jabatan jika sudah ada anggota atau jadwal
        if ($kelompokShift->jabatan_id != $request->jabatan_id) {
            if ($kelompokShift->pegawai_count > 0 || $kelompokShift->jadwal_count > 0) {
                return back()->withErrors(['error' => 'Tidak bisa ubah jabatan karena sudah ada anggota atau jadwal.']);
            }
        }

        $kelompokShift->update($request->only('jabatan_id', 'nama_kelompok'));

        // Proses penambahan anggota baru (jika ada)
        if ($request->has('pegawai_ids') && is_array($request->pegawai_ids)) {
            $currentCount = $kelompokShift->pegawai()->count();
            $maxCanAdd = 2 - $currentCount;
            
            if (count($request->pegawai_ids) > $maxCanAdd) {
                DB::rollBack();
                return back()->withErrors(['error' => "Hanya bisa menambah maksimal {$maxCanAdd} pegawai lagi."]);
            }
            
            // Validasi pegawai yang akan ditambahkan
            $validPegawais = Pegawai::whereIn('no_id_card', $request->pegawai_ids)
                ->where('status_pekerja', 'shift')
                ->where('jabatan_id', $kelompokShift->jabatan_id)
                ->whereNull('kelompok_shift_id')
                ->get();

            if ($validPegawais->count() != count($request->pegawai_ids)) {
                DB::rollBack();
                return back()->withErrors(['error' => 'Beberapa pegawai tidak valid atau sudah memiliki kelompok.']);
            }

            // Tambahkan pegawai ke kelompok
            foreach ($validPegawais as $pegawai) {
                $pegawai->update(['kelompok_shift_id' => $kelompokShift->id]);
            }

            DB::commit();
            
            Log::info("Kelompok shift '{$kelompokShift->nama_kelompok}' diperbarui dan menambahkan {$validPegawais->count()} anggota baru");

            return redirect()->route('admin.kelompok-shift.index')
                ->with('success', "Kelompok shift '{$kelompokShift->nama_kelompok}' berhasil diperbarui dan menambahkan {$validPegawais->count()} anggota baru!");
        }

        DB::commit();
        
        Log::info("Kelompok shift '{$kelompokShift->nama_kelompok}' diperbarui");

        return redirect()->route('admin.kelompok-shift.index')
            ->with('success', "Kelompok shift '{$kelompokShift->nama_kelompok}' berhasil diperbarui!");
            
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error updating kelompok shift: ' . $e->getMessage());
        return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
    }
}

public function formSwap(Request $request)
{
    $jabatans = Jabatan::all();
    $selectedJabatan = $request->jabatan_id;

    $today = now()->toDateString();

    $pegawaisShift = Pegawai::with(['jabatan', 'kelompokShift'])
        ->where('status_pekerja', 'shift')
        ->whereNotNull('kelompok_shift_id')

        // filter jabatan
        ->when($selectedJabatan, function ($q) use ($selectedJabatan) {
            $q->where('jabatan_id', $selectedJabatan);
        })

        // hanya pegawai yang punya jadwal HARI INI atau SETELAHNYA
        ->whereExists(function ($query) use ($today) {
            $query->select(DB::raw(1))
                ->from('jadwal')
                ->whereColumn(
                    'jadwal.pegawai_no_id_card',
                    'pegawais.no_id_card'
                )
                ->whereDate('jadwal.tanggal', '>=', $today);
        })

        ->orderBy('jabatan_id')
        ->orderBy('kelompok_shift_id')
        ->orderBy('nama_pegawai')
        ->get();

    return view(
        'admin.jadwal-pegawai.kelompok_shift.swap',
        compact(
            'jabatans',
            'pegawaisShift',
            'selectedJabatan'
        )
    );
}

    /**
     * Proses SWAP pegawai antar kelompok
     */
    public function swap(Request $request)
{
    $request->validate([
        'pegawai_1' => 'required|exists:pegawais,no_id_card|different:pegawai_2',
        'pegawai_2' => 'required|exists:pegawais,no_id_card|different:pegawai_1',
        'tanggal_swap' => 'required|date|after_or_equal:today',
    ], [
        'pegawai_1.required' => 'Pegawai 1 harus dipilih.',
        'pegawai_1.exists' => 'Pegawai 1 tidak valid.',
        'pegawai_1.different' => 'Pegawai harus berbeda.',

        'pegawai_2.required' => 'Pegawai 2 harus dipilih.',
        'pegawai_2.exists' => 'Pegawai 2 tidak valid.',
        'pegawai_2.different' => 'Pegawai harus berbeda.',

        'tanggal_swap.required' => 'Tanggal swap wajib diisi.',
        'tanggal_swap.date' => 'Format tanggal tidak valid.',
    ]);

    DB::beginTransaction();

    try {

        // Ambil pegawai
        $pegawai1 = Pegawai::with(['jabatan', 'kelompokShift'])
            ->where('no_id_card', $request->pegawai_1)
            ->where('status_pekerja', 'shift')
            ->firstOrFail();

        $pegawai2 = Pegawai::with(['jabatan', 'kelompokShift'])
            ->where('no_id_card', $request->pegawai_2)
            ->where('status_pekerja', 'shift')
            ->firstOrFail();

        // VALIDASI JABATAN
        if ($pegawai1->jabatan_id !== $pegawai2->jabatan_id) {
            return back()->withErrors([
                'error' => 'Swap hanya bisa dilakukan untuk pegawai dengan jabatan yang sama.'
            ]);
        }

        $tanggal = Carbon::parse($request->tanggal_swap)->format('Y-m-d');

        // Ambil jadwal pegawai pada tanggal tersebut
        $jadwal1 = Jadwal::with('jenisShift')
            ->where('pegawai_no_id_card', $pegawai1->no_id_card)
            ->whereDate('tanggal', $tanggal)
            ->first();

        $jadwal2 = Jadwal::with('jenisShift')
            ->where('pegawai_no_id_card', $pegawai2->no_id_card)
            ->whereDate('tanggal', $tanggal)
            ->first();

        // VALIDASI JADWAL ADA
        if (!$jadwal1 || !$jadwal2) {
            return back()->withErrors([
                'error' => 'Salah satu pegawai tidak memiliki jadwal pada tanggal tersebut.'
            ]);
        }

        // VALIDASI SHIFT SAMA
        if ($jadwal1->jenis_shift_id == $jadwal2->jenis_shift_id) {
            return back()->withErrors([
                'error' => 'Kedua pegawai memiliki shift yang sama sehingga tidak perlu swap.'
            ]);
        }

        // SIMPAN SHIFT SEMENTARA
        $shift1 = $jadwal1->jenis_shift_id;
        $shift2 = $jadwal2->jenis_shift_id;

        // TUKAR SHIFT
        $jadwal1->update([
            'jenis_shift_id' => $shift2
        ]);

        $jadwal2->update([
            'jenis_shift_id' => $shift1
        ]);

        DB::commit();

        Log::info(
            "Swap jadwal berhasil: {$pegawai1->nama_pegawai} ({$jadwal1->jenisShift->kode_shift}) ".
            "<-> {$pegawai2->nama_pegawai} ({$jadwal2->jenisShift->kode_shift}) ".
            "tanggal {$tanggal}"
        );

        return redirect()
            ->route('admin.jadwal.index', [
                'bulan' => Carbon::parse($tanggal)->month,
                'tahun' => Carbon::parse($tanggal)->year,
                'jabatan_id' => $pegawai1->jabatan_id
            ])
            ->with(
                'success',
                "Berhasil swap jadwal {$pegawai1->nama_pegawai} dan {$pegawai2->nama_pegawai} pada tanggal "
                . Carbon::parse($tanggal)->format('d-m-Y')
            );

    } catch (\Exception $e) {

        DB::rollBack();

        Log::error('Error swap jadwal: ' . $e->getMessage());

        return back()->withErrors([
            'error' => 'Terjadi kesalahan: ' . $e->getMessage()
        ]);
    }
}
    
    public function removeMember($id, $pegawaiId)
    {
        $kelompokShift = KelompokShift::findOrFail($id);
        $pegawai = Pegawai::where('no_id_card', $pegawaiId)
            ->where('kelompok_shift_id', $id)
            ->firstOrFail();

        try {
            $pegawai->update(['kelompok_shift_id' => null]);
            
            Log::info("Pegawai '{$pegawai->nama_pegawai}' dikeluarkan dari kelompok '{$kelompokShift->nama_kelompok}'");

            return back()->with('success', "Pegawai '{$pegawai->nama_pegawai}' berhasil dikeluarkan dari kelompok.");
        } catch (\Exception $e) {
            Log::error('Error removing member: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    /**
     * Hapus kelompok shift
     */
    public function destroy($id)
    {
        $kelompokShift = KelompokShift::withCount(['pegawai', 'jadwal'])->findOrFail($id);

        if ($kelompokShift->pegawai_count > 0) {
            return back()->with('error', "Kelompok masih memiliki anggota. Silakan kosongkan terlebih dahulu.");
        }

        if ($kelompokShift->jadwal_count > 0) {
            return back()->with('error', "Kelompok masih digunakan di jadwal.");
        }

        try {
            $nama = $kelompokShift->nama_kelompok;
            $kelompokShift->delete();
            return redirect()->route('admin.kelompok-shift.index')->with('success', "Kelompok '{$nama}' berhasil dihapus!");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }
}