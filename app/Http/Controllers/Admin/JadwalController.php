<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Pegawai;
use App\Models\JenisShift;
use App\Models\KelompokShift;
use App\Models\Jabatan;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $jabatans = Jabatan::all();
        
        $bulan = (int) $request->input('bulan', now()->month);
        $tahun = (int) $request->input('tahun', now()->year);
        
        $tanggalAwal = Carbon::create($tahun, $bulan, 1)->startOfMonth();
        $tanggalAkhir = Carbon::create($tahun, $bulan, 1)->endOfMonth();
        
        $jadwal = Jadwal::with(['pegawai.jabatan', 'jenisShift', 'kelompokShift'])
            // Filter berdasarkan bulan dan tahun
            ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
            // Filter jabatan (jika ada)
            ->when($request->jabatan_id, function ($query) use ($request) {
                $query->whereHas('pegawai', function ($q) use ($request) {
                    $q->where('jabatan_id', $request->jabatan_id);
                });
            })
            ->orderBy('tanggal', 'asc')
            ->orderBy('pegawai_no_id_card', 'asc')
            ->get();
        
        return view('admin.jadwal-pegawai.jadwal.index', compact('jadwal', 'jabatans'));
    }

    /**
     * Form generate jadwal (1 file, 2 tab: Shift & Non-Shift)
     */
    public function formGenerate()
    {
        $jabatans = Jabatan::orderBy('nama_jabatan')->get();
        
        // Ambil pegawai non-shift untuk dropdown
        $pegawaiNonShift = Pegawai::with('jabatan')
            ->where('status_pekerja', 'non_shift')
            ->orderBy('jabatan_id')
            ->orderBy('nama_pegawai')
            ->get();

        return view('admin.jadwal-pegawai.jadwal.generate', compact('jabatans', 'pegawaiNonShift'));
    }

    /**
     * Generate jadwal (handle Shift & Non-Shift berdasarkan tombol yang diklik)
     */
    public function generate(Request $request)
    {
        $tipeGenerate = $request->tipe_generate;

        if ($tipeGenerate === 'shift') {
            // Validasi untuk SHIFT
            $request->validate([
                'jabatan_id' => 'required|exists:jabatans,id',
                'tanggal_mulai' => 'required|date',
                'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            ]);

            $jabatan = Jabatan::findOrFail($request->jabatan_id);
            $tanggalMulai = Carbon::parse($request->tanggal_mulai);
            $tanggalSelesai = Carbon::parse($request->tanggal_selesai);

            return $this->generateShift($jabatan, $tanggalMulai, $tanggalSelesai);

        } else {
            // Validasi untuk NON-SHIFT
            $request->validate([
                'pegawai_ids' => 'required|array|min:1',
                'pegawai_ids.*' => 'exists:pegawais,no_id_card',
                'tanggal_mulai_nonshift' => 'required|date',
                'tanggal_selesai_nonshift' => 'required|date|after_or_equal:tanggal_mulai_nonshift',
            ]);

            $pegawaiIds = $request->pegawai_ids;
            $tanggalMulai = Carbon::parse($request->tanggal_mulai_nonshift);
            $tanggalSelesai = Carbon::parse($request->tanggal_selesai_nonshift);

            return $this->generateNonShift($pegawaiIds, $tanggalMulai, $tanggalSelesai);
        }
    }

    private function generateShift($jabatan, $tanggalMulai, $tanggalSelesai)
    {
        // VALIDASI 1: Cek kelompok shift
        $kelompokShift = KelompokShift::where('jabatan_id', $jabatan->id)
            ->with(['pegawai' => function($q) {
                $q->where('status_pekerja', 'shift');
            }])
            ->get();
        
        if ($kelompokShift->isEmpty()) {
            return back()->with('error', 'Tidak ada kelompok shift untuk jabatan ini. Silakan buat kelompok shift terlebih dahulu.');
        }

        // VALIDASI 2: Cek kelompok yang anggotanya kurang dari 2 orang
        $kelompokTidakLengkap = $kelompokShift->filter(function($kelompok) {
            return $kelompok->pegawai->count() < 2;
        });

        if ($kelompokTidakLengkap->count() > 0) {
            $detailKelompok = $kelompokTidakLengkap->map(function($k) {
                return $k->nama_kelompok . ' (' . $k->pegawai->count() . ' pegawai)';
            })->implode(', ');
            
            return back()->with('error', "Kelompok shift berikut belum memiliki minimal 2 anggota: {$detailKelompok}. Setiap kelompok harus memiliki minimal 2 pegawai untuk dapat generate jadwal.");
        }

        // INFO: Cek pegawai shift yang belum dikelompokkan (hanya warning, bukan blocking)
        $pegawaiShiftBelumDikelompokkan = Pegawai::where('jabatan_id', $jabatan->id)
            ->where('status_pekerja', 'shift')
            ->whereNull('kelompok_shift_id')
            ->count();
        
        if ($pegawaiShiftBelumDikelompokkan > 0) {
            Log::info("Info: Ada {$pegawaiShiftBelumDikelompokkan} pegawai shift di jabatan {$jabatan->nama_jabatan} yang belum dikelompokkan, tapi tidak menghalangi generate karena semua kelompok sudah lengkap.");
        }

        // VALIDASI 3: Cek kelompok kosong
        $kelompokKosong = $kelompokShift->filter(function($kelompok) {
            return $kelompok->pegawai->count() === 0;
        });

        if ($kelompokKosong->count() > 0) {
            $namaKelompokKosong = $kelompokKosong->pluck('nama_kelompok')->implode(', ');
            return back()->with('warning', "Kelompok shift berikut tidak memiliki anggota: {$namaKelompokKosong}.");
        }

        // VALIDASI 4: Cek jenis shift yang diperlukan
        $pola = $this->getPolaShift($jabatan);
        $kodeShiftDiperlukan = array_unique($pola);
        
        $jenisShiftTersedia = JenisShift::where('jabatan_id', $jabatan->id)
            ->whereIn('kode_shift', $kodeShiftDiperlukan)
            ->pluck('kode_shift')
            ->toArray();

        $jenisShiftKurang = array_diff($kodeShiftDiperlukan, $jenisShiftTersedia);
        
        if (!empty($jenisShiftKurang)) {
            $kodeKurang = implode(', ', $jenisShiftKurang);
            return back()->with('error', "Jenis shift berikut belum tersedia: {$kodeKurang}. Silakan tambahkan di menu Jenis Shift.");
        }

        DB::beginTransaction();
        try {
            // CEK JADWAL TERAKHIR SEBELUM TANGGAL MULAI
            $jadwalTerakhir = Jadwal::whereHas('pegawai', function($q) use ($jabatan) {
                    $q->where('jabatan_id', $jabatan->id)
                      ->where('status_pekerja', 'shift');
                })
                ->where('tanggal', '<', $tanggalMulai)
                ->orderBy('tanggal', 'desc')
                ->first();

            // Hitung offset awal berdasarkan jadwal terakhir
            $offsetAwal = 0;
            $keteranganRotasi = "Memulai rotasi dari awal";
            
            if ($jadwalTerakhir) {
                $pola = $this->getPolaShift($jabatan);
                $jumlahHari = count($pola);

                // Ambil tanggal pertama jadwal shift yang ada
                $jadwalPertama = Jadwal::whereHas('pegawai', function($q) use ($jabatan) {
                        $q->where('jabatan_id', $jabatan->id)
                        ->where('status_pekerja', 'shift');
                    })
                    ->orderBy('tanggal', 'asc')
                    ->first();

                if ($jadwalPertama) {
                    $tanggalPertama = Carbon::parse($jadwalPertama->tanggal);
                    $tanggalTerakhirCarbon = Carbon::parse($jadwalTerakhir->tanggal);

                    // Hitung total hari berlalu sampai sehari sebelum tanggal generate baru
                    $totalHari = $tanggalPertama->diffInDays($tanggalMulai->copy()->subDay()) + 1;

                    // Offset = totalHari % panjang pola
                    $offsetAwal = $totalHari % $jumlahHari;

                    $keteranganRotasi = "Melanjutkan rotasi dari hari ke-{$totalHari} (offset: {$offsetAwal})";
                } else {
                    $offsetAwal = 0;
                    $keteranganRotasi = "Tidak ada jadwal sebelumnya, mulai dari awal";
                }

                Log::info($keteranganRotasi);
            } else {
                Log::info("Tidak ada jadwal sebelumnya, mulai dari awal");
            }

            // Hapus jadwal lama di range yang akan di-generate
            $deleted = Jadwal::whereHas('pegawai', function($q) use ($jabatan) {
                    $q->where('jabatan_id', $jabatan->id)
                      ->where('status_pekerja', 'shift');
                })
                ->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai])
                ->delete();

            Log::info("Deleted {$deleted} existing jadwal shift for jabatan {$jabatan->nama_jabatan}");

            // Generate jadwal shift dengan offset awal
            $jenisShiftMap = JenisShift::where('jabatan_id', $jabatan->id)
                ->pluck('id', 'kode_shift')
                ->toArray();

            $totalGenerated = $this->processGenerateShift(
                $jabatan, 
                $kelompokShift, 
                $jenisShiftMap, 
                $tanggalMulai, 
                $tanggalSelesai,
                $offsetAwal  // PARAMETER BARU untuk melanjutkan rotasi
            );

            DB::commit();

            Log::info("Successfully generated {$totalGenerated} jadwal shift for {$jabatan->nama_jabatan}");

            return redirect()->route('admin.jadwal.index')
                ->with('success', "✅ Berhasil generate {$totalGenerated} jadwal SHIFT untuk {$jabatan->nama_jabatan} periode {$tanggalMulai->format('d/m/Y')} - {$tanggalSelesai->format('d/m/Y')}! {$keteranganRotasi}.");
                
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error generating jadwal shift: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat generate jadwal shift: ' . $e->getMessage());
        }
    }

    /**
     * Proses generate jadwal untuk pegawai shift (dengan rotasi kelompok dan offset awal)
     */
    private function processGenerateShift($jabatan, $kelompokShift, $jenisShiftMap, $tanggalMulai, $tanggalSelesai, $offsetAwal = 0)
    {
        $pola = $this->getPolaShift($jabatan);
        $jumlahHari = count($pola);
        $jumlahKelompok = $kelompokShift->count();
        
        $offsetPerKelompok = (int)ceil($jumlahHari / $jumlahKelompok);
        $periode = CarbonPeriod::create($tanggalMulai, $tanggalSelesai);
        $totalGenerated = 0;

        foreach ($kelompokShift as $index => $kelompok) {
            $pegawaiKelompok = Pegawai::where('kelompok_shift_id', $kelompok->id)
                ->where('status_pekerja', 'shift')
                ->get();
            
            if ($pegawaiKelompok->isEmpty()) {
                Log::warning("Kelompok {$kelompok->nama_kelompok} tidak memiliki anggota shift");
                continue;
            }

            // OFFSET GABUNGAN: offset kelompok + offset awal (untuk melanjutkan rotasi)
            $offset = ($index * $offsetPerKelompok) + $offsetAwal;
            $hariKe = 0;

            foreach ($periode as $tanggal) {
                $indexPola = ($hariKe + $offset) % $jumlahHari;
                $kodeShift = $pola[$indexPola];
                $jenisShiftId = $jenisShiftMap[$kodeShift] ?? null;

                if ($jenisShiftId) {
                    foreach ($pegawaiKelompok as $pegawai) {
                        Jadwal::create([
                            'pegawai_no_id_card' => $pegawai->no_id_card,
                            'tanggal' => $tanggal->format('Y-m-d'),
                            'jenis_shift_id' => $jenisShiftId,
                            'kelompok_shift_id' => $kelompok->id,
                        ]);
                        $totalGenerated++;
                    }
                }

                $hariKe++;
            }

            Log::info("Generated jadwal untuk kelompok {$kelompok->nama_kelompok} dengan {$pegawaiKelompok->count()} anggota");
        }

        return $totalGenerated;
    }

    private function generateNonShift($pegawaiIds, $tanggalMulai, $tanggalSelesai)
    {
        // Ambil data pegawai yang dipilih
        $pegawaiList = Pegawai::whereIn('no_id_card', $pegawaiIds)
            ->where('status_pekerja', 'non_shift')
            ->get();
        
        if ($pegawaiList->isEmpty()) {
            return back()->with('error', 'Tidak ada pegawai non-shift yang valid dipilih.');
        }

        DB::beginTransaction();
        try {
            // Auto-create shift "H" dan "L" untuk setiap jabatan yang terlibat
            $jabatanIds = $pegawaiList->pluck('jabatan_id')->unique();
            $shiftHMap = [];
            $shiftLMap = [];
            
            foreach ($jabatanIds as $jabatanId) {
                $jabatan = Jabatan::find($jabatanId);
                $shiftHMap[$jabatanId] = $this->ensureShiftExists($jabatan, 'H');
                $shiftLMap[$jabatanId] = $this->ensureShiftExists($jabatan, 'L');
            }

            // Hapus jadwal lama untuk pegawai yang dipilih saja
            $deleted = Jadwal::whereIn('pegawai_no_id_card', $pegawaiIds)
                ->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai])
                ->delete();

            Log::info("Deleted {$deleted} existing jadwal for " . count($pegawaiIds) . " pegawai non-shift");

            // Generate jadwal non-shift (SEMUA HARI: weekday = H, weekend = L)
            $periode = CarbonPeriod::create($tanggalMulai, $tanggalSelesai);
            $totalGenerated = 0;
            $totalHadir = 0;
            $totalLibur = 0;

            foreach ($periode as $tanggal) {
                // Generate jadwal untuk setiap pegawai yang dipilih
                foreach ($pegawaiList as $pegawai) {
                    // Tentukan shift berdasarkan hari
                    if ($tanggal->isWeekend()) {
                        // Sabtu-Minggu = Shift "L" (Libur)
                        $jenisShiftId = $shiftLMap[$pegawai->jabatan_id]->id;
                        $totalLibur++;
                    } else {
                        // Senin-Jumat = Shift "H" (Hadir)
                        $jenisShiftId = $shiftHMap[$pegawai->jabatan_id]->id;
                        $totalHadir++;
                    }
                    
                    Jadwal::create([
                        'pegawai_no_id_card' => $pegawai->no_id_card,
                        'tanggal' => $tanggal->format('Y-m-d'),
                        'jenis_shift_id' => $jenisShiftId,
                        'kelompok_shift_id' => null,
                    ]);
                    $totalGenerated++;
                }
            }

            DB::commit();

            $namaPegawai = $pegawaiList->pluck('nama_pegawai')->take(3)->implode(', ');
            $sisaPegawai = $pegawaiList->count() - 3;
            $infoNama = $sisaPegawai > 0 ? $namaPegawai . " dan {$sisaPegawai} pegawai lainnya" : $namaPegawai;

            Log::info("Successfully generated {$totalGenerated} jadwal non-shift ({$totalHadir} hadir, {$totalLibur} libur) for {$pegawaiList->count()} pegawai");

            return redirect()->route('admin.jadwal.index')
                ->with('success', "✅ Berhasil generate {$totalGenerated} jadwal NON-SHIFT untuk {$pegawaiList->count()} pegawai ({$infoNama}) periode {$tanggalMulai->format('d/m/Y')} - {$tanggalSelesai->format('d/m/Y')}! ({$totalHadir} hari kerja, {$totalLibur} hari libur)");
            
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error generating jadwal non-shift: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat generate jadwal non-shift: ' . $e->getMessage());
        }
    }

    private function ensureShiftExists($jabatan, $kodeShift = 'H')
    {
        // Konfigurasi HANYA untuk shift Hadir dan Libur (pegawai non-shift)
        $shiftConfig = [
            'H' => [
                'nama_shift' => 'Hadir',
                'jam_mulai' => '08:00',
                'jam_selesai' => '17:00',
            ],
            'L' => [
                'nama_shift' => 'Libur',
                'jam_mulai' => null,
                'jam_selesai' => null,
            ],
        ];

        // Validasi: hanya H dan L yang diperbolehkan
        if (!isset($shiftConfig[$kodeShift])) {
            throw new \InvalidArgumentException("Kode shift '{$kodeShift}' tidak valid untuk non-shift. Hanya 'H' (Hadir) dan 'L' (Libur) yang diperbolehkan.");
        }

        // Create atau get shift yang sudah ada
        $shift = JenisShift::firstOrCreate(
            [
                'jabatan_id' => $jabatan->id,
                'kode_shift' => $kodeShift,
            ],
            $shiftConfig[$kodeShift]
        );

        // Log jika shift baru dibuat
        if ($shift->wasRecentlyCreated) {
            Log::info("Auto-created shift '{$kodeShift}' ({$shiftConfig[$kodeShift]['nama_shift']}) for jabatan {$jabatan->nama_jabatan}");
        }

        return $shift;
    }

    private function getPolaShift($jabatan, $repeatPerShift = 2, $hariLibur = 2)
    {
        $shifts = JenisShift::where('jabatan_id', $jabatan->id)
            ->whereNotIn('kode_shift', ['L', 'H'])
            ->orderBy('id')
            ->pluck('kode_shift')
            ->toArray();

        if (empty($shifts)) {
            return ['H'];
        }

        $pola = [];
        
        foreach ($shifts as $shift) {
            for ($i = 0; $i < $repeatPerShift; $i++) {
                $pola[] = $shift;
            }
        }
        
        for ($i = 0; $i < $hariLibur; $i++) {
            $pola[] = 'L';
        }
 
        return $pola;
    }

        public function cetakPdf(Request $request)
    {
        $request->validate([
            'jabatan_id' => 'required|exists:jabatans,id',
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2020|max:2030',
        ]);

        $jabatan = Jabatan::findOrFail($request->jabatan_id);
        $bulan = (int) $request->bulan;
        $tahun = (int) $request->tahun;
        
        // Hitung range tanggal
        $tanggalAwal = Carbon::create($tahun, $bulan, 1)->startOfMonth();
        $tanggalAkhir = Carbon::create($tahun, $bulan, 1)->endOfMonth();
        $jumlahHari = $tanggalAwal->daysInMonth;
        
        // Ambil data jadwal
        $jadwal = Jadwal::with(['pegawai.jabatan', 'jenisShift', 'kelompokShift'])
            ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
            ->whereHas('pegawai', function($q) use ($jabatan) {
                $q->where('jabatan_id', $jabatan->id);
            })
            ->orderBy('tanggal', 'asc')
            ->orderBy('pegawai_no_id_card', 'asc')
            ->get();
        
        if ($jadwal->isEmpty()) {
            return back()->with('error', 'Tidak ada jadwal untuk dicetak pada periode yang dipilih.');
        }
        
        // Group jadwal by kelompok shift
        $jadwalByKelompok = $jadwal->groupBy('kelompok_shift_id')->sortKeys();
        
        $namaBulan = Carbon::create()->month($bulan)->locale('id')->translatedFormat('F');
        
        $data = [
            'jabatan' => $jabatan,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'namaBulan' => $namaBulan,
            'jumlahHari' => $jumlahHari,
            'jadwalByKelompok' => $jadwalByKelompok,
        ];
        
        // Generate PDF
        $pdf = Pdf::loadView('admin.jadwal-pegawai.jadwal.cetak-pdf', $data);
        $pdf->setPaper('A4', 'landscape');
        
        $filename = 'Jadwal_' . str_replace(' ', '_', $jabatan->nama_jabatan) . '_' . $namaBulan . '_' . $tahun . '.pdf';
        
        return $pdf->stream($filename);
    }



