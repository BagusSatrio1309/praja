<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Jadwal;
use App\Models\Jabatan;
use App\Models\Pegawai;
use App\Models\Presensi;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;

class PresensiController extends Controller
{

    public function index(Request $request)
    {
        Carbon::setLocale('id');


        $jabatans = Jabatan::all();
        $tanggal = $request->input('tanggal', now()->format('Y-m-d'));
        $tanggalCarbon = Carbon::parse($tanggal);
        
        // Ambil semua jadwal untuk tanggal tersebut
        $jadwalQuery = Jadwal::with(['pegawai.jabatan', 'jenisShift'])
            ->whereDate('tanggal', $tanggalCarbon)
            ->when($request->jabatan_id, function ($query) use ($request) {
                $query->whereHas('pegawai', function ($q) use ($request) {
                    $q->where('jabatan_id', $request->jabatan_id);
                });
            })
            ->orderByRaw('(SELECT jabatan_id FROM pegawais WHERE no_id_card = jadwal.pegawai_no_id_card)')
            ->orderByRaw('(SELECT nama_pegawai FROM pegawais WHERE no_id_card = jadwal.pegawai_no_id_card)')
            ->get();
        
        // Ambil data presensi untuk tanggal tersebut
        $presensiData = Presensi::whereDate('tanggal', $tanggalCarbon)
            ->get()
            ->keyBy('jadwal_id');
        
        // Gabungkan jadwal dengan presensi
        $dataPresensi = $jadwalQuery->map(function ($jadwal) use ($presensiData) {
            $presensi = $presensiData->get($jadwal->id);
            
            return (object) [
                'jadwal' => $jadwal,
                'pegawai' => $jadwal->pegawai,
                'presensi' => $presensi,
                'status_pekerja' => $jadwal->pegawai->status_pekerja,
                'is_libur' => in_array($jadwal->jenisShift->kode_shift, ['L']),
            ];
        });
        
        // Hitung statistik kehadiran
        $presensiHariIni = $presensiData->values();
        $stats = [
            'total_pegawai' => $dataPresensi->count(),
            'sudah_presensi' => $presensiHariIni->count(),
            'belum_presensi' => $dataPresensi->count() - $presensiHariIni->count(),
            'hadir' => $presensiHariIni->where('status_kehadiran', 'hadir')->count(),
            'terlambat' => $presensiHariIni->where('status_kehadiran', 'terlambat')->count(),
            'izin' => $presensiHariIni->where('status_kehadiran', 'izin')->count(),
            'sakit' => $presensiHariIni->where('status_kehadiran', 'sakit')->count(),
            'cuti' => $presensiHariIni->where('status_kehadiran', 'cuti')->count(),
            'dinas' => $presensiHariIni->where('status_kehadiran', 'dinas')->count(),
            'tanpa_keterangan' => $presensiHariIni->where('status_kehadiran', 'tanpa_keterangan')->count(),
            'libur' => $dataPresensi->where('is_libur', true)->count(),
        ];

        return view('admin.presensi.index', compact('dataPresensi', 'jabatans', 'tanggal', 'stats'));
    }
 function formPresensi()
    {
        return view('admin.presensi.form-presensi');
    }
    public function storePresensi(Request $request)
    {
        // Validasi input
        $rules = [
            'jenis_presensi' => 'required|in:masuk,pulang',
            'no_id_card' => 'required|exists:pegawais,no_id_card',
        ];
        
        $messages = [
            'jenis_presensi.required' => 'Pilih jenis presensi (masuk atau pulang)',
            'jenis_presensi.in' => 'Jenis presensi tidak valid. Harus masuk atau pulang',
            'no_id_card.required' => 'Nomor ID Card wajib diisi',
            'no_id_card.exists' => 'Nomor ID Card tidak ditemukan di database',
        ];
        
        // Jika ada alasan luar jadwal, wajib diisi minimal 20 karakter
        if ($request->has('alasan_luar_jadwal')) {
            $rules['alasan_luar_jadwal'] = 'required|string|min:20|max:500';
            $messages['alasan_luar_jadwal.required'] = 'Alasan wajib diisi';
            $messages['alasan_luar_jadwal.min'] = 'Alasan minimal 20 karakter';
            $messages['alasan_luar_jadwal.max'] = 'Alasan maksimal 500 karakter';
        }
        
        $request->validate($rules, $messages);

        // Arahkan ke fungsi yang sesuai
        if ($request->jenis_presensi === 'masuk') {
            return $this->prosesPresensiMasuk($request);
        } else {
            return $this->prosesPresensiPulang($request);
        }
    }
    private function prosesPresensiMasuk(Request $request)
    {
        DB::beginTransaction();
        try {
            $noIdCard = $request->no_id_card;
            $hariIni = now()->format('Y-m-d');
            $jamSekarang = now();

            // LANGKAH 1: Cari data pegawai (gunakan where supaya tidak tergantung PK)
            $pegawai = Pegawai::with('jabatan')->where('no_id_card', $noIdCard)->first();
            if (!$pegawai) {
                return $this->gagalPresensi('Pegawai tidak ditemukan');
            }

            // LANGKAH 2: Cek apakah pegawai aktif
            if (!$pegawai->isAktif()) {
                return $this->gagalPresensi("Pegawai {$pegawai->nama_pegawai} berstatus NON-AKTIF dan tidak bisa melakukan presensi");
            }

            // LANGKAH 3: Cari jadwal pegawai hari ini
            $jadwal = Jadwal::with('jenisShift')
                ->where('pegawai_no_id_card', $noIdCard)
                ->whereDate('tanggal', $hariIni)
                ->first();

            if (!$jadwal) {
                return $this->gagalPresensi("Tidak ada jadwal kerja untuk {$pegawai->nama_pegawai} pada hari ini");
            }

            // LANGKAH 4: Cek apakah pegawai sedang libur
            if (in_array($jadwal->jenisShift->kode_shift, ['L'])) {
                return $this->gagalPresensi("{$pegawai->nama_pegawai} sedang LIBUR hari ini. Presensi tidak dapat dilakukan");
            }

            // LANGKAH 5: Cek apakah sudah ada presensi sebelumnya
            $presensiLama = Presensi::where('jadwal_id', $jadwal->id)
                ->whereDate('tanggal', $hariIni)
                ->first();

            if ($presensiLama) {
                // Jika sudah presensi masuk
                if ($presensiLama->sudahPresensiMasuk()) {
                    $jam = Carbon::parse($presensiLama->jam_masuk)->format('H:i');
                    return $this->gagalPresensi(
                        "{$pegawai->nama_pegawai} sudah melakukan presensi masuk pada pukul {$jam}",
                        'warning'
                    );
                }
                
                // Jika sudah ada status manual (izin, sakit, cuti, dll)
                if (in_array($presensiLama->status_kehadiran, ['izin', 'sakit', 'cuti', 'tanpa_keterangan', 'dinas'])) {
                    $status = strtoupper(str_replace('_', ' ', $presensiLama->status_kehadiran));
                    return $this->gagalPresensi("{$pegawai->nama_pegawai} sudah tercatat {$status} hari ini. Presensi tidak dapat dilakukan");
                }
            }

            // LANGKAH 6: CEK APAKAH PRESENSI DILUAR JAM JADWAL
            $jamMulaiShift = Carbon::parse($jadwal->jenisShift->jam_mulai);
            $jamSelesaiShift = Carbon::parse($jadwal->jenisShift->jam_selesai);
            $shiftMelewatiMalam = $jamSelesaiShift->lessThan($jamMulaiShift);
            
            $jamMulaiAktual = Carbon::parse($hariIni . ' ' . $jamMulaiShift->format('H:i:s'));
            
            if ($shiftMelewatiMalam) {
                $jamSelesaiAktual = Carbon::parse(Carbon::parse($hariIni)->addDay()->format('Y-m-d') . ' ' . $jamSelesaiShift->format('H:i:s'));
            } else {
                $jamSelesaiAktual = Carbon::parse($hariIni . ' ' . $jamSelesaiShift->format('H:i:s'));
            }

            // TOLERANSI UNTUK CEK "DILUAR JADWAL"
            // 2 jam sebelum shift sampai 2 jam setelah jam selesai shift
            $batasMinimalWarning = $jamMulaiAktual->copy()->subHours(2);
            $batasMaksimalWarning = $jamSelesaiAktual->copy()->addHours(2);

            $isLuarJadwal = $jamSekarang->lessThan($batasMinimalWarning) || 
                            $jamSekarang->greaterThan($batasMaksimalWarning);

            // JIKA PRESENSI DILUAR JADWAL & BELUM ADA ALASAN
            if ($isLuarJadwal && empty($request->alasan_luar_jadwal)) {
                
                // HITUNG SELISIH WAKTU
                if ($jamSekarang->lessThan($jamMulaiAktual)) {
                    $selisihMenit = $jamSekarang->diffInMinutes($jamMulaiAktual);
                    $selisihText = $this->formatSelisihWaktu($selisihMenit) . " SEBELUM jam mulai shift";
                } else {
                    $selisihMenit = $jamMulaiAktual->diffInMinutes($jamSekarang);
                    $selisihText = $this->formatSelisihWaktu($selisihMenit) . " SETELAH jam mulai shift";
                }

                // KIRIM KE VIEW KONFIRMASI
                return view('admin.presensi.konfirmasi-luar-jadwal', [
                    'pegawai' => $pegawai,
                    'jadwal' => $jadwal,
                    'jam_sekarang' => $jamSekarang->format('H:i'),
                    'tanggal_sekarang' => $jamSekarang->format('d/m/Y'),
                    'selisih_waktu' => $selisihText,
                    'jenis_presensi' => 'masuk',
                    'no_id_card' => $noIdCard,
                ]);
            }

            // LANGKAH 7: Hitung keterlambatan (jika dalam range jadwal normal)
            $statusKehadiran = 'hadir';
            $keterangan = $request->alasan_luar_jadwal ?? null;
            $menitTerlambat = 0;

            if (!$isLuarJadwal) {
                // Presensi dalam jadwal normal, hitung keterlambatan
                if ($jamSekarang->greaterThan($jamMulaiAktual)) {
                    $menitTerlambat = $jamMulaiAktual->diffInMinutes($jamSekarang);
                    
                    if ($menitTerlambat > 5) {
                        $statusKehadiran = 'terlambat';
                        $keterangan = $this->formatKeterlambatan($menitTerlambat);
                    }
                }
            } else {
                // Presensi diluar jadwal, tambahkan prefix di keterangan
                $keterangan = "⚠️ PRESENSI DILUAR JAM JADWAL (Masuk {$jamSekarang->format('H:i')}, Jadwal {$jamMulaiShift->format('H:i')}-{$jamSelesaiShift->format('H:i')}): " . $keterangan;
                
                // Log WARNING untuk audit
                Log::warning("PRESENSI DILUAR JADWAL: {$pegawai->nama_pegawai} masuk pada {$jamSekarang->format('H:i')} (Jadwal: {$jamMulaiShift->format('H:i')}-{$jamSelesaiShift->format('H:i')})");
            }

            // LANGKAH 8: Simpan presensi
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

            // LANGKAH 9: Kirim pesan sukses
            $jamMasuk = $jamSekarang->format('H:i');
            $infoShift = "{$jadwal->jenisShift->nama_shift} ({$jadwal->jenisShift->jam_mulai} - {$jadwal->jenisShift->jam_selesai})";

            if ($isLuarJadwal) {
                Log::info("Presensi MASUK (DILUAR JADWAL): {$pegawai->nama_pegawai} pada {$jamMasuk}");
                return redirect()->route('admin.presensi.formPresensi')
                    ->with('warning', "⚠️ {$pegawai->nama_pegawai} berhasil presensi masuk pukul {$jamMasuk} (DILUAR JAM JADWAL). Shift: {$infoShift}");
            }

            if ($statusKehadiran === 'terlambat') {
                Log::info("Presensi TERLAMBAT: {$pegawai->nama_pegawai} - {$keterangan}");
                return redirect()->route('admin.presensi.formPresensi')
                    ->with('warning', "⚠️ {$pegawai->nama_pegawai} berhasil presensi masuk pukul {$jamMasuk}. {$keterangan}! Shift: {$infoShift}");
            }

            Log::info("Presensi MASUK: {$pegawai->nama_pegawai} pada {$jamMasuk}");
            return redirect()->route('admin.presensi.formPresensi')
                ->with('success', "✅ {$pegawai->nama_pegawai} berhasil presensi masuk pukul {$jamMasuk}. Shift: {$infoShift}");

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error presensi masuk: ' . $e->getMessage());
            return $this->gagalPresensi('Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    private function prosesPresensiPulang(Request $request)
    {
        DB::beginTransaction();
        try {
            $noIdCard = $request->no_id_card;
            $hariIni = now()->format('Y-m-d');
            $jamSekarang = now();

            // LANGKAH 1: Cari data pegawai
            $pegawai = Pegawai::with('jabatan')->where('no_id_card', $noIdCard)->first();
            if (!$pegawai) {
                return $this->gagalPresensi('Pegawai tidak ditemukan');
            }

            // LANGKAH 2: Cari presensi yang sudah masuk tapi belum pulang
            $presensi = Presensi::with(['jadwal.jenisShift'])
                ->where('pegawai_no_id_card', $noIdCard)
                ->where(function($query) use ($hariIni) {
                    $query->whereDate('tanggal', $hariIni)
                          ->orWhereDate('tanggal', Carbon::parse($hariIni)->subDay()->format('Y-m-d'));
                })
                ->whereNotNull('jam_masuk')
                ->whereNull('jam_pulang')
                ->orderBy('tanggal', 'desc')
                ->first();

            if (!$presensi) {
                return $this->gagalPresensi("{$pegawai->nama_pegawai} belum melakukan presensi masuk atau sudah presensi pulang");
            }

            // LANGKAH 3: Cek apakah sudah presensi masuk
            if (!$presensi->sudahPresensiMasuk()) {
                return $this->gagalPresensi("{$pegawai->nama_pegawai} belum melakukan presensi masuk");
            }

            // LANGKAH 4: Cek apakah sudah presensi pulang
            if ($presensi->sudahPresensiPulang()) {
                $jam = Carbon::parse($presensi->jam_pulang)->format('H:i');
                return $this->gagalPresensi(
                    "{$pegawai->nama_pegawai} sudah melakukan presensi pulang pada pukul {$jam}",
                    'warning'
                );
            }

            // LANGKAH 5: CEK APAKAH PRESENSI PULANG DILUAR JADWAL
            $jamMulaiShift = Carbon::parse($presensi->jadwal->jenisShift->jam_mulai);
            $jamSelesaiShift = Carbon::parse($presensi->jadwal->jenisShift->jam_selesai);
            $tanggalPresensi = Carbon::parse($presensi->tanggal);
            
            $shiftMelewatiMalam = $jamSelesaiShift->lessThan($jamMulaiShift);
            
            // Tentukan jam selesai shift yang sebenarnya
            if ($shiftMelewatiMalam) {
                $jamSelesaiAktual = Carbon::parse($tanggalPresensi->copy()->addDay()->format('Y-m-d') . ' ' . $jamSelesaiShift->format('H:i:s'));
            } else {
                $jamSelesaiAktual = Carbon::parse($tanggalPresensi->format('Y-m-d') . ' ' . $jamSelesaiShift->format('H:i:s'));
            }
            
            // TOLERANSI CEK LUAR JADWAL PULANG
            // 4 jam sebelum jam selesai sampai 12 jam setelah jam selesai
            $batasMinimalWarning = $jamSelesaiAktual->copy()->subHours(4);
            $batasMaksimalWarning = $jamSelesaiAktual->copy()->addHours(12);
            
            $isLuarJadwal = $jamSekarang->lessThan($batasMinimalWarning) || 
                            $jamSekarang->greaterThan($batasMaksimalWarning);
            
            // JIKA PRESENSI PULANG DILUAR JADWAL & BELUM ADA ALASAN
            if ($isLuarJadwal && empty($request->alasan_luar_jadwal)) {
                
                // HITUNG SELISIH WAKTU
                if ($jamSekarang->lessThan($jamSelesaiAktual)) {
                    $selisihMenit = $jamSekarang->diffInMinutes($jamSelesaiAktual);
                    $selisihText = $this->formatSelisihWaktu($selisihMenit) . " SEBELUM jam selesai shift";
                } else {
                    $selisihMenit = $jamSelesaiAktual->diffInMinutes($jamSekarang);
                    $selisihText = $this->formatSelisihWaktu($selisihMenit) . " SETELAH jam selesai shift";
                }
                
                // KIRIM KE VIEW KONFIRMASI
                return view('admin.presensi.konfirmasi-luar-jadwal', [
                    'pegawai' => $pegawai,
                    'jadwal' => $presensi->jadwal,
                    'jam_sekarang' => $jamSekarang->format('H:i'),
                    'tanggal_sekarang' => $jamSekarang->format('d/m/Y'),
                    'tanggal_masuk' => Carbon::parse($presensi->tanggal)->format('d/m/Y'),
                    'jam_masuk' => Carbon::parse($presensi->jam_masuk)->format('H:i'),
                    'selisih_waktu' => $selisihText,
                    'jenis_presensi' => 'pulang',
                    'no_id_card' => $noIdCard,
                ]);
            }

            // LANGKAH 6: Update presensi pulang
            $keterangan = $presensi->keterangan;
            
            if ($isLuarJadwal) {
                $keteranganBaru = "⚠️ PRESENSI PULANG DILUAR JAM JADWAL (Pulang {$jamSekarang->format('H:i')}, Jadwal selesai {$jamSelesaiShift->format('H:i')}): " . $request->alasan_luar_jadwal;
                
                // Jika sudah ada keterangan sebelumnya (misal dari presensi masuk), gabungkan
                if ($keterangan) {
                    $keterangan .= " | " . $keteranganBaru;
                } else {
                    $keterangan = $keteranganBaru;
                }
                
                // Log WARNING untuk audit
                Log::warning("PRESENSI PULANG DILUAR JADWAL: {$pegawai->nama_pegawai} pulang pada {$jamSekarang->format('H:i')} (Jadwal selesai: {$jamSelesaiShift->format('H:i')})");
            }
            
            $presensi->update([
                'jam_pulang' => $jamSekarang->format('H:i:s'),
                'keterangan' => $keterangan,
            ]);

            DB::commit();

            // LANGKAH 7: Pesan sukses
            $jamPulang = $jamSekarang->format('H:i');
            $durasiKerja = $this->hitungDurasiKerja($presensi->jam_masuk, $jamSekarang);
            $infoShift = $presensi->jadwal->jenisShift->nama_shift;

            if ($isLuarJadwal) {
                Log::info("Presensi PULANG (DILUAR JADWAL): {$pegawai->nama_pegawai} pada {$jamPulang}. Durasi: {$durasiKerja}");
                return redirect()->route('admin.presensi.formPresensi')
                    ->with('warning', "⚠️ {$pegawai->nama_pegawai} berhasil presensi pulang pukul {$jamPulang} (DILUAR JAM JADWAL). Shift: {$infoShift}. Durasi kerja: {$durasiKerja}");
            }

            Log::info("Presensi PULANG: {$pegawai->nama_pegawai} pada {$jamPulang}. Durasi: {$durasiKerja}");
            return redirect()->route('admin.presensi.formPresensi')
                ->with('success', "✅ {$pegawai->nama_pegawai} berhasil presensi pulang pukul {$jamPulang}. Shift: {$infoShift}. Durasi kerja: {$durasiKerja}");

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error presensi pulang: ' . $e->getMessage());
            return $this->gagalPresensi('Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }
    
    public function rekap(Request $request)
    {
        $jabatans = Jabatan::all();
        $pegawais = Pegawai::aktif()->orderBy('nama_pegawai')->get();
        
        // Ambil filter dari request
        $bulan = (int) $request->input('bulan', now()->month);
        $tahun = (int) $request->input('tahun', now()->year);
        $pegawaiId = $request->input('pegawai_id');
        $jabatanId = $request->input('jabatan_id');
        
        // Hitung tanggal awal dan akhir bulan
        $tanggalAwal = Carbon::create($tahun, $bulan, 1)->startOfMonth();
        $tanggalAkhir = Carbon::create($tahun, $bulan, 1)->endOfMonth();
        
        // Ambil data presensi
        $presensi = Presensi::with(['pegawai.jabatan', 'jadwal.jenisShift'])
            ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
            ->when($pegawaiId, fn($q) => $q->where('pegawai_no_id_card', $pegawaiId))
            ->when($jabatanId, fn($q) => $q->whereHas('pegawai', fn($q2) => $q2->where('jabatan_id', $jabatanId)))
            ->orderBy('tanggal', 'desc')
            ->orderBy('pegawai_no_id_card', 'asc')
            ->get();

        // Hitung statistik
        $stats = [
            'total_presensi' => $presensi->count(),
            'hadir' => $presensi->where('status_kehadiran', 'hadir')->count(),
            'terlambat' => $presensi->where('status_kehadiran', 'terlambat')->count(),
            'izin' => $presensi->where('status_kehadiran', 'izin')->count(),
            'sakit' => $presensi->where('status_kehadiran', 'sakit')->count(),
            'cuti' => $presensi->where('status_kehadiran', 'cuti')->count(),
            'dinas' => $presensi->where('status_kehadiran', 'dinas')->count(),
            'tanpa_keterangan' => $presensi->where('status_kehadiran', 'tanpa_keterangan')->count(),
        ];

        // Rekap per pegawai
        $rekapPerPegawai = $presensi->groupBy('pegawai_no_id_card')->map(function ($items) {
            return [
                'pegawai' => $items->first()->pegawai,
                'total' => $items->count(),
                'hadir' => $items->where('status_kehadiran', 'hadir')->count(),
                'terlambat' => $items->where('status_kehadiran', 'terlambat')->count(),
                'izin' => $items->where('status_kehadiran', 'izin')->count(),
                'sakit' => $items->where('status_kehadiran', 'sakit')->count(),
                'cuti' => $items->where('status_kehadiran', 'cuti')->count(),
                'dinas' => $items->where('status_kehadiran', 'dinas')->count(),
                'tanpa_keterangan' => $items->where('status_kehadiran', 'tanpa_keterangan')->count(),
            ];
        });

        return view('admin.presensi.rekap', compact(
            'presensi', 
            'jabatans', 
            'pegawais', 
            'stats', 
            'rekapPerPegawai',
            'bulan',
            'tahun',
            'pegawaiId',
            'jabatanId'
        ));
    }
    
    public function formInputManual()
    {
        $pegawais = Pegawai::aktif()->with('jabatan')->orderBy('nama_pegawai')->get();
        return view('admin.presensi.input-manual', compact('pegawais'));
    }

    public function storeInputManual(Request $request)
    {
        // Validasi input
        $request->validate([
            'pegawai_no_id_card' => 'required|exists:pegawais,no_id_card',
            'tanggal' => [
                'required',
                'date',
                'after_or_equal:' . Carbon::now()->subDays(7)->format('Y-m-d'),
                'before_or_equal:' . Carbon::now()->format('Y-m-d'),
            ],
            'status_kehadiran' => 'required|in:izin,sakit,cuti,tanpa_keterangan,dinas',
            'keterangan' => 'nullable|string|max:500',
            'konfirmasi_ubah' => 'nullable|in:yes',
        ], [
            'pegawai_no_id_card.required' => 'Silakan pilih pegawai terlebih dahulu',
            'pegawai_no_id_card.exists' => 'Data pegawai tidak ditemukan di database',
            'tanggal.required' => 'Tanggal wajib diisi',
            'tanggal.date' => 'Format tanggal tidak valid',
            'status_kehadiran.required' => 'Status kehadiran wajib dipilih',
            'status_kehadiran.in' => 'Status kehadiran tidak valid. Pilih salah satu: Izin, Sakit, Cuti, Tanpa Keterangan, atau Dinas',
            'keterangan.max' => 'Keterangan terlalu panjang. Maksimal 500 karakter',
        ]);

        DB::beginTransaction();
        try {
            $noIdCard = $request->pegawai_no_id_card;
            $tanggal = $request->tanggal;
            $tanggalCarbon = Carbon::parse($tanggal);

            // LANGKAH 1: Cari data pegawai
            $pegawai = Pegawai::with('jabatan')->where('no_id_card', $noIdCard)->first();
            if (!$pegawai) {
                return $this->gagalInputManual('Pegawai tidak ditemukan');
            }

            // LANGKAH 2: Cek apakah pegawai aktif
            if (!$pegawai->isAktif()) {
                return $this->gagalInputManual("Pegawai {$pegawai->nama_pegawai} berstatus NON-AKTIF dan tidak bisa dibuatkan presensi");
            }

            // LANGKAH 3: Validasi tanggal
            $minTanggal = now()->subDays(7);
            $maxTanggal = now();
            
            if ($tanggalCarbon->lessThan($minTanggal)) {
                return $this->gagalInputManual("Tanggal terlalu lama. Maksimal hanya 7 hari ke belakang dari hari ini.");
            }

            if ($tanggalCarbon->greaterThan($maxTanggal)) {
                return $this->gagalInputManual("Tanggal tidak boleh melebihi hari ini.");
            }

            // LANGKAH 4: Cari jadwal pada tanggal tersebut
            $jadwal = Jadwal::with('jenisShift')
                ->where('pegawai_no_id_card', $noIdCard)
                ->whereDate('tanggal', $tanggal)
                ->first();

            if (!$jadwal) {
                return $this->gagalInputManual("Tidak ada jadwal kerja untuk {$pegawai->nama_pegawai} pada tanggal {$tanggalCarbon->format('d/m/Y')}");
            }

            // LANGKAH 5: Cek apakah pegawai sedang libur
            if (in_array($jadwal->jenisShift->kode_shift, ['L'])) {
                return $this->gagalInputManual("{$pegawai->nama_pegawai} sedang LIBUR pada tanggal {$tanggalCarbon->format('d/m/Y')}. Input manual tidak dapat dilakukan");
            }

            // LANGKAH 6: Cek apakah sudah ada presensi
            $presensiLama = Presensi::where('jadwal_id', $jadwal->id)
                ->whereDate('tanggal', $tanggal)
                ->first();

            if ($presensiLama) {
                // Jika sudah ada presensi scan (hadir/terlambat dengan jam masuk)
                if ($presensiLama->sudahPresensiMasuk() && in_array($presensiLama->status_kehadiran, ['hadir', 'terlambat'])) {
                    $jam = Carbon::parse($presensiLama->jam_masuk)->format('H:i');
                    $statusLama = strtoupper($presensiLama->status_kehadiran);
                    
                    // Cek apakah ada konfirmasi dari user
                    if ($request->konfirmasi_ubah !== 'yes') {
                        // Tampilkan halaman konfirmasi
                        return view('admin.presensi.konfirmasi-ubah', [
                            'pegawai' => $pegawai,
                            'tanggal' => $tanggalCarbon->format('d/m/Y'),
                            'tanggal_asli' => $tanggal,
                            'jam_masuk' => $jam,
                            'jam_pulang' => $presensiLama->jam_pulang ? Carbon::parse($presensiLama->jam_pulang)->format('H:i') : '-',
                            'status_lama' => $statusLama,
                            'status_baru' => strtoupper(str_replace('_', ' ', $request->status_kehadiran)),
                            'keterangan_lama' => $presensiLama->keterangan ?? '-',
                            'data_input' => $request->all()
                        ]);
                    }
                    
                    // Jika sudah ada konfirmasi, lanjutkan update
                    $statusBaru = strtoupper(str_replace('_', ' ', $request->status_kehadiran));
                    
                    $presensiLama->update([
                        'status_kehadiran' => $request->status_kehadiran,
                        'jam_masuk' => null,
                        'jam_pulang' => null,
                        'keterangan' => $request->keterangan,
                    ]);

                    DB::commit();
                    Log::info("Update presensi dengan konfirmasi: {$pegawai->nama_pegawai} - dari {$statusLama} ke {$statusBaru}");

                    return redirect()->route('admin.presensi.index', ['tanggal' => $tanggal])
                        ->with('success', "✅ Berhasil mengubah status presensi {$pegawai->nama_pegawai} dari <strong>{$statusLama}</strong> menjadi <strong>{$statusBaru}</strong> pada tanggal {$tanggalCarbon->format('d/m/Y')}");
                }
                
                // Update presensi manual yang sudah ada (izin, sakit, cuti, dll)
                if (in_array($presensiLama->status_kehadiran, ['izin', 'sakit', 'cuti', 'tanpa_keterangan', 'dinas'])) {
                    $statusLama = strtoupper(str_replace('_', ' ', $presensiLama->status_kehadiran));
                    $statusBaru = strtoupper(str_replace('_', ' ', $request->status_kehadiran));
                    
                    // Jika status sama, cukup update keterangan
                    if ($presensiLama->status_kehadiran == $request->status_kehadiran) {
                        $presensiLama->update([
                            'keterangan' => $request->keterangan,
                        ]);

                        DB::commit();
                        Log::info("Update keterangan presensi manual: {$pegawai->nama_pegawai} - {$statusBaru}");

                        return redirect()->route('admin.presensi.index', ['tanggal' => $tanggal])
                            ->with('success', "✅ Berhasil memperbarui keterangan presensi {$statusBaru} untuk {$pegawai->nama_pegawai} pada tanggal {$tanggalCarbon->format('d/m/Y')}");
                    }
                    
                    // Jika status berbeda, update status dan keterangan
                    $presensiLama->update([
                        'status_kehadiran' => $request->status_kehadiran,
                        'keterangan' => $request->keterangan,
                    ]);

                    DB::commit();
                    Log::info("Update presensi manual: {$pegawai->nama_pegawai} - dari {$statusLama} ke {$statusBaru}");

                    return redirect()->route('admin.presensi.index', ['tanggal' => $tanggal])
                        ->with('success', "✅ Berhasil mengubah status presensi {$pegawai->nama_pegawai} dari <strong>{$statusLama}</strong> menjadi <strong>{$statusBaru}</strong> pada tanggal {$tanggalCarbon->format('d/m/Y')}");
                }
            }

            // LANGKAH 7: Buat presensi manual baru
            Presensi::create([
                'jadwal_id' => $jadwal->id,
                'pegawai_no_id_card' => $noIdCard,
                'tanggal' => $tanggal,
                'status_kehadiran' => $request->status_kehadiran,
                'keterangan' => $request->keterangan,
            ]);

            DB::commit();

            $statusText = strtoupper(str_replace('_', ' ', $request->status_kehadiran));
            Log::info("Input manual presensi: {$pegawai->nama_pegawai} - {$statusText}");

            return redirect()->route('admin.presensi.index', ['tanggal' => $tanggal])
                ->with('success', "✅ Berhasil membuat presensi <strong>{$statusText}</strong> untuk {$pegawai->nama_pegawai} pada tanggal {$tanggalCarbon->format('d/m/Y')}");

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error input manual: ' . $e->getMessage());
            return $this->gagalInputManual('Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

public function cetakPDFBulanan(Request $request)
{
    $bulan = (int) $request->input('bulan', now()->month);
    $tahun = (int) $request->input('tahun', now()->year);
    $jabatanId = $request->input('jabatan_id');
    
    // Hitung tanggal awal dan akhir bulan
    $tanggalAwal = Carbon::create($tahun, $bulan, 1)->startOfMonth();
    $tanggalAkhir = Carbon::create($tahun, $bulan, 1)->endOfMonth();
    
    // PERBAIKAN: Ambil SEMUA jadwal di bulan tersebut
    $jadwalBulanIni = Jadwal::with(['pegawai.jabatan', 'jenisShift'])
        ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
        ->when($jabatanId, function ($query) use ($jabatanId) {
            $query->whereHas('pegawai', function ($q) use ($jabatanId) {
                $q->where('jabatan_id', $jabatanId);
            });
        })
        ->get()
        ->groupBy('pegawai_no_id_card');
    
    // Ambil data presensi untuk periode tersebut
    $presensiData = Presensi::whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
        ->get()
        ->groupBy('pegawai_no_id_card');
    
    // Hitung statistik GLOBAL
    $allPresensi = $presensiData->flatten();
    $stats = [
        'total_presensi' => $allPresensi->count(),
        'hadir' => $allPresensi->where('status_kehadiran', 'hadir')->count(),
        'terlambat' => $allPresensi->where('status_kehadiran', 'terlambat')->count(),
        'izin' => $allPresensi->where('status_kehadiran', 'izin')->count(),
        'sakit' => $allPresensi->where('status_kehadiran', 'sakit')->count(),
        'cuti' => $allPresensi->where('status_kehadiran', 'cuti')->count(),
        'dinas' => $allPresensi->where('status_kehadiran', 'dinas')->count(),
        'tanpa_keterangan' => $allPresensi->where('status_kehadiran', 'tanpa_keterangan')->count(),
    ];
    
    // PERBAIKAN: Rekap per pegawai - hanya yang punya jadwal
    $rekapPerPegawai = $jadwalBulanIni->map(function ($jadwalPegawai, $noIdCard) use ($presensiData) {
        $pegawai = $jadwalPegawai->first()->pegawai;
        $presensiPegawai = $presensiData->get($noIdCard, collect());
        
        // Hitung jumlah hari libur dari jadwal
        $jumlahLibur = $jadwalPegawai->filter(function($jadwal) {
            return in_array($jadwal->jenisShift->kode_shift, ['L']);
        })->count();
        
        // Total hari kerja (tidak termasuk libur)
        $totalHariKerja = $jadwalPegawai->count() - $jumlahLibur;
        
        // Hitung yang sudah presensi
        $totalPresensi = $presensiPegawai->count();
        
        // Belum presensi = Tanpa Keterangan
        $belumPresensi = $totalHariKerja - $totalPresensi;
        $tanpaKeterangan = $presensiPegawai->where('status_kehadiran', 'tanpa_keterangan')->count() + $belumPresensi;
        
        return [
            'pegawai' => $pegawai,
            'total' => $totalPresensi,
            'total_jadwal' => $jadwalPegawai->count(),
            'total_hari_kerja' => $totalHariKerja,
            'libur' => $jumlahLibur,
            'hadir' => $presensiPegawai->where('status_kehadiran', 'hadir')->count(),
            'terlambat' => $presensiPegawai->where('status_kehadiran', 'terlambat')->count(),
            'izin' => $presensiPegawai->where('status_kehadiran', 'izin')->count(),
            'sakit' => $presensiPegawai->where('status_kehadiran', 'sakit')->count(),
            'cuti' => $presensiPegawai->where('status_kehadiran', 'cuti')->count(),
            'dinas' => $presensiPegawai->where('status_kehadiran', 'dinas')->count(),
            'tanpa_keterangan' => $tanpaKeterangan, // Sudah termasuk belum presensi
        ];
    })->sortBy(function($item) {
        return [
            $item['pegawai']->jabatan_id ?? 999,
            $item['pegawai']->nama_pegawai
        ];
    });
    
    $jabatan = $jabatanId ? Jabatan::find($jabatanId) : null;
    
    // Nama bulan dalam bahasa Indonesia
    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    
    $periodeBulan = $namaBulan[$bulan] . ' ' . $tahun;
    
    // Generate PDF
    $pdf = Pdf::loadView('admin.presensi.pdf.bulanan', compact(
        'rekapPerPegawai',
        'stats', 
        'periodeBulan',
        'bulan',
        'tahun',
        'jabatan'
    ))->setPaper('a4', 'landscape');
    
    $filename = 'Presensi_Bulanan_' . $namaBulan[$bulan] . '_' . $tahun . '.pdf';
    
    return $pdf->stream($filename);
}

public function exportExcelBulanan(Request $request)
{
    $bulan = (int) $request->input('bulan', now()->month);
    $tahun = (int) $request->input('tahun', now()->year);
    $jabatanId = $request->input('jabatan_id');
    
    // Hitung tanggal awal dan akhir bulan
    $tanggalAwal = Carbon::create($tahun, $bulan, 1)->startOfMonth();
    $tanggalAkhir = Carbon::create($tahun, $bulan, 1)->endOfMonth();
    
    // Ambil SEMUA jadwal di bulan tersebut
    $jadwalBulanIni = Jadwal::with(['pegawai.jabatan', 'jenisShift'])
        ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
        ->when($jabatanId, function ($query) use ($jabatanId) {
            $query->whereHas('pegawai', function ($q) use ($jabatanId) {
                $q->where('jabatan_id', $jabatanId);
            });
        })
        ->get()
        ->groupBy('pegawai_no_id_card');
    
    // Ambil data presensi
    $presensiData = Presensi::whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
        ->get()
        ->groupBy('pegawai_no_id_card');
    
    // Hitung statistik global
    $allPresensi = $presensiData->flatten();
    $stats = [
        'total_presensi' => $allPresensi->count(),
        'hadir' => $allPresensi->where('status_kehadiran', 'hadir')->count(),
        'terlambat' => $allPresensi->where('status_kehadiran', 'terlambat')->count(),
        'izin' => $allPresensi->where('status_kehadiran', 'izin')->count(),
        'sakit' => $allPresensi->where('status_kehadiran', 'sakit')->count(),
        'cuti' => $allPresensi->where('status_kehadiran', 'cuti')->count(),
        'dinas' => $allPresensi->where('status_kehadiran', 'dinas')->count(),
        'tanpa_keterangan' => $allPresensi->where('status_kehadiran', 'tanpa_keterangan')->count(),
    ];
    
    // Rekap per pegawai
    $rekapPerPegawai = $jadwalBulanIni->map(function ($jadwalPegawai, $noIdCard) use ($presensiData) {
        $pegawai = $jadwalPegawai->first()->pegawai;
        $presensiPegawai = $presensiData->get($noIdCard, collect());
        
        $jumlahLibur = $jadwalPegawai->filter(function($jadwal) {
            return in_array($jadwal->jenisShift->kode_shift, ['L']);
        })->count();
        
        $totalHariKerja = $jadwalPegawai->count() - $jumlahLibur;
        $totalPresensi = $presensiPegawai->count();
        $belumPresensi = $totalHariKerja - $totalPresensi;
        $tanpaKeterangan = $presensiPegawai->where('status_kehadiran', 'tanpa_keterangan')->count() + $belumPresensi;
        
        return [
            'pegawai' => $pegawai,
            'total' => $totalPresensi,
            'total_jadwal' => $jadwalPegawai->count(),
            'total_hari_kerja' => $totalHariKerja,
            'libur' => $jumlahLibur,
            'hadir' => $presensiPegawai->where('status_kehadiran', 'hadir')->count(),
            'terlambat' => $presensiPegawai->where('status_kehadiran', 'terlambat')->count(),
            'izin' => $presensiPegawai->where('status_kehadiran', 'izin')->count(),
            'sakit' => $presensiPegawai->where('status_kehadiran', 'sakit')->count(),
            'cuti' => $presensiPegawai->where('status_kehadiran', 'cuti')->count(),
            'dinas' => $presensiPegawai->where('status_kehadiran', 'dinas')->count(),
            'tanpa_keterangan' => $tanpaKeterangan,
        ];
    })->sortBy(function($item) {
        return [
            $item['pegawai']->jabatan_id ?? 999,
            $item['pegawai']->nama_pegawai
        ];
    });
    
    $jabatan = $jabatanId ? Jabatan::find($jabatanId) : null;
    
    // Nama bulan dalam bahasa Indonesia
    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    
    $periodeBulan = $namaBulan[$bulan] . ' ' . $tahun;
    
    return Excel::download(
        new class($rekapPerPegawai, $stats, $periodeBulan, $bulan, $tahun, $jabatan) implements FromView {
            protected $rekapPerPegawai, $stats, $periodeBulan, $bulan, $tahun, $jabatan;
            
            public function __construct($rekapPerPegawai, $stats, $periodeBulan, $bulan, $tahun, $jabatan)
            {
                $this->rekapPerPegawai = $rekapPerPegawai;
                $this->stats = $stats;
                $this->periodeBulan = $periodeBulan;
                $this->bulan = $bulan;
                $this->tahun = $tahun;
                $this->jabatan = $jabatan;
            }

            public function view(): View
            {
                return view('admin.presensi.excel.bulanan', [
                    'rekapPerPegawai' => $this->rekapPerPegawai,
                    'stats' => $this->stats,
                    'periodeBulan' => $this->periodeBulan,
                    'bulan' => $this->bulan,
                    'tahun' => $this->tahun,
                    'jabatan' => $this->jabatan,
                ]);
            }
        }, 
        'Presensi_Bulanan_' . $namaBulan[$bulan] . '_' . $tahun . '.xlsx'
    );
}

public function cetakPDFPerPegawai(Request $request)
{
    $pegawaiId = $request->input('pegawai_id');
    $bulan = (int) $request->input('bulan', now()->month);
    $tahun = (int) $request->input('tahun', now()->year);
    
    if (!$pegawaiId) {
        return back()->with('error', 'Silakan pilih pegawai terlebih dahulu');
    }
    
    $pegawai = Pegawai::with('jabatan')->where('no_id_card', $pegawaiId)->firstOrFail();
    
    // Hitung tanggal awal dan akhir bulan
    $tanggalAwal = Carbon::create($tahun, $bulan, 1)->startOfMonth();
    $tanggalAkhir = Carbon::create($tahun, $bulan, 1)->endOfMonth();
    
    // Ambil SEMUA jadwal pegawai di bulan tersebut (termasuk yang belum presensi)
    $jadwalBulanIni = Jadwal::with(['jenisShift'])
        ->where('pegawai_no_id_card', $pegawaiId)
        ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
        ->orderBy('tanggal', 'asc')
        ->get();
    
    // Ambil data presensi yang sudah ada
    $presensiData = Presensi::where('pegawai_no_id_card', $pegawaiId)
        ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
        ->get()
        ->keyBy('jadwal_id');
    
    // Gabungkan jadwal dengan presensi (mirip dengan laporan harian)
    $dataLengkap = $jadwalBulanIni->map(function ($jadwal) use ($presensiData) {
        $presensi = $presensiData->get($jadwal->id);
        
        return (object) [
            'jadwal' => $jadwal,
            'presensi' => $presensi,
            'tanggal' => $jadwal->tanggal,
            'is_libur' => in_array($jadwal->jenisShift->kode_shift, ['L']),
            'shift_nama' => $jadwal->jenisShift->nama_shift ?? '-',
            'jam_masuk' => $presensi ? $presensi->jam_masuk : null,
            'jam_pulang' => $presensi ? $presensi->jam_pulang : null,
            'status_kehadiran' => $presensi ? $presensi->status_kehadiran : null,
            'keterangan' => $presensi ? $presensi->keterangan : null,
        ];
    });
    
    // Hitung statistik HANYA dari yang sudah presensi
    $presensiSaja = $dataLengkap->filter(fn($d) => $d->presensi !== null);
    
    $stats = [
        'total_jadwal' => $dataLengkap->count(),
        'total_presensi' => $presensiSaja->count(),
        'belum_presensi' => $dataLengkap->count() - $presensiSaja->count(),
        'libur' => $dataLengkap->where('is_libur', true)->count(),
        'hadir' => $presensiSaja->where('status_kehadiran', 'hadir')->count(),
        'terlambat' => $presensiSaja->where('status_kehadiran', 'terlambat')->count(),
        'izin' => $presensiSaja->where('status_kehadiran', 'izin')->count(),
        'sakit' => $presensiSaja->where('status_kehadiran', 'sakit')->count(),
        'cuti' => $presensiSaja->where('status_kehadiran', 'cuti')->count(),
        'dinas' => $presensiSaja->where('status_kehadiran', 'dinas')->count(),
        'tanpa_keterangan' => $presensiSaja->where('status_kehadiran', 'tanpa_keterangan')->count(),
    ];
    
    // Nama bulan dalam bahasa Indonesia
    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    
    $periodeBulan = $namaBulan[$bulan] . ' ' . $tahun;
    
    // Generate PDF dengan data lengkap
    $pdf = Pdf::loadView('admin.presensi.pdf.per-pegawai', compact(
        'pegawai',
        'dataLengkap',  // Ganti 'presensi' dengan 'dataLengkap'
        'stats',
        'periodeBulan',
        'bulan',
        'tahun'
    ))->setPaper('a4', 'portrait');
    
    $filename = 'Presensi_' . str_replace(' ', '_', $pegawai->nama_pegawai) . '_' . $namaBulan[$bulan] . '_' . $tahun . '.pdf';
    
    return $pdf->stream($filename);
}

public function exportExcelPerPegawai(Request $request)
{
    $pegawaiId = $request->input('pegawai_id');
    $bulan = (int) $request->input('bulan', now()->month);
    $tahun = (int) $request->input('tahun', now()->year);
    
    if (!$pegawaiId) {
        return back()->with('error', 'Silakan pilih pegawai terlebih dahulu');
    }
    
    $pegawai = Pegawai::with('jabatan')->where('no_id_card', $pegawaiId)->firstOrFail();
    
    // Hitung tanggal awal dan akhir bulan
    $tanggalAwal = Carbon::create($tahun, $bulan, 1)->startOfMonth();
    $tanggalAkhir = Carbon::create($tahun, $bulan, 1)->endOfMonth();
    
    // Ambil SEMUA jadwal pegawai di bulan tersebut
    $jadwalBulanIni = Jadwal::with(['jenisShift'])
        ->where('pegawai_no_id_card', $pegawaiId)
        ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
        ->orderBy('tanggal', 'asc')
        ->get();
    
    // Ambil data presensi yang sudah ada
    $presensiData = Presensi::where('pegawai_no_id_card', $pegawaiId)
        ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
        ->get()
        ->keyBy('jadwal_id');
    
    // Gabungkan jadwal dengan presensi
    $dataLengkap = $jadwalBulanIni->map(function ($jadwal) use ($presensiData) {
        $presensi = $presensiData->get($jadwal->id);
        
        return (object) [
            'jadwal' => $jadwal,
            'presensi' => $presensi,
            'tanggal' => $jadwal->tanggal,
            'is_libur' => in_array($jadwal->jenisShift->kode_shift, ['L']),
            'shift_nama' => $jadwal->jenisShift->nama_shift ?? '-',
            'jam_masuk' => $presensi ? $presensi->jam_masuk : null,
            'jam_pulang' => $presensi ? $presensi->jam_pulang : null,
            'status_kehadiran' => $presensi ? $presensi->status_kehadiran : null,
            'keterangan' => $presensi ? $presensi->keterangan : null,
        ];
    });
    
    // Hitung statistik
    $presensiSaja = $dataLengkap->filter(fn($d) => $d->presensi !== null);
    
    $stats = [
        'total_jadwal' => $dataLengkap->count(),
        'total_presensi' => $presensiSaja->count(),
        'belum_presensi' => $dataLengkap->count() - $presensiSaja->count(),
        'libur' => $dataLengkap->where('is_libur', true)->count(),
        'hadir' => $presensiSaja->where('status_kehadiran', 'hadir')->count(),
        'terlambat' => $presensiSaja->where('status_kehadiran', 'terlambat')->count(),
        'izin' => $presensiSaja->where('status_kehadiran', 'izin')->count(),
        'sakit' => $presensiSaja->where('status_kehadiran', 'sakit')->count(),
        'cuti' => $presensiSaja->where('status_kehadiran', 'cuti')->count(),
        'dinas' => $presensiSaja->where('status_kehadiran', 'dinas')->count(),
        'tanpa_keterangan' => $presensiSaja->where('status_kehadiran', 'tanpa_keterangan')->count(),
    ];
    
    // Nama bulan dalam bahasa Indonesia
    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    
    $periodeBulan = $namaBulan[$bulan] . ' ' . $tahun;
    
    return Excel::download(
        new class($pegawai, $dataLengkap, $stats, $periodeBulan, $bulan, $tahun) implements FromView {
            protected $pegawai, $dataLengkap, $stats, $periodeBulan, $bulan, $tahun;
            
            public function __construct($pegawai, $dataLengkap, $stats, $periodeBulan, $bulan, $tahun)
            {
                $this->pegawai = $pegawai;
                $this->dataLengkap = $dataLengkap;
                $this->stats = $stats;
                $this->periodeBulan = $periodeBulan;
                $this->bulan = $bulan;
                $this->tahun = $tahun;
            }

            public function view(): View
            {
                return view('admin.presensi.excel.per-pegawai', [
                    'pegawai' => $this->pegawai,
                    'dataLengkap' => $this->dataLengkap,
                    'stats' => $this->stats,
                    'periodeBulan' => $this->periodeBulan,
                    'bulan' => $this->bulan,
                    'tahun' => $this->tahun,
                ]);
            }
        }, 
        'Presensi_' . str_replace(' ', '_', $pegawai->nama_pegawai) . '_' . $namaBulan[$bulan] . '_' . $tahun . '.xlsx'
    );
}

    public function exportHarian(Request $request)
{
    try {
        $tanggal = $request->tanggal ?? Carbon::today()->toDateString();
        $tanggalCarbon = Carbon::parse($tanggal);
        
        // Ambil semua jadwal untuk tanggal tersebut
        $jadwalQuery = Jadwal::with(['pegawai.jabatan', 'jenisShift'])
            ->whereDate('tanggal', $tanggalCarbon)
            ->orderByRaw('(SELECT jabatan_id FROM pegawais WHERE no_id_card = jadwal.pegawai_no_id_card)')
            ->orderByRaw('(SELECT nama_pegawai FROM pegawais WHERE no_id_card = jadwal.pegawai_no_id_card)')
            ->get();
        
        // Ambil data presensi untuk tanggal tersebut
        $presensiData = Presensi::whereDate('tanggal', $tanggalCarbon)
            ->get()
            ->keyBy('jadwal_id');
        
        // Gabungkan jadwal dengan presensi
        $dataPresensi = $jadwalQuery->map(function ($jadwal) use ($presensiData) {
            $presensi = $presensiData->get($jadwal->id);
            
            return (object) [
                'jadwal' => $jadwal,
                'pegawai' => $jadwal->pegawai,
                'presensi' => $presensi,
                'status_pekerja' => $jadwal->pegawai->status_pekerja,
                'is_libur' => in_array($jadwal->jenisShift->kode_shift, ['L']),
            ];
        });
        
        // Hitung statistik kehadiran
        $presensiHariIni = $presensiData->values();
        $stats = [
            'total_pegawai' => $dataPresensi->count(),
            'sudah_presensi' => $presensiHariIni->count(),
            'belum_presensi' => $dataPresensi->count() - $presensiHariIni->count(),
            'hadir' => $presensiHariIni->where('status_kehadiran', 'hadir')->count(),
            'terlambat' => $presensiHariIni->where('status_kehadiran', 'terlambat')->count(),
            'izin' => $presensiHariIni->where('status_kehadiran', 'izin')->count(),
            'sakit' => $presensiHariIni->where('status_kehadiran', 'sakit')->count(),
            'cuti' => $presensiHariIni->where('status_kehadiran', 'cuti')->count(),
            'dinas' => $presensiHariIni->where('status_kehadiran', 'dinas')->count(),
            'tanpa_keterangan' => $presensiHariIni->where('status_kehadiran', 'tanpa_keterangan')->count(),
            'libur' => $dataPresensi->where('is_libur', true)->count(),
        ];

        // Data untuk PDF
        $data = [
            'dataPresensi' => $dataPresensi,
            'stats' => $stats,
            'tanggal' => $tanggalCarbon,
            'company' => 'PT. PPL Port Tanjung Wangi',
            'generated_at' => Carbon::now()
        ];

        // Generate PDF
        $pdf = Pdf::loadView('admin.presensi.pdf.laporan_harian', $data);
        $pdf->setPaper('A4', 'landscape');

        $filename = 'formulir-presensi-harian-' . $tanggalCarbon->format('Y-m-d') . '.pdf';
        return $pdf->stream($filename);

    } catch (\Exception $e) {
        return redirect()->back()
            ->with('error', 'Terjadi kesalahan saat export laporan harian: ' . $e->getMessage());
    }
} 

public function exportExcelHarian(Request $request)
{
    try {
        // Set locale Carbon ke Indonesia
        Carbon::setLocale('id');
        
        $tanggal = $request->tanggal ?? Carbon::today()->toDateString();
        $jabatanId = $request->jabatan_id;
        $tanggalCarbon = Carbon::parse($tanggal);
        
        // Ambil semua jadwal untuk tanggal tersebut
        $jadwalQuery = Jadwal::with(['pegawai.jabatan', 'jenisShift'])
            ->whereDate('tanggal', $tanggalCarbon)
            ->when($jabatanId, function ($query) use ($jabatanId) {
                $query->whereHas('pegawai', function ($q) use ($jabatanId) {
                    $q->where('jabatan_id', $jabatanId);
                });
            })
            ->orderByRaw('(SELECT jabatan_id FROM pegawais WHERE no_id_card = jadwal.pegawai_no_id_card)')
            ->orderByRaw('(SELECT nama_pegawai FROM pegawais WHERE no_id_card = jadwal.pegawai_no_id_card)')
            ->get();
        
        // Ambil data presensi untuk tanggal tersebut
        $presensiData = Presensi::whereDate('tanggal', $tanggalCarbon)
            ->get()
            ->keyBy('jadwal_id');
        
        // Gabungkan jadwal dengan presensi
        $dataPresensi = $jadwalQuery->map(function ($jadwal) use ($presensiData) {
            $presensi = $presensiData->get($jadwal->id);
            
            return (object) [
                'jadwal' => $jadwal,
                'pegawai' => $jadwal->pegawai,
                'presensi' => $presensi,
                'status_pekerja' => $jadwal->pegawai->status_pekerja,
                'is_libur' => in_array($jadwal->jenisShift->kode_shift, ['L']),
            ];
        });
        
        // Hitung statistik kehadiran
        $presensiHariIni = $presensiData->values();
        $stats = [
            'total_pegawai' => $dataPresensi->count(),
            'sudah_presensi' => $presensiHariIni->count(),
            'belum_presensi' => $dataPresensi->count() - $presensiHariIni->count(),
            'hadir' => $presensiHariIni->where('status_kehadiran', 'hadir')->count(),
            'terlambat' => $presensiHariIni->where('status_kehadiran', 'terlambat')->count(),
            'izin' => $presensiHariIni->where('status_kehadiran', 'izin')->count(),
            'sakit' => $presensiHariIni->where('status_kehadiran', 'sakit')->count(),
            'cuti' => $presensiHariIni->where('status_kehadiran', 'cuti')->count(),
            'dinas' => $presensiHariIni->where('status_kehadiran', 'dinas')->count(),
            'tanpa_keterangan' => $presensiHariIni->where('status_kehadiran', 'tanpa_keterangan')->count(),
            'libur' => $dataPresensi->where('is_libur', true)->count(),
        ];

        $company = 'PT. PPL Port Tanjung Wangi';

        // Generate Excel menggunakan anonymous class
        return Excel::download(
            new class($dataPresensi, $stats, $tanggalCarbon, $company) implements FromView {
                protected $dataPresensi;
                protected $stats;
                protected $tanggal;
                protected $company;
                
                public function __construct($dataPresensi, $stats, $tanggal, $company)
                {
                    $this->dataPresensi = $dataPresensi;
                    $this->stats = $stats;
                    $this->tanggal = $tanggal;
                    $this->company = $company;
                }

                public function view(): View
                {
                    return view('admin.presensi.excel.laporan_harian', [
                        'dataPresensi' => $this->dataPresensi,
                        'stats' => $this->stats,
                        'tanggal' => $this->tanggal,
                        'company' => $this->company,
                    ]);
                }
            }, 
            'Presensi_Harian_' . $tanggalCarbon->format('d-m-Y') . '.xlsx'
        );

    } catch (\Exception $e) {
        Log::error('Error export Excel harian: ' . $e->getMessage());
        return redirect()->back()
            ->with('error', 'Terjadi kesalahan saat export Excel: ' . $e->getMessage());
    }
}

    // ==========================================
    // HELPER FUNCTIONS (Fungsi Pembantu)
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

        private function formatSelisihWaktu($menit)
    {
        if ($menit < 60) {
            return "{$menit} menit";
        }
        
        $jam = floor($menit / 60);
        $sisaMenit = $menit % 60;
        
        if ($sisaMenit > 0) {
            return "{$jam} jam {$sisaMenit} menit";
        }
        
        return "{$jam} jam";
    }

    /**
     * Hitung durasi kerja
     */
    private function hitungDurasiKerja($jamMasuk, $jamPulang)
    {
        $masuk = Carbon::parse($jamMasuk);
        $pulang = Carbon::parse($jamPulang);
        
        // Jika jam pulang lebih kecil dari jam masuk, berarti melewati tengah malam
        if ($pulang->lessThan($masuk)) {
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
        return redirect()->route('admin.presensi.formPresensi')
            ->withInput()
            ->with($tipe, '❌ ' . $pesan);
    }

    /**
     * Redirect gagal input manual
     */
    private function gagalInputManual($pesan)
    {
        DB::rollback();
        return back()
            ->withInput()
            ->with('error', '❌ ' . $pesan);
    }
}