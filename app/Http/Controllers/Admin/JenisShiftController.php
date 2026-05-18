<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JenisShift;
use App\Models\Jabatan;
use Illuminate\Support\Facades\Log;

class JenisShiftController extends Controller
{
    /**
     * Tampilkan daftar jenis shift
     */
    public function index()
    {
        $jenisShift = JenisShift::with('jabatan')
            ->withCount('jadwal')
            ->orderBy('jabatan_id')
            ->orderBy('kode_shift')
            ->paginate(20);

        return view('admin.jadwal-pegawai.jenis_shift.index', compact('jenisShift'));
    }

    /**
     * Form tambah jenis shift baru (HALAMAN TERPISAH)
     */
    public function create()
    {
        $jabatans = Jabatan::orderBy('nama_jabatan')->get();
        return view('admin.jadwal-pegawai.jenis_shift.create', compact('jabatans'));
    }

    /**
     * Simpan jenis shift baru
     */
    public function store(Request $request)
    {
        // Validasi dengan unique combination (kode_shift + jabatan_id)
        $request->validate([
            'jabatan_id' => 'required|exists:jabatans,id',
            'kode_shift' => [
                'required',
                'string',
                'max:10',
                function ($attribute, $value, $fail) use ($request) {
                    $exists = JenisShift::where('kode_shift', $value)
                        ->where('jabatan_id', $request->jabatan_id)
                        ->exists();
                    
                    if ($exists) {
                        $fail("Kode shift '{$value}' sudah digunakan untuk jabatan ini.");
                    }
                },
            ],
            'nama_shift' => 'required|string|max:50',
            'jam_mulai' => 'nullable|date_format:H:i',
            'jam_selesai' => [
                'nullable',
                'date_format:H:i',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->jam_mulai && $value) {
                        $mulai = strtotime($request->jam_mulai);
                        $selesai = strtotime($value);

                        // Jika jam selesai sama persis dengan jam mulai → tidak valid
                        if ($selesai == $mulai) {
                            $fail('Jam selesai tidak boleh sama dengan jam mulai.');
                        }

                        // Jika jam selesai lebih kecil dari jam mulai (lintas hari) → tetap dianggap valid
                        // Jadi tidak perlu error di sini
                    }
                },
            ],
        ], [
            'jam_selesai.after' => 'Jam selesai harus lebih besar dari jam mulai.',
        ]);

        try {
            JenisShift::create($request->all());

            Log::info("Jenis shift '{$request->kode_shift}' berhasil ditambahkan");

            return redirect()->route('admin.jenis-shift.index')
                ->with('success', "Jenis shift '{$request->nama_shift}' berhasil ditambahkan!");

        } catch (\Exception $e) {
            Log::error('Error creating jenis shift: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    /**
     * Tampilkan detail jenis shift
     */
    public function show($id)
    {
        $jenisShift = JenisShift::with(['jabatan', 'jadwal.pegawai'])
            ->withCount('jadwal')
            ->findOrFail($id);

        // Ambil sample jadwal yang menggunakan shift ini (max 50)
        $sampleJadwal = $jenisShift->jadwal()
            ->with('pegawai')
            ->orderBy('tanggal', 'desc')
            ->limit(50)
            ->get();

        return view('admin.jadwal-pegawai.jenis_shift.show', compact('jenisShift', 'sampleJadwal'));
    }

    /**
     * Form edit jenis shift (HALAMAN TERPISAH)
     */
    public function edit($id)
    {
        $jenisShift = JenisShift::with('jabatan')->findOrFail($id);
        $jabatans = Jabatan::orderBy('nama_jabatan')->get();

        return view('admin.jadwal-pegawai.jenis_shift.edit', compact('jenisShift', 'jabatans'));
    }

    /**
     * Update data jenis shift
     */
    public function update(Request $request, $id)
    {
        $jenisShift = JenisShift::findOrFail($id);

        // Validasi dengan unique combination kecuali record ini sendiri
        $request->validate([
            'jabatan_id' => 'required|exists:jabatans,id',
            'kode_shift' => [
                'required',
                'string',
                'max:10',
                function ($attribute, $value, $fail) use ($request, $id) {
                    $exists = JenisShift::where('kode_shift', $value)
                        ->where('jabatan_id', $request->jabatan_id)
                        ->where('id', '!=', $id)
                        ->exists();
                    
                    if ($exists) {
                        $fail("Kode shift '{$value}' sudah digunakan untuk jabatan ini.");
                    }
                },
            ],
            'nama_shift' => 'required|string|max:50',
            'jam_mulai' => 'nullable|date_format:H:i',
            'jam_selesai' => [
                'nullable',
                'date_format:H:i',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->jam_mulai && $value) {
                        $mulai = strtotime($request->jam_mulai);
                        $selesai = strtotime($value);

                        // Jika jam selesai sama persis dengan jam mulai → tidak valid
                        if ($selesai == $mulai) {
                            $fail('Jam selesai tidak boleh sama dengan jam mulai.');
                        }

                        // Jika jam selesai lebih kecil dari jam mulai (lintas hari) → tetap dianggap valid
                        // Jadi tidak perlu error di sini
                    }
                },
            ],
        ], [
            'jam_selesai.after' => 'Jam selesai harus lebih besar dari jam mulai.',
        ]);

        try {
            // Cek apakah jabatan diubah dan shift ini sudah dipakai di jadwal
            if ($jenisShift->jabatan_id != $request->jabatan_id && $jenisShift->jadwal()->count() > 0) {
                return back()->withErrors(['jabatan_id' => 'Tidak bisa mengubah jabatan karena jenis shift ini sudah digunakan di jadwal.'])->withInput();
            }

            $jenisShift->update($request->all());

            Log::info("Jenis shift ID {$id} berhasil diperbarui");

            return redirect()->route('admin.jenis-shift.index')
                ->with('success', "Jenis shift '{$jenisShift->nama_shift}' berhasil diperbarui!");

        } catch (\Exception $e) {
            Log::error('Error updating jenis shift: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }

    /**
     * Hapus jenis shift
     */
    public function destroy($id)
    {
        $jenisShift = JenisShift::withCount('jadwal')->findOrFail($id);

        // VALIDASI: Cek apakah jenis shift ini masih dipakai di jadwal
        if ($jenisShift->jadwal_count > 0) {
            return back()->with('error', "Jenis shift '{$jenisShift->nama_shift}' tidak bisa dihapus karena masih digunakan di {$jenisShift->jadwal_count} jadwal!");
        }

        try {
            $namaShift = $jenisShift->nama_shift;
            $jenisShift->delete();

            Log::info("Jenis shift '{$namaShift}' berhasil dihapus");

            return redirect()->route('admin.jenis-shift.index')
                ->with('success', "Jenis shift '{$namaShift}' berhasil dihapus!");

        } catch (\Exception $e) {
            Log::error('Error deleting jenis shift: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menghapus: ' . $e->getMessage());
        }
    }
}