public function cetakExcel(Request $request)
{
    $request->validate([
        'jabatan_id' => 'required|exists:jabatans,id',
        'bulan' => 'required|integer|min:1|max:12',
        'tahun' => 'required|integer|min:2020|max:2030',
    ]);

    $jabatan = Jabatan::findOrFail($request->jabatan_id);
    $bulan = (int) $request->bulan;
    $tahun = (int) $request->tahun;

    $tanggalAwal = Carbon::create($tahun, $bulan, 1)->startOfMonth();
    $tanggalAkhir = Carbon::create($tahun, $bulan, 1)->endOfMonth();
    $jumlahHari = $tanggalAwal->daysInMonth;

    $jadwal = Jadwal::with(['pegawai.jabatan', 'jenisShift', 'kelompokShift'])
        ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
        ->whereHas('pegawai', function ($q) use ($jabatan) {
            $q->where('jabatan_id', $jabatan->id);
        })
        ->orderBy('tanggal', 'asc')
        ->orderBy('pegawai_no_id_card', 'asc')
        ->get();

    if ($jadwal->isEmpty()) {
        return back()->with('error', 'Tidak ada jadwal untuk dicetak pada periode yang dipilih.');
    }

    $jadwalByKelompok = $jadwal->groupBy('kelompok_shift_id')->sortKeys();
    $namaBulan = Carbon::create()->month($bulan)->locale('id')->translatedFormat('F');

    return Excel::download(new class($jabatan, $jadwalByKelompok, $namaBulan, $tahun, $jumlahHari) implements FromView {
        protected $jabatan, $jadwalByKelompok, $namaBulan, $tahun, $jumlahHari;
        public function __construct($jabatan, $jadwalByKelompok, $namaBulan, $tahun, $jumlahHari)
        {
            $this->jabatan = $jabatan;
            $this->jadwalByKelompok = $jadwalByKelompok;
            $this->namaBulan = $namaBulan;
            $this->tahun = $tahun;
            $this->jumlahHari = $jumlahHari;
        }

        public function view(): View
        {
            return view('admin.jadwal-pegawai.jadwal.cetak-excel', [
                'jabatan' => $this->jabatan,
                'jadwalByKelompok' => $this->jadwalByKelompok,
                'namaBulan' => $this->namaBulan,
                'tahun' => $this->tahun,
                'jumlahHari' => $this->jumlahHari,
            ]);
        }
    }, 'Jadwal_' . str_replace(' ', '_', $jabatan->nama_jabatan) . "_{$namaBulan}_{$tahun}.xlsx");
}


}