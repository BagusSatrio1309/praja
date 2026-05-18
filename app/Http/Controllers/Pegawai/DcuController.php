<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\Dcu;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class DcuController extends Controller
{
public function index(Request $request)
{
    try {
        $user = Auth::user();

        $pegawai = Pegawai::where('user_id', $user->id)->first();

        if (!$pegawai) {
            return redirect()->back()->with(
                'error',
                'Data pegawai tidak ditemukan. Silakan hubungi administrator.'
            );
        }

        // Query data DCU
        $query = Dcu::where('pegawai_no_id_card', $pegawai->no_id_card)
            ->with('pegawai.jabatan')
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam', 'desc');

        // Filter tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        // Filter bulan
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', $request->bulan);
        }

        // Filter tahun
        if ($request->filled('tahun')) {
            $query->whereYear('tanggal', $request->tahun);
        }

        // Filter status hasil
        if ($request->filled('status_hasil')) {
            $query->where('status_hasil', $request->status_hasil);
        }

        $dcus = $query->paginate(15)->withQueryString();

        // Cek apakah sudah DCU hari ini
        $todayDcu = Dcu::where('pegawai_no_id_card', $pegawai->no_id_card)
            ->whereDate('tanggal', Carbon::today())
            ->first();

        // Status hari ini
        $today = Carbon::today();
        $statusHariIni = Dcu::getStatusDcuPegawai($pegawai, $today);

        // Statistik personal
        $statistik = [
            'total_dcu' => Dcu::where(
                'pegawai_no_id_card',
                $pegawai->no_id_card
            )->count(),

            'bulan_ini' => Dcu::where(
                'pegawai_no_id_card',
                $pegawai->no_id_card
            )
                ->whereMonth('tanggal', Carbon::now()->month)
                ->whereYear('tanggal', Carbon::now()->year)
                ->count(),

            'fit' => Dcu::where(
                'pegawai_no_id_card',
                $pegawai->no_id_card
            )
                ->where('status_hasil', 'fit')
                ->count(),

            'unfit' => Dcu::where(
                'pegawai_no_id_card',
                $pegawai->no_id_card
            )
                ->where('status_hasil', 'unfit')
                ->count(),
        ];

        return view('pegawai.dcus.index', compact(
            'dcus',
            'pegawai',
            'todayDcu',
            'statistik',
            'statusHariIni'
        ));

    } catch (\Exception $e) {

        return redirect()->back()->with(
            'error',
            'Terjadi kesalahan saat memuat data: ' . $e->getMessage()
        );
    }
}

    public function create()
    {
        try {
            $user = Auth::user();
            $pegawai = Pegawai::where('user_id', $user->id)->with('jabatan')->first();
            
            if (!$pegawai) {
                return redirect()->route('pegawai.dcus.index')
                    ->with('error', 'Data pegawai tidak ditemukan. Silakan hubungi administrator.');
            }

            // KODE ASLI: Cek apakah sudah DCU hari ini
            $today = Carbon::now()->toDateString();
            $existingDcu = Dcu::where('pegawai_no_id_card', $pegawai->no_id_card)
                            ->whereDate('tanggal', $today)
                            ->first();

            if ($existingDcu) {
                return redirect()->route('pegawai.dcus.index')
                    ->with('error', 'Anda sudah melakukan DCU hari ini pada jam ' . 
                        $existingDcu->jam->format('H:i') . ' WIB. Setiap pegawai hanya boleh melakukan DCU sekali per hari.');
            }

            // TAMBAHAN: Cek status pegawai (libur/sakit/izin/dll)
            $statusInfo = Dcu::getStatusDcuPegawai($pegawai, $today);

            // KODE ASLI: Return view + TAMBAHAN statusInfo
            return view('pegawai.dcus.create', compact('pegawai', 'statusInfo'));
            
        } catch (\Exception $e) {
            return redirect()->route('pegawai.dcus.index')
                ->with('error', 'Terjadi kesalahan saat memuat halaman: ' . $e->getMessage());
        }
    }
    public function store(Request $request)
    {
        try {
            $user = Auth::user();
            $pegawai = Pegawai::where('user_id', $user->id)->first();
            
            if (!$pegawai) {
                return back()->with('error', 'Data pegawai tidak ditemukan.');
            }

            // KODE ASLI: Validasi
            $request->validate([
                'tekanan_darah_sistolik' => 'required|integer|min:50|max:300',
                'tekanan_darah_diastolik' => 'required|integer|min:30|max:200',
                'suhu' => 'required|numeric|min:30|max:45',
                'spo2' => 'required|integer|min:50|max:100',
                'tindak_lanjut' => 'nullable|string|max:1000',
                'keterangan' => 'nullable|string|max:1000',
            ], [
                'tekanan_darah_sistolik.required' => 'Tekanan darah sistolik harus diisi',
                'tekanan_darah_sistolik.integer' => 'Tekanan darah sistolik harus berupa angka',
                'tekanan_darah_sistolik.min' => 'Tekanan darah sistolik minimal 50 mmHg',
                'tekanan_darah_sistolik.max' => 'Tekanan darah sistolik maksimal 300 mmHg',
                'tekanan_darah_diastolik.required' => 'Tekanan darah diastolik harus diisi',
                'tekanan_darah_diastolik.integer' => 'Tekanan darah diastolik harus berupa angka',
                'tekanan_darah_diastolik.min' => 'Tekanan darah diastolik minimal 30 mmHg',
                'tekanan_darah_diastolik.max' => 'Tekanan darah diastolik maksimal 200 mmHg',
                'suhu.required' => 'Suhu tubuh harus diisi',
                'suhu.numeric' => 'Suhu tubuh harus berupa angka',
                'suhu.min' => 'Suhu tubuh minimal 30°C',
                'suhu.max' => 'Suhu tubuh maksimal 45°C',
                'spo2.required' => 'SpO2 harus diisi',
                'spo2.integer' => 'SpO2 harus berupa angka',
                'spo2.min' => 'SpO2 minimal 50%',
                'spo2.max' => 'SpO2 maksimal 100%',
                'tindak_lanjut.max' => 'Tindak lanjut maksimal 1000 karakter',
                'keterangan.max' => 'Keterangan maksimal 1000 karakter',
            ]);

            // KODE ASLI: Cek duplikasi lagi untuk memastikan
            $today = Carbon::now()->toDateString();
            $existingDcu = Dcu::where('pegawai_no_id_card', $pegawai->no_id_card)
                            ->whereDate('tanggal', $today)
                            ->first();

            if ($existingDcu) {
                return back()->with('error', 
                    'Anda sudah melakukan DCU hari ini pada ' . 
                    $existingDcu->jam->format('H:i') . ' WIB.'
                )->withInput();
            }

            // TAMBAHAN: Cek status pegawai untuk info tambahan
            $statusInfo = Dcu::getStatusDcuPegawai($pegawai, $today);
            
            $warningMessage = '';
            if ($statusInfo['status'] === 'libur') {
                $warningMessage = ' (Info: Anda sebenarnya sedang LIBUR hari ini, namun DCU tetap dapat dilakukan)';
            } elseif (in_array($statusInfo['status'], ['sakit', 'izin', 'cuti', 'dinas'])) {
                $warningMessage = ' (Info: Status presensi Anda hari ini: ' . $statusInfo['label'] . ')';
            }
            
            // KODE ASLI: Buat instance DCU baru
            $dcu = new Dcu([
                'pegawai_no_id_card' => $pegawai->no_id_card,
                'tanggal' => $today,
                'jam' => Carbon::now()->toTimeString(),
                'tekanan_darah_sistolik' => $request->tekanan_darah_sistolik,
                'tekanan_darah_diastolik' => $request->tekanan_darah_diastolik,
                'suhu' => $request->suhu,
                'spo2' => $request->spo2,
                'tindak_lanjut' => $request->tindak_lanjut,
                'keterangan' => $request->keterangan,
            ]);
            
            // KODE ASLI: Set status berdasarkan hasil pemeriksaan (fit/unfit)
            $dcu->status_hasil = $dcu->determineStatus();
            $dcu->save();

            // KODE ASLI: Pesan success dengan detail status + TAMBAHAN warningMessage
            $statusMessage = $dcu->status_hasil === 'fit' 
                ? 'Status: ✅ FIT TO WORK - Anda layak bekerja'
                : 'Status: ❌ UNFIT TO WORK - Anda tidak layak bekerja, segera hubungi petugas medis';

            return redirect()->route('pegawai.dcus.index')->with('success', 
                'Data DCU Anda berhasil disimpan! ' . $statusMessage . $warningMessage
            );

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Generate surat izin tidak layak kerja untuk status UNFIT
     */
    // public function generateSuratIzin(Dcu $dcu)
    // {
    //     try {
    //         // Pastikan DCU milik pegawai yang login
    //         $user = Auth::user();
    //         $pegawai = Pegawai::where('user_id', $user->id)->first();
            
    //         if (!$pegawai || $dcu->pegawai_no_id_card !== $pegawai->no_id_card) {
    //             return redirect()->route('pegawai.dcus.index')
    //                 ->with('error', 'Anda tidak memiliki akses untuk mencetak surat ini.');
    //         }

    //         // Pastikan status UNFIT (tidak layak kerja)
    //         if ($dcu->status_hasil === 'fit') {
    //             return redirect()->back()->with('error', 
    //                 'Surat izin hanya dapat dicetak untuk status UNFIT TO WORK (tidak layak kerja).');
    //         }

    //         $dcu->load('pegawai.jabatan');

    //         $data = [
    //             'dcu' => $dcu,
    //             'pegawai' => $dcu->pegawai,
    //             'company' => 'PT. PPL Port Tanjung Wangi',
    //             'address' => 'Jl. Pelabuhan Tanjung Wangi, Banyuwangi',
    //             'generated_at' => Carbon::now(),
    //         ];

    //         $pdf = Pdf::loadView('pegawai.dcus.surat_izin_tidak_layak_kerja', $data)
    //                  ->setPaper('A4', 'portrait');
            
    //         $filename = 'Surat_Izin_Tidak_Kerja_' . $dcu->pegawai->nama_pegawai . '_' . $dcu->tanggal->format('Y-m-d') . '.pdf';
    //         return $pdf->stream($filename);
            
    //     } catch (\Exception $e) {
    //         return redirect()->back()->with('error', 'Terjadi kesalahan saat membuat surat izin: ' . $e->getMessage());
    //     }
    // }
}