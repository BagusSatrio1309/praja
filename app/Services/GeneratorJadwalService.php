<?php
// app/Services/GeneratorJadwalService.php

// namespace App\Services;

// use App\Models\JadwalShift;
// use App\Models\Pegawai;
// use App\Models\RotasiShift;
// use Carbon\Carbon;
// use Carbon\CarbonPeriod;
// use Illuminate\Support\Facades\DB;

// class GeneratorJadwalService
// {
//     /**
//      * Generate jadwal untuk 1 bulan
//      */
//     public function generateJadwalBulanan(int $tahun, int $bulan): array
//     {
//         DB::beginTransaction();
        
//         try {
//             $tanggalMulai = Carbon::create($tahun, $bulan, 1);
//             $tanggalSelesai = $tanggalMulai->copy()->endOfMonth();
            
//             // Ambil semua pegawai
//             $pegawais = Pegawai::with(['jabatan.konfigurasiShift.polaShift'])->get();
            
//             $totalGenerated = 0;
//             $errors = [];
            
//             foreach ($pegawais as $pegawai) {
//                 try {
//                     $this->generateJadwalPegawai($pegawai, $tanggalMulai, $tanggalSelesai);
//                     $totalGenerated++;
//                 } catch (\Exception $e) {
//                     $errors[] = [
//                         'pegawai' => $pegawai->nama_pegawai,
//                         'error' => $e->getMessage()
//                     ];
//                 }
//             }
            
//             DB::commit();
            
//             return [
//                 'success' => true,
//                 'total_pegawai' => $pegawais->count(),
//                 'total_generated' => $totalGenerated,
//                 'errors' => $errors
//             ];
            
//         } catch (\Exception $e) {
//             DB::rollBack();
            
//             return [
//                 'success' => false,
//                 'message' => $e->getMessage()
//             ];
//         }
//     }
    
//     /**
//      * Generate jadwal untuk 1 pegawai dalam range tanggal
//      */
//     public function generateJadwalPegawai(Pegawai $pegawai, Carbon $tanggalMulai, Carbon $tanggalSelesai): void
//     {
//         // Cek apakah pegawai punya konfigurasi shift
//         $konfigurasi = $pegawai->jabatan->konfigurasiShift;
        
//         if (!$konfigurasi) {
//             throw new \Exception("Pegawai {$pegawai->nama_pegawai} belum memiliki konfigurasi shift");
//         }
        
//         $polaShift = $konfigurasi->polaShift;
        
//         // Jika non-shift (Senin-Jumat)
//         if ($polaShift->kode_pola === 'SENIN_JUMAT') {
//             $this->generateJadwalNonShift($pegawai, $tanggalMulai, $tanggalSelesai, $konfigurasi);
//             return;
//         }
        
//         // Jika shift dengan pola rotasi
//         $this->generateJadwalShiftRotasi($pegawai, $tanggalMulai, $tanggalSelesai, $konfigurasi);
//     }
    
//     /**
//      * Generate jadwal untuk pegawai non-shift (Senin-Jumat)
//      */
//     private function generateJadwalNonShift(Pegawai $pegawai, Carbon $tanggalMulai, Carbon $tanggalSelesai, $konfigurasi): void
//     {
//         $periode = CarbonPeriod::create($tanggalMulai, $tanggalSelesai);
        
//         foreach ($periode as $tanggal) {
//             // Senin-Jumat = kerja, Sabtu-Minggu = libur
//             $isWeekend = $tanggal->isWeekend();
            
//             JadwalShift::updateOrCreate(
//                 [
//                     'pegawai_no_id_card' => $pegawai->no_id_card,
//                     'tanggal' => $tanggal->format('Y-m-d')
//                 ],
//                 [
//                     'status_hari' => $isWeekend ? 'libur' : 'kerja',
//                     'tipe_shift' => $isWeekend ? 'L' : 'NON_SHIFT',
//                     'jam_mulai' => $isWeekend ? null : $konfigurasi->jam_mulai,
//                     'jam_selesai' => $isWeekend ? null : $konfigurasi->jam_selesai,
//                     'is_otomatis' => true,
//                     'keterangan' => $isWeekend ? 'Libur (Weekend)' : null
//                 ]
//             );
//         }
//     }
    
