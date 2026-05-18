<?php

namespace App\Services;

use App\Models\JadwalShift;
use App\Models\JenisShift;
use App\Models\PegawaiKelompokShift;
use App\Models\PengecualianJadwal;
use App\Models\TukarJadwal;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class JadwalShiftService
{
    /**
     * ✅ FIXED: Generate jadwal shift untuk bulan tertentu
     * - Support rotasi shift antar bulan (melanjutkan bulan sebelumnya)
     * - Multiple pegawai dalam 1 kelompok dapat shift yang sama
     */
    public function generateJadwalBulan(int $bulan, int $tahun, ?int $jabatan_id = null): array
    {
        DB::beginTransaction();
        
        try {
            // 1. Ambil semua KELOMPOK SHIFT yang aktif
            $query = \App\Models\KelompokShift::with(['polaShift', 'jabatan'])
                ->whereHas('polaShift', function($q) {
                    $q->where('status_aktif', true);
                });
            
            // Filter jabatan jika ada
            if ($jabatan_id) {
                $query->where('jabatan_id', $jabatan_id);
            }
            
            $daftarKelompok = $query->get();
            
            if ($daftarKelompok->isEmpty()) {
                throw new \Exception('Tidak ada kelompok shift aktif yang ditemukan.');
            }
            
            // 2. Hitung jumlah hari dalam bulan
            $tanggalAwal = Carbon::create($tahun, $bulan, 1);
            $jumlahHari = $tanggalAwal->daysInMonth;
            
            $totalJadwal = 0;
            $pegawaiDiproses = 0;
            
            // 3. Loop per KELOMPOK (bukan per pegawai)
            foreach ($daftarKelompok as $kelompok) {
                try {
                    $pola = $kelompok->polaShift;
                    
                    // ✅ Normalisasi urutan shift
                    $urutanShift = $this->normalizeUrutanShift($pola->urutan_shift);
                    
                    if (empty($urutanShift)) {
                        Log::warning("Urutan shift kosong untuk kelompok: {$kelompok->nama_kelompok}");
                        continue;
                    }
                    
                    // 4. Ambil SEMUA PEGAWAI AKTIF dalam kelompok ini
                    $pegawaiDalamKelompok = PegawaiKelompokShift::with('pegawai')
                        ->where('kelompok_shift_id', $kelompok->id)
                        ->where('status_aktif', true)
                        ->get();
                    
                    if ($pegawaiDalamKelompok->isEmpty()) {
                        Log::warning("Kelompok {$kelompok->nama_kelompok} tidak memiliki anggota aktif.");
                        continue;
                    }
                    
                    // 5. Generate jadwal untuk SEMUA pegawai dalam kelompok ini
                    // ✅ KUNCI: Semua pegawai dalam 1 kelompok dapat shift yang SAMA
                    foreach ($pegawaiDalamKelompok as $pegawaiKelompok) {
                        $pegawai = $pegawaiKelompok->pegawai;
                        
                        if (!$pegawai) {
                            Log::warning("Pegawai tidak ditemukan untuk assignment ID: {$pegawaiKelompok->id}");
                            continue;
                        }
                        
                        // Hapus jadwal lama (yang otomatis)
                        JadwalShift::where('pegawai_no_id_card', $pegawai->no_id_card)
                            ->whereYear('tanggal', $tahun)
                            ->whereMonth('tanggal', $bulan)
                            ->where('dibuat_manual', false)
                            ->delete();
                        
                        // 6. Generate untuk setiap hari dalam bulan
                        for ($hari = 1; $hari <= $jumlahHari; $hari++) {
                            $tanggal = Carbon::create($tahun, $bulan, $hari);
                            
                            // 7. ✅ PERBAIKAN: Hitung shift berdasarkan KELOMPOK dengan rotasi global
                            $jenisShift = $this->hitungShiftHariIniKelompok(
                                $kelompok,
                                $tanggal,
                                $urutanShift
                            );
                            
                            // 8. Cek pengecualian individu (cuti/izin)
                            $pengecualian = $this->cekPengecualian($pegawai->no_id_card, $tanggal);
                            
                            if ($pengecualian) {
                                if ($pengecualian->jenis_shift_id) {
                                    $jenisShift = JenisShift::find($pengecualian->jenis_shift_id);
                                } else {
                                    $jenisShift = JenisShift::where('kode_shift', 'L')->first();
                                }
                            }
                            
                            // 9. Skip jika sudah dibuat manual
                            $existingManual = JadwalShift::where('pegawai_no_id_card', $pegawai->no_id_card)
                                ->where('tanggal', $tanggal)
                                ->where('dibuat_manual', true)
                                ->exists();
                            
                            if (!$existingManual) {
                                JadwalShift::updateOrCreate(
                                    [
                                        'pegawai_no_id_card' => $pegawai->no_id_card,
                                        'tanggal' => $tanggal
                                    ],
                                    [
                                        'jenis_shift_id' => $jenisShift->id,
                                        'kelompok_shift_id' => $kelompok->id,
                                        'catatan' => $pengecualian ? $pengecualian->jenis_pengecualian_label : null,
                                        'dibuat_manual' => false,
                                    ]
                                );
                                
                                $totalJadwal++;
                            }
                        }
                        
                        $pegawaiDiproses++;
                    }
                    
                } catch (\Exception $e) {
                    Log::error("Error generate jadwal untuk kelompok {$kelompok->nama_kelompok}: " . $e->getMessage());
                    continue;
                }
            }
            
            DB::commit();
            
            $bulanNama = Carbon::create($tahun, $bulan, 1)->translatedFormat('F Y');
            Log::info("Generate jadwal berhasil: {$totalJadwal} jadwal dibuat untuk {$pegawaiDiproses} pegawai - {$bulanNama}");
            
            return [
                'success' => true,
                'message' => "Berhasil generate {$totalJadwal} jadwal untuk {$pegawaiDiproses} pegawai pada bulan {$bulanNama}",
                'total_jadwal' => $totalJadwal,
                'total_pegawai' => $pegawaiDiproses,
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error("Gagal generate jadwal: " . $e->getMessage());
            Log::error($e->getTraceAsString());
            
            return [
                'success' => false,
                'message' => 'Gagal generate jadwal: ' . $e->getMessage(),
            ];
        }
    }
    
    /**
     * ✅ METHOD BARU: Hitung shift berdasarkan KELOMPOK dengan rotasi GLOBAL
     * 
     * KONSEP PENTING:
     * - Menggunakan 1 Januari 2024 sebagai REFERENCE POINT tetap untuk SEMUA bulan
     * - Dengan ini, shift akan OTOMATIS melanjutkan rotasi antar bulan
     * - Semua pegawai dalam 1 kelompok dapat shift yang sama
     * 
     * CARA KERJA:
     * 1. Hitung berapa hari dari 1 Jan 2024 sampai tanggal yang ingin di-generate
     * 2. Tambahkan offset kelompok
     * 3. Modulo dengan panjang siklus shift
     * 
     * CONTOH:
     * Pola: PS-PS-SM-SM-L-L (6 hari)
     * Kelompok A (offset 0):
     *   - 1 Okt 2025 (hari ke-639 dari ref): 639 % 6 = 3 → shift ke-3 = SM
     *   - 1 Nov 2025 (hari ke-670 dari ref): 670 % 6 = 4 → shift ke-4 = L
     *   ✅ Otomatis melanjutkan rotasi!
     */
    private function hitungShiftHariIniKelompok(
        \App\Models\KelompokShift $kelompok,
        Carbon $tanggal,
        array $urutanShift
    ): JenisShift {
        // 1. ✅ KUNCI: Gunakan reference point tetap (1 Januari 2024)
        //    Ini memastikan rotasi konsisten antar bulan
        $referenceDate = Carbon::create(2024, 1, 1);
        
        // 2. Hitung total hari dari reference point sampai tanggal target
        $selisihHari = $referenceDate->diffInDays($tanggal, false);
        
        // 3. Tambahkan offset kelompok (untuk rotasi bergiliran antar kelompok)
        $hariDenganOffset = $selisihHari + $kelompok->hari_offset;
        
        // 4. Hitung index shift (modulo)
        $panjangSiklus = count($urutanShift);
        
        if ($panjangSiklus == 0) {
            throw new \Exception("Urutan shift kosong untuk kelompok {$kelompok->nama_kelompok}");
        }
        
        $indexShift = $hariDenganOffset % $panjangSiklus;
        
        // 5. Ambil kode shift
        $kodeShift = trim($urutanShift[$indexShift]);
        
        // 6. Cari jenis shift di database
        $jenisShift = JenisShift::where('kode_shift', $kodeShift)->first();
        
        if (!$jenisShift) {
            throw new \Exception("Jenis shift dengan kode '{$kodeShift}' tidak ditemukan.");
        }
        
        return $jenisShift;
    }
    
    /**
     * Normalisasi urutan shift menjadi array
     */
    private function normalizeUrutanShift($urutanShift): array
    {
        if (is_array($urutanShift)) {
            return array_map('trim', $urutanShift);
        }
        
        if (is_string($urutanShift)) {
            $decoded = json_decode($urutanShift, true);
            if (is_array($decoded)) {
                return array_map('trim', $decoded);
            }
            
            return array_map('trim', explode(',', $urutanShift));
        }
        
        return [];
    }
    
    /**
     * Cek pengecualian jadwal
     */
    private function cekPengecualian(string $pegawai_no_id_card, Carbon $tanggal): ?PengecualianJadwal
    {
        return PengecualianJadwal::where('pegawai_no_id_card', $pegawai_no_id_card)
            ->where('tanggal_mulai', '<=', $tanggal)
            ->where('tanggal_selesai', '>=', $tanggal)
            ->where('status', 'disetujui')
            ->first();
    }
    
    /**
     * ✅ FIXED: Generate jadwal harian (untuk button "Jadwal Harian")
     * Sekarang bisa pilih tanggal mulai, tidak selalu dari tanggal 1
     */
    public function generateJadwalHarian(Carbon $tanggalMulai, ?int $jabatan_id = null, int $jumlahHari = 1): array
    {
        DB::beginTransaction();
        
        try {
            $query = \App\Models\KelompokShift::with(['polaShift', 'jabatan'])
                ->whereHas('polaShift', function($q) {
                    $q->where('status_aktif', true);
                });
            
            if ($jabatan_id) {
                $query->where('jabatan_id', $jabatan_id);
            }
            
            $daftarKelompok = $query->get();
            
            if ($daftarKelompok->isEmpty()) {
                throw new \Exception('Tidak ada kelompok shift aktif yang ditemukan.');
            }
            
            $totalJadwal = 0;
            $pegawaiDiproses = 0;
            
            foreach ($daftarKelompok as $kelompok) {
                try {
                    $pola = $kelompok->polaShift;
                    $urutanShift = $this->normalizeUrutanShift($pola->urutan_shift);
                    
                    if (empty($urutanShift)) {
                        continue;
                    }
                    
                    $pegawaiDalamKelompok = PegawaiKelompokShift::with('pegawai')
                        ->where('kelompok_shift_id', $kelompok->id)
                        ->where('status_aktif', true)
                        ->get();
                    
                    if ($pegawaiDalamKelompok->isEmpty()) {
                        continue;
                    }
                    
                    foreach ($pegawaiDalamKelompok as $pegawaiKelompok) {
                        $pegawai = $pegawaiKelompok->pegawai;
                        
                        if (!$pegawai) {
                            continue;
                        }
                        
                        // Generate untuk jumlah hari yang ditentukan
                        for ($i = 0; $i < $jumlahHari; $i++) {
                            $tanggal = $tanggalMulai->copy()->addDays($i);
                            
                            $jenisShift = $this->hitungShiftHariIniKelompok(
                                $kelompok,
                                $tanggal,
                                $urutanShift
                            );
                            
                            $pengecualian = $this->cekPengecualian($pegawai->no_id_card, $tanggal);
                            
                            if ($pengecualian) {
                                if ($pengecualian->jenis_shift_id) {
                                    $jenisShift = JenisShift::find($pengecualian->jenis_shift_id);
                                } else {
                                    $jenisShift = JenisShift::where('kode_shift', 'L')->first();
                                }
                            }
                            
                            $existingManual = JadwalShift::where('pegawai_no_id_card', $pegawai->no_id_card)
                                ->where('tanggal', $tanggal)
                                ->where('dibuat_manual', true)
                                ->exists();
                            
                            if (!$existingManual) {
                                JadwalShift::updateOrCreate(
                                    [
                                        'pegawai_no_id_card' => $pegawai->no_id_card,
                                        'tanggal' => $tanggal
                                    ],
                                    [
                                        'jenis_shift_id' => $jenisShift->id,
                                        'kelompok_shift_id' => $kelompok->id,
                                        'catatan' => $pengecualian ? $pengecualian->jenis_pengecualian_label : null,
                                        'dibuat_manual' => false,
                                    ]
                                );
                                
                                $totalJadwal++;
                            }
                        }
                        
                        $pegawaiDiproses++;
                    }
                    
                } catch (\Exception $e) {
                    Log::error("Error generate jadwal harian untuk kelompok {$kelompok->nama_kelompok}: " . $e->getMessage());
                    continue;
                }
            }
            
            DB::commit();
            
            $tanggalStr = $tanggalMulai->translatedFormat('d F Y');
            
            return [
                'success' => true,
                'message' => "Berhasil generate {$totalJadwal} jadwal untuk {$pegawaiDiproses} pegawai mulai tanggal {$tanggalStr}",
                'total_jadwal' => $totalJadwal,
                'total_pegawai' => $pegawaiDiproses,
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error("Gagal generate jadwal harian: " . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Gagal generate jadwal harian: ' . $e->getMessage(),
            ];
        }
    }
    
    public function approvePengecualian(int $pengecualian_id, string $admin_no_id_card): array
    {
        DB::beginTransaction();
        
        try {
            $pengecualian = PengecualianJadwal::findOrFail($pengecualian_id);
            
            $pengecualian->update([
                'status' => 'disetujui',
                'disetujui_oleh' => $admin_no_id_card,
                'tanggal_disetujui' => now(),
            ]);
            
            $tanggalMulai = Carbon::parse($pengecualian->tanggal_mulai);
            $tanggalSelesai = Carbon::parse($pengecualian->tanggal_selesai);
            
            if ($pengecualian->jenis_shift_id) {
                $jenisShiftPengganti = JenisShift::find($pengecualian->jenis_shift_id);
            } else {
                $jenisShiftPengganti = JenisShift::where('kode_shift', 'L')->first();
            }
            
            if (!$jenisShiftPengganti) {
                throw new \Exception("Shift pengganti tidak ditemukan");
            }
            
            $currentDate = $tanggalMulai->copy();
            $jumlahDiubah = 0;
            
            while ($currentDate->lte($tanggalSelesai)) {
                JadwalShift::updateOrCreate(
                    [
                        'pegawai_no_id_card' => $pengecualian->pegawai_no_id_card,
                        'tanggal' => $currentDate->copy(),
                    ],
                    [
                        'jenis_shift_id' => $jenisShiftPengganti->id,
                        'catatan' => $pengecualian->jenis_pengecualian_label,
                        'dibuat_manual' => true,
                    ]
                );
                
                $jumlahDiubah++;
                $currentDate->addDay();
            }
            
            DB::commit();
            
            return [
                'success' => true,
                'message' => "Pengecualian berhasil disetujui. {$jumlahDiubah} jadwal diperbarui.",
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Gagal approve pengecualian: " . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Gagal approve pengecualian: ' . $e->getMessage(),
            ];
        }
    }
    
    public function approveTukarJadwal(int $tukar_jadwal_id, string $admin_no_id_card): array
    {
        DB::beginTransaction();
        
        try {
            $tukarJadwal = TukarJadwal::with(['jadwalPemohon', 'jadwalTarget', 'pemohon', 'target'])
                ->findOrFail($tukar_jadwal_id);
            
            if (!$tukarJadwal->jadwalPemohon || !$tukarJadwal->jadwalTarget) {
                throw new \Exception("Jadwal tidak ditemukan");
            }
            
            $tukarJadwal->update([
                'status' => 'disetujui',
                'disetujui_oleh' => $admin_no_id_card,
                'tanggal_disetujui' => now(),
            ]);
            
            $shiftPemohon = $tukarJadwal->jadwalPemohon->jenis_shift_id;
            $shiftTarget = $tukarJadwal->jadwalTarget->jenis_shift_id;
            
            $tukarJadwal->jadwalPemohon->update([
                'jenis_shift_id' => $shiftTarget,
                'catatan' => 'Tukar shift dengan ' . ($tukarJadwal->target->nama_pegawai ?? ''),
                'dibuat_manual' => true,
            ]);
            
            $tukarJadwal->jadwalTarget->update([
                'jenis_shift_id' => $shiftPemohon,
                'catatan' => 'Tukar shift dengan ' . ($tukarJadwal->pemohon->nama_pegawai ?? ''),
                'dibuat_manual' => true,
            ]);
            
            DB::commit();
            
            return [
                'success' => true,
                'message' => 'Tukar jadwal berhasil disetujui. Shift kedua pegawai telah ditukar.',
            ];
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Gagal approve tukar jadwal: " . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Gagal approve tukar jadwal: ' . $e->getMessage(),
            ];
        }
    }
    
    public function getJadwalPegawai(string $pegawai_no_id_card, int $bulan, int $tahun)
    {
        return JadwalShift::with(['jenisShift', 'kelompokShift'])
            ->where('pegawai_no_id_card', $pegawai_no_id_card)
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->orderBy('tanggal')
            ->get();
    }
    
    public function getJadwalHarian(Carbon $tanggal, ?int $jabatan_id = null)
    {
        $query = JadwalShift::with(['pegawai.jabatan', 'jenisShift', 'kelompokShift'])
            ->where('tanggal', $tanggal->format('Y-m-d'));
        
        if ($jabatan_id) {
            $query->whereHas('pegawai', function($q) use ($jabatan_id) {
                $q->where('jabatan_id', $jabatan_id);
            });
        }
        
        return $query->orderBy('pegawai_no_id_card')->get();
    }
    
    public function getStatistikJadwal(string $pegawai_no_id_card, int $bulan, int $tahun): array
    {
        $jadwal = $this->getJadwalPegawai($pegawai_no_id_card, $bulan, $tahun);
        
        $shiftCount = $jadwal->groupBy('jenisShift.kode_shift')
            ->map(function($items) {
                return $items->count();
            })
            ->toArray();
        
        $perShift = $jadwal->groupBy(function($item) {
            return $item->jenisShift->nama_shift;
        })->map->count()->toArray();
        
        $totalJamKerja = $jadwal->sum(function($j) {
            return $j->jenisShift->durasi_jam ?? 0;
        });
        
        $hariKerja = $jadwal->filter(function($j) {
            return $j->jenisShift->kode_shift !== 'L';
        })->count();
        
        $hariLibur = $jadwal->filter(function($j) {
            return $j->jenisShift->kode_shift === 'L';
        })->count();
        
        return [
            'total_hari' => $jadwal->count(),
            'total_hari_kerja' => $hariKerja,
            'total_hari_libur' => $hariLibur,
            'total_jam_kerja' => $totalJamKerja,
            'per_shift' => $perShift,
            'shift_pagi' => $shiftCount['P'] ?? 0,
            'shift_siang' => $shiftCount['S'] ?? 0,
            'shift_malam' => $shiftCount['M'] ?? 0,
            'shift_pagi_siang' => $shiftCount['PS'] ?? 0,
            'shift_siang_malam' => $shiftCount['SM'] ?? 0,
            'shift_non_shift' => $shiftCount['NON_SHIFT'] ?? 0,
        ];
    }
}