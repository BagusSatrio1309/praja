<?php

namespace App\Http\Controllers\Pegawai;

use Carbon\Carbon;
use App\Models\Jadwal;
use App\Models\Pegawai;
use App\Models\Presensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class PresensiController extends Controller
{
    /**
     * Tampilkan form presensi untuk pegawai
     */
    public function index()
    {
        $user = Auth::user();
        $pegawai = Pegawai::with('jabatan')->where('user_id', $user->id)->first();

        if (!$pegawai) {
            return redirect()->route('pegawai.dashboard')
                ->with('error', '❌ Data pegawai tidak ditemukan. Hubungi admin.');
        }

        $today = now()->format('Y-m-d');
        $yesterday = now()->subDay()->format('Y-m-d');
        
        // Ambil presensi hari ini
        $presensiHariIni = Presensi::with(['jadwal.jenisShift'])
            ->where('pegawai_no_id_card', $pegawai->no_id_card)
            ->whereDate('tanggal', $today)
            ->first();

        // Ambil jadwal hari ini
        $jadwalHariIni = Jadwal::with('jenisShift')
            ->where('pegawai_no_id_card', $pegawai->no_id_card)
            ->whereDate('tanggal', $today)
            ->first();

        // ===== PERBAIKAN: Cek presensi kemarin yang belum pulang DAN masih valid =====
        $presensiKemarinBelumPulang = Presensi::with(['jadwal.jenisShift'])
            ->where('pegawai_no_id_card', $pegawai->no_id_card)
            ->whereDate('tanggal', $yesterday)
            ->whereNotNull('jam_masuk')
            ->whereNull('jam_pulang')
            ->first();

        // Validasi apakah presensi kemarin masih dalam batas waktu valid
        if ($presensiKemarinBelumPulang) {
            $jadwalKemarin = $presensiKemarinBelumPulang->jadwal;
            $jamMulai = Carbon::parse($jadwalKemarin->jenisShift->jam_mulai);
            $jamSelesai = Carbon::parse($jadwalKemarin->jenisShift->jam_selesai);
            $tanggalKemarin = Carbon::parse($presensiKemarinBelumPulang->tanggal);
            
            // Cek apakah shift melewati malam
            $shiftMelewatiMalam = $jamSelesai->lessThan($jamMulai);
            
            // Hitung batas maksimal presensi pulang
            if ($shiftMelewatiMalam) {
                // Batas sampai akhir hari ini (hari berikutnya dari shift)
                $batasMaksimal = Carbon::parse($tanggalKemarin->copy()->addDay()->format('Y-m-d') . ' 23:59:59');
            } else {
                // Batas sampai akhir hari kemarin
                $batasMaksimal = Carbon::parse($tanggalKemarin->format('Y-m-d') . ' 23:59:59');
            }
            
            // Jika sudah melewati batas maksimal, jangan tampilkan notifikasi
            if (now()->greaterThan($batasMaksimal)) {
                $presensiKemarinBelumPulang = null;
            }
        }

        return view('pegawai.presensi.index', compact(
            'pegawai', 
            'presensiHariIni', 
            'jadwalHariIni',
            'presensiKemarinBelumPulang'
        ));
    }

    /**
     * Proses presensi (masuk atau pulang)
     */
    public function store(Request $request)
    {
        $request->validate([
            'jenis_presensi' => 'required|in:masuk,pulang',
        ], [
            'jenis_presensi.required' => 'Jenis presensi wajib dipilih',
            'jenis_presensi.in' => 'Jenis presensi tidak valid',
        ]);

        $user = Auth::user();
        $pegawai = Pegawai::with('jabatan')->where('user_id', $user->id)->first();

        if (!$pegawai) {
            return back()->with('error', '❌ Data pegawai tidak ditemukan. Hubungi admin.');
        }

        // Arahkan ke fungsi yang sesuai
        if ($request->jenis_presensi === 'masuk') {
            return $this->prosesPresensiMasuk($pegawai);
        } else {
            return $this->prosesPresensiPulang($pegawai);
        }
    }

    /**
     * PROSES PRESENSI MASUK
     */
    private function prosesPresensiMasuk(Pegawai $pegawai)
    {
        DB::beginTransaction();
        try {
            $noIdCard = $pegawai->no_id_card;
            $hariIni = now()->format('Y-m-d');
            $jamSekarang = now();

            // LANGKAH 1: Cek apakah pegawai aktif
            if (!$pegawai->isAktif()) {
                return $this->gagalPresensi("Status Anda NON-AKTIF dan tidak bisa melakukan presensi. Hubungi admin.");
            }

            // LANGKAH 2: Cari jadwal pegawai hari ini
            $jadwal = Jadwal::with('jenisShift')
                ->where('pegawai_no_id_card', $noIdCard)
                ->whereDate('tanggal', $hariIni)
                ->first();

            if (!$jadwal) {
                return $this->gagalPresensi("Tidak ada jadwal kerja untuk Anda pada hari ini");
            }

            // LANGKAH 3: Cek apakah pegawai sedang libur
            if (in_array($jadwal->jenisShift->kode_shift, ['L'])) {
                return $this->gagalPresensi("Anda sedang LIBUR hari ini. Presensi tidak dapat dilakukan");
            }

            // LANGKAH 4: Cek apakah sudah ada presensi sebelumnya
            $presensiLama = Presensi::where('jadwal_id', $jadwal->id)
                ->whereDate('tanggal', $hariIni)
                ->first();

            if ($presensiLama) {
                // Jika sudah presensi masuk
                if ($presensiLama->sudahPresensiMasuk()) {
                    $jam = Carbon::parse($presensiLama->jam_masuk)->format('H:i');
                    return $this->gagalPresensi(
                        "Anda sudah melakukan presensi masuk pada pukul {$jam}",
                        'warning'
                    );
                }
                
                // Jika sudah ada status manual (izin, sakit, cuti, dll)
                if (in_array($presensiLama->status_kehadiran, ['izin', 'sakit', 'cuti', 'tanpa_keterangan', 'dinas'])) {
                    $status = strtoupper(str_replace('_', ' ', $presensiLama->status_kehadiran));
                    return $this->gagalPresensi("Anda sudah tercatat {$status} hari ini. Presensi tidak dapat dilakukan");
                }
            }

            // LANGKAH 5: Validasi waktu presensi masuk
            $jamMulaiShift = Carbon::parse($jadwal->jenisShift->jam_mulai);
            $jamSelesaiShift = Carbon::parse($jadwal->jenisShift->jam_selesai);

            // Cek apakah shift melewati tengah malam
            $shiftMelewatiMalam = $jamSelesaiShift->lessThan($jamMulaiShift);

            // Jam mulai aktual adalah jam pada tanggal jadwal
            $jamMulaiAktual = Carbon::parse($hariIni . ' ' . $jamMulaiShift->format('H:i:s'));

            // Untuk shift melewati malam, jam selesai ada di hari berikutnya
            if ($shiftMelewatiMalam) {
                $jamSelesaiAktual = Carbon::parse(Carbon::parse($hariIni)->addDay()->format('Y-m-d') . ' ' . $jamSelesaiShift->format('H:i:s'));
                // Batas maksimal tetap sampai akhir hari jadwal
                $batasMaksimal = Carbon::parse($hariIni . ' 23:59:59');
            } else {
                $jamSelesaiAktual = Carbon::parse($hariIni . ' ' . $jamSelesaiShift->format('H:i:s'));
                $batasMaksimal = $jamSelesaiAktual;
            }

            // Toleransi 15 menit sebelum jam mulai
            $TOLERANSI_MENIT = 15;
            $batasMinimal = $jamMulaiAktual->copy()->subMinutes($TOLERANSI_MENIT);

            // Cek apakah presensi terlalu awal
            if ($jamSekarang->lessThan($batasMinimal)) {
                $jamAllow = $batasMinimal->format('H:i');
                return $this->gagalPresensi("Presensi masuk belum bisa dilakukan. Presensi hanya boleh dimulai pada pukul {$jamAllow}");
            }

            // Cek apakah sudah melewati batas maksimal
            if ($jamSekarang->greaterThan($batasMaksimal)) {
                $jam = $batasMaksimal->format('H:i');
                return $this->gagalPresensi("Presensi masuk sudah tidak dapat dilakukan. Batas maksimal pukul {$jam}. Hubungi admin untuk input manual");
            }

            // LANGKAH 6: Hitung keterlambatan dan tentukan status
            $statusKehadiran = 'hadir';
            $keterangan = null;
            $menitTerlambat = 0;

            if ($jamSekarang->greaterThan($jamMulaiAktual)) {
                // ===== PERBAIKAN: Gunakan floor() untuk menghilangkan desimal =====
                $menitTerlambat = floor($jamMulaiAktual->diffInMinutes($jamSekarang));
                
                // Toleransi 5 menit untuk dianggap on-time
                if ($menitTerlambat > 5) {
                    $statusKehadiran = 'terlambat';
                    $keterangan = $this->formatKeterlambatan($menitTerlambat);
                }
            }

            // LANGKAH 7: Simpan presensi
            if ($presensiLama) {
                $presensiLama->update([
                    'jam_masuk' => $jamSekarang->format('H:i:s'),
                    'status_kehadiran' => $statusKehadiran,
                    'keterangan' => $keterangan,
                ]);
            } else {
                Presensi::create([
                    'jadwal_id' => $jadwal->id,
                    'pegawai_no_id_card' => $noIdCard,
                    'tanggal' => $hariIni,
                    'jam_masuk' => $jamSekarang->format('H:i:s'),
                    'status_kehadiran' => $statusKehadiran,
                    'keterangan' => $keterangan,
                ]);
            }

            DB::commit();

            // LANGKAH 8: Kirim pesan sukses
            $jamMasuk = $jamSekarang->format('H:i');
            $infoShift = "{$jadwal->jenisShift->nama_shift} ({$jadwal->jenisShift->jam_mulai} - {$jadwal->jenisShift->jam_selesai})";

            if ($statusKehadiran === 'terlambat') {
                Log::info("Presensi TERLAMBAT (Pegawai): {$pegawai->nama_pegawai} - {$keterangan}");
                return back()->with('warning', "⚠️ Berhasil presensi masuk pukul {$jamMasuk}. {$keterangan}! Shift: {$infoShift}");
            }

            Log::info("Presensi MASUK (Pegawai): {$pegawai->nama_pegawai} pada {$jamMasuk}");
            return back()->with('success', "✅ Berhasil presensi masuk pukul {$jamMasuk}. Shift: {$infoShift}");

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error presensi masuk (Pegawai): ' . $e->getMessage());
            return $this->gagalPresensi('Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    private function prosesPresensiPulang(Pegawai $pegawai)
    {
        DB::beginTransaction();
        try {
            $noIdCard = $pegawai->no_id_card;
            $hariIni = now()->format('Y-m-d');
            $jamSekarang = now();

            // LANGKAH 1: Cari presensi yang sudah masuk tapi belum pulang
            // Prioritas: hari ini dulu, baru kemarin (untuk shift melewati malam)
            $presensi = Presensi::with(['jadwal.jenisShift'])
                ->where('pegawai_no_id_card', $noIdCard)
                ->where(function($query) use ($hariIni) {
                    $kemarin = Carbon::parse($hariIni)->subDay()->format('Y-m-d');
                    $query->whereDate('tanggal', $hariIni)
                          ->orWhereDate('tanggal', $kemarin);
                })
                ->whereNotNull('jam_masuk')
                ->whereNull('jam_pulang')
                ->orderBy('tanggal', 'desc')
                ->first();

            if (!$presensi) {
                return $this->gagalPresensi("Anda belum melakukan presensi masuk atau sudah presensi pulang");
            }

            // LANGKAH 2: Cek apakah sudah presensi masuk
            if (!$presensi->sudahPresensiMasuk()) {
                return $this->gagalPresensi("Anda belum melakukan presensi masuk");
            }

            // LANGKAH 3: Cek apakah sudah presensi pulang
            if ($presensi->sudahPresensiPulang()) {
                $jam = Carbon::parse($presensi->jam_pulang)->format('H:i');
                return $this->gagalPresensi(
                    "Anda sudah melakukan presensi pulang pada pukul {$jam}",
                    'warning'
                );
            }

            // LANGKAH 4: Validasi waktu presensi pulang
            $jamMulaiShift = Carbon::parse($presensi->jadwal->jenisShift->jam_mulai);
            $jamSelesaiShift = Carbon::parse($presensi->jadwal->jenisShift->jam_selesai);
            $tanggalPresensi = Carbon::parse($presensi->tanggal);
            
            // Cek apakah shift melewati tengah malam
            $shiftMelewatiMalam = $jamSelesaiShift->lessThan($jamMulaiShift);
            
            // PENTING: Gunakan tanggal presensi masuk, bukan tanggal hari ini
            if ($shiftMelewatiMalam) {
                // Shift melewati malam: jam selesai di hari berikutnya dari tanggal presensi
                $jamSelesaiAktual = Carbon::parse(
                    $tanggalPresensi->copy()->addDay()->format('Y-m-d') . ' ' . 
                    $jamSelesaiShift->format('H:i:s')
                );
                
                // Batas maksimal untuk presensi pulang:
                // Sampai akhir hari berikutnya (hari ketika shift seharusnya selesai)
                $batasMaksimal = Carbon::parse(
                    $tanggalPresensi->copy()->addDay()->format('Y-m-d') . ' 23:59:59'
                );
            } else {
                // Shift normal: jam selesai di hari yang sama dengan tanggal presensi
                $jamSelesaiAktual = Carbon::parse(
                    $tanggalPresensi->format('Y-m-d') . ' ' . 
                    $jamSelesaiShift->format('H:i:s')
                );
                
                // Batas maksimal: sampai akhir hari presensi
                $batasMaksimal = Carbon::parse(
                    $tanggalPresensi->format('Y-m-d') . ' 23:59:59'
                );
            }
            
            // Cek batas minimal: harus sudah sampai jam selesai shift
            if ($jamSekarang->lessThan($jamSelesaiAktual)) {
                $jam = $jamSelesaiAktual->format('H:i');
                $tanggal = $jamSelesaiAktual->format('d/m/Y');
                return $this->gagalPresensi(
                    "Presensi pulang hanya bisa dilakukan mulai pukul {$jam} ({$tanggal})"
                );
            }
            
            // Cek batas maksimal: tidak boleh terlalu lama setelah shift selesai
            if ($jamSekarang->greaterThan($batasMaksimal)) {
                $jam = $batasMaksimal->format('H:i');
                $tanggal = $batasMaksimal->format('d/m/Y');
                return $this->gagalPresensi(
                    "Presensi pulang sudah melewati batas maksimal (pukul {$jam}, {$tanggal}). " .
                    "Hubungi admin untuk input manual"
                );
            }

            // LANGKAH 5: Cek apakah pegawai sudah ada jadwal baru hari ini
            // (untuk mencegah conflict jika sudah presensi masuk di shift baru)
            if ($presensi->tanggal !== $hariIni) {
                $presensiBaruHariIni = Presensi::where('pegawai_no_id_card', $noIdCard)
                    ->whereDate('tanggal', $hariIni)
                    ->whereNotNull('jam_masuk')
                    ->exists();
                
                if ($presensiBaruHariIni) {
                    return $this->gagalPresensi(
                        "Anda sudah melakukan presensi masuk untuk shift hari ini. " .
                        "Hubungi admin untuk menyelesaikan presensi shift sebelumnya"
                    );
                }
            }

            // LANGKAH 6: Update presensi pulang
            $presensi->update([
                'jam_pulang' => $jamSekarang->format('H:i:s'),
            ]);

            DB::commit();

            // LANGKAH 7: Kirim pesan sukses dengan informasi lengkap
            $jamPulang = $jamSekarang->format('H:i');
            $tanggalPulang = $jamSekarang->format('d/m/Y');
            $durasiKerja = $this->hitungDurasiKerja($presensi->jam_masuk, $jamSekarang);
            $infoShift = $presensi->jadwal->jenisShift->nama_shift;
            
            // Tambahkan info jika presensi pulang di hari berbeda dengan presensi masuk
            $pesanTambahan = '';
            if ($presensi->tanggal !== $hariIni) {
                $tanggalMasuk = Carbon::parse($presensi->tanggal)->format('d/m/Y');
                $pesanTambahan = " (Shift dari {$tanggalMasuk})";
            }

            Log::info("Presensi PULANG (Pegawai): {$pegawai->nama_pegawai} pada {$jamPulang} {$tanggalPulang}. Durasi: {$durasiKerja}");
            
            return back()->with('success', 
                "✅ Berhasil presensi pulang pukul {$jamPulang} ({$tanggalPulang}). " .
                "Shift: {$infoShift}{$pesanTambahan}. Durasi kerja: {$durasiKerja}"
            );

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error presensi pulang (Pegawai): ' . $e->getMessage());
            return $this->gagalPresensi('Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    /**
     * Halaman riwayat presensi pegawai
     */
    /**
 * Halaman riwayat presensi pegawai
 */
public function riwayat(Request $request)
{
    $user = Auth::user();

    $pegawai = Pegawai::with('jabatan')
        ->where('user_id', $user->id)
        ->first();

    if (!$pegawai) {
        return redirect()->route('pegawai.dashboard')
            ->with('error', '❌ Data pegawai tidak ditemukan. Hubungi admin.');
    }

    // Ambil filter
    $tanggal = $request->tanggal;
    $bulan   = $request->bulan;
    $tahun   = $request->tahun;

    // Query dasar
    $query = Presensi::with(['jadwal.jenisShift'])
        ->where('pegawai_no_id_card', $pegawai->no_id_card);

    // Filter tanggal
    if ($tanggal) {
        $query->whereDate('tanggal', $tanggal);
    }

    // Filter bulan
    if ($bulan) {
        $query->whereMonth('tanggal', $bulan);
    }

    // Filter tahun
    if ($tahun) {
        $query->whereYear('tanggal', $tahun);
    }

    // Ambil data
    $presensi = $query
        ->orderBy('tanggal', 'desc')
        ->get();

    // Statistik
    $stats = [
        'total' => $presensi->count(),
        'hadir' => $presensi->where('status_kehadiran', 'hadir')->count(),
        'terlambat' => $presensi->where('status_kehadiran', 'terlambat')->count(),
        'izin' => $presensi->where('status_kehadiran', 'izin')->count(),
        'sakit' => $presensi->where('status_kehadiran', 'sakit')->count(),
        'cuti' => $presensi->where('status_kehadiran', 'cuti')->count(),
        'dinas' => $presensi->where('status_kehadiran', 'dinas')->count(),
        'tanpa_keterangan' => $presensi->where('status_kehadiran', 'tanpa_keterangan')->count(),
    ];

    return view('pegawai.presensi.riwayat', compact(
        'pegawai',
        'presensi',
        'stats',
        'tanggal',
        'bulan',
        'tahun'
    ));
}

    // ==========================================
    // HELPER FUNCTIONS
    // ==========================================

    /**
     * Format pesan keterlambatan
     */
    private function formatKeterlambatan($menitTerlambat)
    {
        if ($menitTerlambat < 60) {
            return "Terlambat {$menitTerlambat} menit";
        }
        
        $jam = floor($menitTerlambat / 60);
        $menit = $menitTerlambat % 60;
        
        if ($menit > 0) {
            return "Terlambat {$jam} jam {$menit} menit";
        }
        
        return "Terlambat {$jam} jam";
    }

    private function hitungDurasiKerja($jamMasuk, $jamPulang)
    {
        // Parse jam masuk dan pulang
        $masuk = is_string($jamMasuk) ? Carbon::parse($jamMasuk) : $jamPulang->copy()->setTimeFromTimeString($jamMasuk);
        $pulang = is_string($jamPulang) ? Carbon::parse($jamPulang) : $jamPulang;
        
        // Jika jam pulang lebih kecil dari jam masuk, berarti melewati tengah malam
        // Tambahkan 1 hari ke jam pulang
        if ($pulang->format('H:i:s') < $masuk->format('H:i:s')) {
            $pulang->addDay();
        }
        
        $durasiMenit = $masuk->diffInMinutes($pulang);
        $jam = floor($durasiMenit / 60);
        $menit = $durasiMenit % 60;

        return sprintf('%d jam %d menit', $jam, $menit);
    }

    /**
     * Redirect gagal presensi
     */
    private function gagalPresensi($pesan, $tipe = 'error')
    {
        DB::rollback();
        return back()->with($tipe, '❌ ' . $pesan);
    }
}