//     /**
//      * Generate jadwal untuk pegawai shift dengan rotasi
//      */
//     private function generateJadwalShiftRotasi(Pegawai $pegawai, Carbon $tanggalMulai, Carbon $tanggalSelesai, $konfigurasi): void
//     {
//         $polaShift = $konfigurasi->polaShift;
        
//         // Cek apakah sudah ada rotasi aktif
//         $rotasi = $pegawai->rotasiShiftAktif();
        
//         if (!$rotasi) {
//             // Buat rotasi baru
//             $rotasi = $this->buatRotasiBaru($pegawai, $tanggalMulai, $polaShift);
//         }
        
//         $periode = CarbonPeriod::create($tanggalMulai, $tanggalSelesai);
        
//         foreach ($periode as $tanggal) {
//             $statusHari = $this->tentukanStatusHari($rotasi, $polaShift);
//             $tipeShift = $this->tentukanTipeShift($rotasi, $statusHari, $konfigurasi);
            
//             JadwalShift::updateOrCreate(
//                 [
//                     'pegawai_no_id_card' => $pegawai->no_id_card,
//                     'tanggal' => $tanggal->format('Y-m-d')
//                 ],
//                 [
//                     'status_hari' => $statusHari,
//                     'tipe_shift' => $tipeShift,
//                     'jam_mulai' => $statusHari === 'kerja' ? $konfigurasi->jam_mulai : null,
//                     'jam_selesai' => $statusHari === 'kerja' ? $konfigurasi->jam_selesai : null,
//                     'is_otomatis' => true
//                 ]
//             );
            
//             // Increment hari dalam siklus
//             $rotasi->hariSelanjutnya();
//         }
//     }
    
//     /**
//      * Buat rotasi shift baru untuk pegawai
//      */
//     private function buatRotasiBaru(Pegawai $pegawai, Carbon $tanggalMulai, $polaShift): RotasiShift
//     {
//         // Nonaktifkan rotasi lama
//         RotasiShift::where('pegawai_no_id_card', $pegawai->no_id_card)
//             ->update(['is_aktif' => false]);
        
//         // Buat pola siklus
//         $polaSiklus = [];
//         for ($i = 0; $i < $polaShift->jumlah_hari_kerja; $i++) {
//             $polaSiklus[] = 'kerja';
//         }
//         for ($i = 0; $i < $polaShift->jumlah_hari_libur; $i++) {
//             $polaSiklus[] = 'libur';
//         }
        
//         return RotasiShift::create([
//             'pegawai_no_id_card' => $pegawai->no_id_card,
//             'tanggal_mulai' => $tanggalMulai,
//             'hari_ke_dalam_siklus' => 1,
//             'total_hari_siklus' => $polaShift->total_hari_siklus,
//             'pola_siklus' => $polaSiklus,
//             'is_aktif' => true
//         ]);
//     }
    
//     /**
//      * Tentukan status hari (kerja/libur) berdasarkan rotasi
//      */
//     private function tentukanStatusHari(RotasiShift $rotasi, $polaShift): string
//     {
//         return $rotasi->getStatusHariSaatIni();
//     }
    
//     /**
//      * Tentukan tipe shift (PS, SM, P, S, M, L)
//      */
//     private function tentukanTipeShift(RotasiShift $rotasi, string $statusHari, $konfigurasi): string
//     {
//         if ($statusHari === 'libur') {
//             return 'L';
//         }
        
//         // Default tipe shift berdasarkan konfigurasi tambahan
//         $konfTambahan = $konfigurasi->konfigurasi_tambahan ?? [];
        
//         // Jika ada konfigurasi tipe shift khusus
//         if (isset($konfTambahan['tipe_shift_default'])) {
//             return $konfTambahan['tipe_shift_default'];
//         }
        
//         // Default: PS (Pagi-Siang)
//         return 'PS';
//     }
    
//     /**
//      * Hapus jadwal bulan tertentu
//      */
//     public function hapusJadwalBulanan(int $tahun, int $bulan): bool
//     {
//         try {
//             JadwalShift::whereYear('tanggal', $tahun)
//                 ->whereMonth('tanggal', $bulan)
//                 ->where('is_otomatis', true) // Hanya hapus yang auto-generated
//                 ->delete();
            
//             return true;
//         } catch (\Exception $e) {
//             return false;
//         }
//     }
// }