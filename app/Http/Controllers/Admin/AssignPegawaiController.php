<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use App\Models\Jabatan;
use App\Models\KelompokShift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AssignPegawaiController extends Controller
{
    /**
     * Tampilkan daftar pegawai shift dan kelompok mereka
     */
    public function index(Request $request)
    {
        $jabatans = Jabatan::all();
        $selectedJabatan = $request->jabatan_id;
        $selectedStatus = $request->status;

        $pegawais = Pegawai::with(['jabatan', 'kelompokShift'])
            ->where('status_pekerja', 'shift')
            ->when($selectedJabatan, function($query) use ($selectedJabatan) {
                return $query->where('jabatan_id', $selectedJabatan);
            })
            ->when($selectedStatus, function($query) use ($selectedStatus) {
                if ($selectedStatus === 'sudah') {
                    return $query->whereNotNull('kelompok_shift_id');
                } elseif ($selectedStatus === 'belum') {
                    return $query->whereNull('kelompok_shift_id');
                }
            })
            ->orderBy('jabatan_id')
            ->orderBy('nama_pegawai')
            ->paginate(20);

        $stats = [
            'total_pegawai_shift' => Pegawai::where('status_pekerja', 'shift')->count(),
            'sudah_dikelompokkan' => Pegawai::where('status_pekerja', 'shift')->whereNotNull('kelompok_shift_id')->count(),
            'belum_dikelompokkan' => Pegawai::where('status_pekerja', 'shift')->whereNull('kelompok_shift_id')->count(),
        ];

        return view('admin.jadwal-pegawai.assign_pegawai.index', compact('pegawais', 'jabatans', 'selectedJabatan', 'selectedStatus', 'stats'));
    }

    /**
     * Form assign pegawai BATCH (Multiple pegawai sekaligus)
     */
    public function create(Request $request)
    {
        $jabatans = Jabatan::all();
        $selectedJabatan = $request->jabatan_id;

        // Ambil pegawai shift yang belum dikelompokkan
        $pegawaisBelumDikelompokkan = Pegawai::with(['jabatan'])
            ->where('status_pekerja', 'shift')
            ->whereNull('kelompok_shift_id')
            ->when($selectedJabatan, function($query) use ($selectedJabatan) {
                return $query->where('jabatan_id', $selectedJabatan);
            })
            ->orderBy('jabatan_id')
            ->orderBy('nama_pegawai')
            ->get()
            ->groupBy('jabatan_id');

        // Kelompok shift
        $kelompokShifts = KelompokShift::with('jabatan')
            ->withCount('pegawai')
            ->when($selectedJabatan, function($query) use ($selectedJabatan) {
                return $query->where('jabatan_id', $selectedJabatan);
            })
            ->orderBy('jabatan_id')
            ->orderBy('nama_kelompok')
            ->get();

        return view('admin.jadwal-pegawai.assign_pegawai.create', compact('jabatans', 'pegawaisBelumDikelompokkan', 'kelompokShifts', 'selectedJabatan'));
    }

    /**
     * Simpan assignment batch
     */
    public function store(Request $request)
    {
        $request->validate([
            'pegawai_ids' => 'required|array|min:1',
            'pegawai_ids.*' => 'exists:pegawais,no_id_card',
            'kelompok_shift_id' => 'required|exists:kelompok_shift,id'
        ]);

        $kelompokShift = KelompokShift::findOrFail($request->kelompok_shift_id);

        DB::beginTransaction();
        try {
            $success = [];
            $failed = [];

            foreach ($request->pegawai_ids as $noIdCard) {
                $pegawai = Pegawai::where('no_id_card', $noIdCard)->first();
                
                if (!$pegawai) {
                    $failed[] = "{$noIdCard} (tidak ditemukan)";
                    continue;
                }

                // Validasi status pekerja
                if ($pegawai->status_pekerja !== 'shift') {
                    $failed[] = "{$pegawai->nama_pegawai} (bukan pegawai shift)";
                    continue;
                }
                
                // Validasi jabatan
                if ($pegawai->jabatan_id !== $kelompokShift->jabatan_id) {
                    $failed[] = "{$pegawai->nama_pegawai} (beda jabatan)";
                    continue;
                }

                $pegawai->update(['kelompok_shift_id' => $request->kelompok_shift_id]);
                $success[] = $pegawai->nama_pegawai;
            }

            DB::commit();

            $totalSuccess = count($success);
            $totalFailed = count($failed);

            Log::info("Batch assign: {$totalSuccess} pegawai berhasil, {$totalFailed} gagal ke kelompok {$kelompokShift->nama_kelompok}");

            $message = "{$totalSuccess} pegawai berhasil di-assign ke {$kelompokShift->nama_kelompok}";
            
            if ($totalFailed > 0) {
                $message .= ". {$totalFailed} pegawai gagal: " . implode(', ', array_slice($failed, 0, 5));
                if ($totalFailed > 5) {
                    $message .= " dan " . ($totalFailed - 5) . " lainnya";
                }
            }

            return redirect()->route('admin.assign-pegawai.index')
                ->with('success', $message);
                
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error batch assign: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Form SWAP - Tukar kelompok 2 pegawai
     */
    public function formSwap(Request $request)
    {
        $jabatans = Jabatan::all();
        $selectedJabatan = $request->jabatan_id;

        // Ambil pegawai shift yang SUDAH dikelompokkan
        $pegawaisShift = Pegawai::with(['jabatan', 'kelompokShift'])
            ->where('status_pekerja', 'shift')
            ->whereNotNull('kelompok_shift_id')
            ->when($selectedJabatan, function($query) use ($selectedJabatan) {
                return $query->where('jabatan_id', $selectedJabatan);
            })
            ->orderBy('jabatan_id')
            ->orderBy('kelompok_shift_id')
            ->orderBy('nama_pegawai')
            ->get()
            ->groupBy('jabatan.nama_jabatan');

        return view('admin.jadwal-pegawai.assign_pegawai.swap', compact('jabatans', 'pegawaisShift', 'selectedJabatan'));
    }

    /**
     * Proses SWAP - Tukar kelompok 2 pegawai
     */
    public function swap(Request $request)
    {
        $request->validate([
            'pegawai_1' => 'required|exists:pegawais,no_id_card|different:pegawai_2',
            'pegawai_2' => 'required|exists:pegawais,no_id_card|different:pegawai_1',
        ], [
            'pegawai_2.different' => 'Pegawai 2 harus berbeda dengan Pegawai 1',
        ]);

        $pegawai1 = Pegawai::with(['jabatan', 'kelompokShift'])
            ->where('no_id_card', $request->pegawai_1)
            ->firstOrFail();

        $pegawai2 = Pegawai::with(['jabatan', 'kelompokShift'])
            ->where('no_id_card', $request->pegawai_2)
            ->firstOrFail();

        // VALIDASI 1: Keduanya harus pegawai shift
        if ($pegawai1->status_pekerja !== 'shift' || $pegawai2->status_pekerja !== 'shift') {
            return back()->withErrors(['error' => 'Kedua pegawai harus berstatus shift.'])->withInput();
        }

        // VALIDASI 2: Keduanya harus sudah punya kelompok
        if (!$pegawai1->kelompok_shift_id || !$pegawai2->kelompok_shift_id) {
            return back()->withErrors(['error' => 'Kedua pegawai harus sudah memiliki kelompok. Gunakan menu Assign untuk pegawai yang belum dikelompokkan.'])->withInput();
        }

        // VALIDASI 3: Keduanya harus jabatan yang sama
        if ($pegawai1->jabatan_id !== $pegawai2->jabatan_id) {
            return back()->withErrors(['error' => "Tidak bisa swap: {$pegawai1->nama_pegawai} ({$pegawai1->jabatan->nama_jabatan}) dan {$pegawai2->nama_pegawai} ({$pegawai2->jabatan->nama_jabatan}) memiliki jabatan berbeda."])->withInput();
        }

        // VALIDASI 4: Keduanya harus kelompok berbeda (tidak ada gunanya swap kalau sama)
        if ($pegawai1->kelompok_shift_id === $pegawai2->kelompok_shift_id) {
            return back()->withErrors(['error' => "Kedua pegawai sudah berada di kelompok yang sama ({$pegawai1->kelompokShift->nama_kelompok}). Tidak perlu swap."])->withInput();
        }

        DB::beginTransaction();
        try {
            // Simpan kelompok lama
            $kelompok1Lama = $pegawai1->kelompokShift->nama_kelompok;
            $kelompok2Lama = $pegawai2->kelompokShift->nama_kelompok;
            
            $kelompok1Id = $pegawai1->kelompok_shift_id;
            $kelompok2Id = $pegawai2->kelompok_shift_id;

            // Swap kelompok
            $pegawai1->update(['kelompok_shift_id' => $kelompok2Id]);
            $pegawai2->update(['kelompok_shift_id' => $kelompok1Id]);

            DB::commit();

            Log::info("SWAP: {$pegawai1->nama_pegawai} ({$kelompok1Lama} → {$kelompok2Lama}) <=> {$pegawai2->nama_pegawai} ({$kelompok2Lama} → {$kelompok1Lama})");

            return redirect()->route('admin.assign-pegawai.index')
                ->with('success', "Berhasil swap: {$pegawai1->nama_pegawai} pindah ke {$kelompok2Lama}, {$pegawai2->nama_pegawai} pindah ke {$kelompok1Lama}");
                
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error swap pegawai: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Hapus pegawai dari kelompok (set null)
     */
    public function destroy($no_id_card)
    {
        $pegawai = Pegawai::where('no_id_card', $no_id_card)->firstOrFail();

        if ($pegawai->status_pekerja !== 'shift') {
            return back()->withErrors(['error' => 'Pegawai non-shift tidak memiliki kelompok.']);
        }

        if (!$pegawai->kelompok_shift_id) {
            return back()->withErrors(['error' => 'Pegawai ini belum di-assign ke kelompok manapun.']);
        }

        DB::beginTransaction();
        try {
            $kelompokLama = $pegawai->kelompokShift->nama_kelompok;

            $pegawai->update(['kelompok_shift_id' => null]);

            DB::commit();

            Log::info("Pegawai {$pegawai->nama_pegawai} dikeluarkan dari kelompok {$kelompokLama}");

            return back()->with('success', "Pegawai {$pegawai->nama_pegawai} berhasil dikeluarkan dari kelompok {$kelompokLama}.");
                
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error remove pegawai dari kelompok: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    /**
     * Get kelompok shift by jabatan (AJAX)
     */
    public function getKelompokByJabatan(Request $request)
    {
        $jabatanId = $request->jabatan_id;
        
        if (!$jabatanId) {
            return response()->json([]);
        }

        $kelompoks = KelompokShift::where('jabatan_id', $jabatanId)
            ->withCount('pegawai')
            ->orderBy('nama_kelompok')
            ->get();

        return response()->json($kelompoks);
    }

    /**
     * Get pegawai shift by jabatan (AJAX)
     */
    public function getPegawaiByJabatan(Request $request)
    {
        $jabatanId = $request->jabatan_id;
        
        if (!$jabatanId) {
            return response()->json([]);
        }

        $pegawais = Pegawai::where('jabatan_id', $jabatanId)
            ->where('status_pekerja', 'shift')
            ->with('kelompokShift')
            ->orderBy('nama_pegawai')
            ->get();

        return response()->json($pegawais);
    }
}