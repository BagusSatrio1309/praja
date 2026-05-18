<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dcu;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;

class DcuController extends Controller
{
    public function index(Request $request)
    {
        // KODE ASLI: Ambil semua pegawai KECUALI yang non_aktif
        $pegawaiQuery = Pegawai::with(['jabatan', 'dcus' => function($query) use ($request) {
            if ($request->tanggal) {
                $query->whereDate('tanggal', $request->tanggal);
            } else {
                // Default hari ini
                $query->whereDate('tanggal', Carbon::today());
            }
        }])
        ->where('status_pekerja', '!=', 'non_aktif')
        ->orderBy('jabatan_id', 'asc');
        
        // KODE ASLI: Filter berdasarkan nama/no_id_card
        if ($request->search) {
            $pegawaiQuery->where(function($q) use ($request) {
                $q->where('no_id_card', 'like', '%' . $request->search . '%')
                ->orWhere('nama_pegawai', 'like', '%' . $request->search . '%');
            });
        }
        
        // KODE ASLI: Get pegawai
        $pegawais = $pegawaiQuery->get();
        
        // KODE ASLI: Set tanggal filter untuk tampilan
        $tanggalFilter = $request->tanggal ? Carbon::parse($request->tanggal) : Carbon::today();
        
        // TAMBAHAN: Tambahkan informasi status untuk setiap pegawai (TIDAK MENGUBAH KODE ASLI)
        $pegawais->each(function($pegawai) use ($tanggalFilter) {
            $statusInfo = Dcu::getStatusDcuPegawai($pegawai, $tanggalFilter);
            $pegawai->status_dcu_info = $statusInfo;
        });
        
        // KODE ASLI: Return view
        return view('admin.dcus.index', compact('pegawais', 'tanggalFilter'));
    }

    public function create()
    {
        try {
            // KODE ASLI: Filter pegawai yang aktif saja (shift atau non_shift)
            $pegawais = Pegawai::with('jabatan')
                ->whereIn('status_pekerja', ['shift', 'non_shift'])
                ->orderBy('jabatan_id', 'asc')
                ->get();
            
            // TAMBAHAN: Tambahkan informasi status untuk setiap pegawai (TIDAK MENGUBAH KODE ASLI)
            $today = Carbon::now()->toDateString();
            $pegawais->each(function($pegawai) use ($today) {
                $statusInfo = Dcu::getStatusDcuPegawai($pegawai, $today);
                $pegawai->status_dcu_info = $statusInfo;
            });
            
            // KODE ASLI: Return view
            return view('admin.dcus.create', compact('pegawais'));
        } catch (\Exception $e) {
            return redirect()->route('admin.dcus.index')
                ->with('error', 'Terjadi kesalahan saat memuat halaman tambah DCU: ' . $e->getMessage());
        }
    }

    // public function checkToday(Request $request)
    // {
    //     try {
    //         $today = Carbon::now()->toDateString();
    //         $existingDcu = Dcu::where('pegawai_no_id_card', $request->no_id_card)
    //                          ->whereDate('tanggal', $today)
    //                          ->first();

    //         if ($existingDcu) {
    //             return response()->json([
    //                 'exists' => true,
    //                 'dcu' => [
    //                     'jam' => $existingDcu->jam->format('H:i'),
    //                     'status' => $existingDcu->status_label,
    //                     'tanggal' => $existingDcu->tanggal->format('d/m/Y')
    //                 ]
    //             ]);
    //         }

    //         return response()->json(['exists' => false]);
    //     } catch (\Exception $e) {
    //         return response()->json(['exists' => false, 'error' => $e->getMessage()]);
    //     }
    // }

    public function store(Request $request)
    {
        try {
            // KODE ASLI: Validasi input
            $request->validate([
                'no_id_card' => 'required|exists:pegawais,no_id_card',
                'tekanan_darah_sistolik' => 'required|integer|min:50|max:300',
                'tekanan_darah_diastolik' => 'required|integer|min:30|max:200',
                'suhu' => 'required|numeric|min:30|max:45',
                'spo2' => 'required|integer|min:50|max:100',
                'tindak_lanjut' => 'nullable|string|max:1000',
                'keterangan' => 'nullable|string|max:1000',
            ], [
                'no_id_card.required' => 'Pegawai harus dipilih',
                'no_id_card.exists' => 'Pegawai yang dipilih tidak valid',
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

            // KODE ASLI: Cek apakah pegawai sudah melakukan DCU hari ini
            $today = Carbon::now()->toDateString();
            $existingDcu = Dcu::where('pegawai_no_id_card', $request->no_id_card)
                            ->whereDate('tanggal', $today)
                            ->first();

            if ($existingDcu) {
                $pegawai = Pegawai::where('no_id_card', $request->no_id_card)->first();
                return back()->with('error', 
                    'Pegawai ' . $pegawai->nama_pegawai . ' sudah melakukan DCU hari ini pada ' . 
                    $existingDcu->jam->format('H:i') . ' WIB. Setiap pegawai hanya boleh melakukan DCU sekali per hari.'
                )->withInput();
            }

            // KODE ASLI: Ambil data pegawai
            $pegawai = Pegawai::where('no_id_card', $request->no_id_card)->firstOrFail();
            
            // TAMBAHAN: Cek status pegawai untuk info tambahan (TIDAK MENGUBAH KODE ASLI)
            $statusInfo = Dcu::getStatusDcuPegawai($pegawai, $today);
            
            $warningMessage = '';
            if ($statusInfo['status'] === 'libur') {
                $warningMessage = ' (Catatan: Pegawai ini sebenarnya sedang LIBUR hari ini)';
            } elseif (in_array($statusInfo['status'], ['sakit', 'izin', 'cuti', 'dinas'])) {
                $warningMessage = ' (Catatan: Pegawai ini tercatat ' . $statusInfo['label'] . ' pada presensi hari ini)';
            }
            
            // KODE ASLI: Buat instance DCU baru
            $dcu = new Dcu([
                'pegawai_no_id_card' => $request->no_id_card,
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

            // KODE ASLI: Pesan success dengan detail status
            $statusMessage = $dcu->status_hasil === 'fit' 
                ? 'Status: ✅ FIT TO WORK - Pegawai layak bekerja'
                : 'Status: ❌ UNFIT TO WORK - Pegawai tidak layak bekerja';

            // KODE ASLI + TAMBAHAN: Return dengan success message
            return redirect()->route('admin.dcus.index')->with('success', 
                'Data DCU berhasil disimpan untuk pegawai: ' . $pegawai->nama_pegawai . '. ' . $statusMessage . $warningMessage
            );

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Dcu $dcu)
    {
        try {
            $dcu->load('pegawai.jabatan');
            return view('admin.dcus.show', compact('dcu'));
        } catch (\Exception $e) {
            return redirect()->route('admin.dcus.index')
                ->with('error', 'Terjadi kesalahan saat memuat detail DCU: ' . $e->getMessage());
        }
    }

    public function edit(Dcu $dcu)
    {
        try {
            // Cek apakah DCU dilakukan hari ini
            $today = Carbon::now()->toDateString();
            if ($dcu->tanggal->toDateString() !== $today) {
                return redirect()->route('admin.dcus.index')
                    ->with('error', 'DCU hanya dapat diedit pada hari yang sama saat pemeriksaan dilakukan. Data DCU tanggal ' . 
                        $dcu->tanggal->format('d/m/Y') . ' tidak dapat diedit lagi.');
            }

            $dcu->load('pegawai.jabatan');
            
            // Filter pegawai yang aktif saja
            $pegawais = Pegawai::with('jabatan')
                ->whereIn('status_pekerja', ['shift', 'non_shift']) // TAMBAHKAN BARIS INI
                ->orderBy('jabatan_id', 'asc')
                ->get();
                
            return view('admin.dcus.edit', compact('dcu', 'pegawais'));
        } catch (\Exception $e) {
            return redirect()->route('admin.dcus.index')
                ->with('error', 'Terjadi kesalahan saat memuat halaman edit: ' . $e->getMessage());
        }
    }

    public function update(Request $request, Dcu $dcu)
    {
        try {
            // Cek apakah DCU dilakukan hari ini
            $today = Carbon::now()->toDateString();
            if ($dcu->tanggal->toDateString() !== $today) {
                return redirect()->route('admin.dcus.index')
                    ->with('error', 'DCU hanya dapat diedit pada hari yang sama saat pemeriksaan dilakukan.');
            }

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

            $oldStatus = $dcu->status_hasil;

            // Update data
            $dcu->update([
                'tekanan_darah_sistolik' => $request->tekanan_darah_sistolik,
                'tekanan_darah_diastolik' => $request->tekanan_darah_diastolik,
                'suhu' => $request->suhu,
                'spo2' => $request->spo2,
                'tindak_lanjut' => $request->tindak_lanjut,
                'keterangan' => $request->keterangan,
            ]);

            // Recalculate dan update status setelah data diupdate
            $newStatus = $dcu->fresh()->determineStatus();
            $dcu->status_hasil = $newStatus;
            $dcu->save();

            // Informasi perubahan status
            $statusMessage = '';
            if ($oldStatus !== $newStatus) {
                $oldLabel = $oldStatus === 'fit' ? '✅ FIT TO WORK' : '❌ UNFIT TO WORK';
                $newLabel = $newStatus === 'fit' ? '✅ FIT TO WORK' : '❌ UNFIT TO WORK';
                
                $statusMessage = " Status berubah dari {$oldLabel} menjadi {$newLabel}.";
            } else {
                $statusLabel = $newStatus === 'fit' ? '✅ FIT TO WORK' : '❌ UNFIT TO WORK';
                $statusMessage = " Status tetap: {$statusLabel}";
            }

            return redirect()->route('admin.dcus.index')->with('success', 'Data DCU berhasil diperbarui!' . $statusMessage);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat mengupdate data: ' . $e->getMessage())->withInput();
        }
    }
    // Method untuk dashboard atau statistik
    // public function getStatistik()
    // {
    //     try {
    //         $today = Carbon::today();
    //         $thisMonth = Carbon::now()->startOfMonth();
            
    //         return [
    //             'total_today' => Dcu::whereDate('tanggal', $today)->count(),
    //             'fit_today' => Dcu::whereDate('tanggal', $today)->where('status_hasil', 'fit')->count(),
    //             'unfit_today' => Dcu::whereDate('tanggal', $today)->where('status_hasil', 'unfit')->count(),
    //             'total_month' => Dcu::where('tanggal', '>=', $thisMonth)->count(),
    //         ];
    //     } catch (\Exception $e) {
    //         return [
    //             'total_today' => 0,
    //             'fit_today' => 0,
    //             'unfit_today' => 0,
    //             'total_month' => 0,
    //             'error' => $e->getMessage()
    //         ];
    //     }
    // }

    public function Bulanan(Request $request)
    {
        try {
            // Set bulan dan tahun default
            $bulan = $request->bulan ?? Carbon::now()->month;
            $tahun = $request->tahun ?? Carbon::now()->year;
            
            // Query dasar dengan eager loading
            $query = Dcu::with(['pegawai' => function($query) {
                $query->with('jabatan');
            }])
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun);
            
            // Filter berdasarkan nama/no_id_card
            if ($request->search) {
                $query->where(function($q) use ($request) {
                    $q->where('pegawai_no_id_card', 'like', '%' . $request->search . '%')
                      ->orWhereHas('pegawai', function($q2) use ($request) {
                          $q2->where('nama_pegawai', 'like', '%' . $request->search . '%');
                      });
                });
            }
            
            // Filter berdasarkan status (fit/unfit)
            if ($request->status_hasil) {
                $query->where('status_hasil', $request->status_hasil);
            }

            // Tentukan jumlah per halaman
            $perPage = $request->per_page;
            
            // Validasi nilai per_page
            $allowedPerPage = [10, 20, 50, 100];
            if (!in_array($perPage, $allowedPerPage) && $perPage !== 'all') {
                $perPage = 20; // default untuk bulanan
            }
            
            // Ordering (terbaru dulu)
            $query->orderBy('tanggal', 'desc')->orderBy('jam', 'desc');
            
            // Jika pilih "semua", ambil semua data tanpa pagination
            if ($perPage === 'all') {
                $dcus = $query->get();
                // Buat object pagination manual untuk konsistensi dengan view
                $dcus = new \Illuminate\Pagination\LengthAwarePaginator(
                    $dcus,
                    $dcus->count(),
                    $dcus->count(),
                    1,
                    ['path' => request()->url(), 'pageName' => 'page']
                );
                $dcus->appends(request()->query());
            } else {
                $dcus = $query->paginate($perPage);
            }

            // Statistik bulanan berdasarkan filter yang sama
            $filteredQuery = Dcu::whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
            
            // Terapkan filter search yang sama jika ada
            if ($request->search) {
                $filteredQuery->where(function($q) use ($request) {
                    $q->where('pegawai_no_id_card', 'like', '%' . $request->search . '%')
                      ->orWhereHas('pegawai', function($q2) use ($request) {
                          $q2->where('nama_pegawai', 'like', '%' . $request->search . '%');
                      });
                });
            }
            
            // Terapkan filter status yang sama jika ada
            if ($request->status_hasil) {
                $filteredQuery->where('status_hasil', $request->status_hasil);
            }
            
            // Hitung statistik berdasarkan query yang sudah difilter
            $allFilteredData = $filteredQuery->get();
            $statistik = [
                'total_pemeriksaan' => $allFilteredData->count(),
                'total_pegawai' => $allFilteredData->unique('pegawai_no_id_card')->count(),
                'fit' => $allFilteredData->where('status_hasil', 'fit')->count(),
                'unfit' => $allFilteredData->where('status_hasil', 'unfit')->count(),
            ];

            // Array nama bulan
            $namaBulan = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
            ];

            return view('admin.dcus.bulanan', compact('dcus', 'statistik', 'bulan', 'tahun', 'namaBulan'));
            
        } catch (\Exception $e) {
            return redirect()->route('admin.dcus.index')
                ->with('error', 'Terjadi kesalahan saat memuat data bulanan: ' . $e->getMessage());
        }
    }
    // Method untuk export laporan bulanan ke PDF
    public function exportBulanan(Request $request)
    {
        try {
            $bulan = $request->bulan ?? Carbon::now()->month;
            $tahun = $request->tahun ?? Carbon::now()->year;
            
            // Ambil semua data untuk export (tanpa pagination)
            $dcus = Dcu::with('pegawai.jabatan')
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->orderBy('tanggal', 'desc')
                ->orderBy('jam', 'desc')
                ->get();

            // Hitung statistik
            $statistik = [
                'total_pemeriksaan' => $dcus->count(),
                'total_pegawai' => $dcus->unique('pegawai_no_id_card')->count(),
                'fit' => $dcus->where('status_hasil', 'fit')->count(),
                'unfit' => $dcus->where('status_hasil', 'unfit')->count(),
            ];

            $namaBulan = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
            ];

            $data = [
                'dcus' => $dcus,
                'statistik' => $statistik,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'namaBulan' => $namaBulan,
                'company' => config('app.company_name', 'PT. Company Name'),
                'address' => config('app.company_address', 'Alamat Perusahaan'),
                'generated_at' => Carbon::now()
            ];

            $pdf = Pdf::loadView('admin.dcus.laporan_bulanan', $data);
            $pdf->setPaper('A4', 'landscape');
            
            $filename = 'laporan-dcu-bulanan-' . strtolower($namaBulan[$bulan]) . '-' . $tahun . '.pdf';
            return $pdf->stream($filename);
            
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat export laporan: ' . $e->getMessage());
        }
    }

    public function exportExcelBulanan(Request $request)
    {
        try {
            $bulan = $request->bulan ?? Carbon::now()->month;
            $tahun = $request->tahun ?? Carbon::now()->year;
            
            // Ambil semua data untuk export (tanpa pagination)
            $dcus = Dcu::with('pegawai.jabatan')
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->orderBy('tanggal', 'asc')
                ->get();

            // Hitung statistik
            $statistik = [
                'total_pemeriksaan' => $dcus->count(),
                'total_pegawai' => $dcus->unique('pegawai_no_id_card')->count(),
                'fit' => $dcus->where('status_hasil', 'fit')->count(),
                'unfit' => $dcus->where('status_hasil', 'unfit')->count(),
            ];

            $namaBulan = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
            ];

            return Excel::download(
                new class($dcus, $statistik, $bulan, $tahun, $namaBulan) implements FromView {
                    protected $dcus, $statistik, $bulan, $tahun, $namaBulan;
                    
                    public function __construct($dcus, $statistik, $bulan, $tahun, $namaBulan)
                    {
                        $this->dcus = $dcus;
                        $this->statistik = $statistik;
                        $this->bulan = $bulan;
                        $this->tahun = $tahun;
                        $this->namaBulan = $namaBulan;
                    }

                    public function view(): View
                    {
                        return view('admin.dcus.excel.laporan_bulanan', [
                            'dcus' => $this->dcus,
                            'statistik' => $this->statistik,
                            'bulan' => $this->bulan,
                            'tahun' => $this->tahun,
                            'namaBulan' => $this->namaBulan,
                        ]);
                    }
                }, 
                'DCU_Bulanan_' . $namaBulan[$bulan] . '_' . $tahun . '.xlsx'
            );

        } catch (\Exception $e) {
            Log::error('Error export Excel DCU bulanan: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat export Excel: ' . $e->getMessage());
        }
    }

    public function pdfPegawaiBulanan(Request $request)
    {
        try {
            // Ambil dari request query parameter
            $noIdCard = $request->input('pegawai_id'); // Perhatikan: pegawai_id bukan no_id_card
            $bulan = $request->input('bulan');
            $tahun = $request->input('tahun');
            
            // Validasi input
            if (!$noIdCard || !$bulan || !$tahun) {
                return redirect()->back()->with('error', 'Data tidak lengkap. Silakan pilih pegawai, bulan, dan tahun.');
            }

            // KODE ASLI: Ambil data pegawai + jabatan
            $pegawai = Pegawai::with('jabatan')->where('no_id_card', $noIdCard)->firstOrFail();

            // KODE ASLI: Ambil data DCU bulan itu
            $dcus = Dcu::where('pegawai_no_id_card', $noIdCard)
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->orderBy('tanggal')
                ->get()
                ->keyBy(function ($item) {
                    return Carbon::parse($item->tanggal)->format('Y-m-d');
                });

            // KODE ASLI: Buat daftar tanggal dalam bulan
            $start = Carbon::create($tahun, $bulan, 1);
            $end   = $start->copy()->endOfMonth();
            $tanggalBulan = [];
            while ($start->lte($end)) {
                $tanggalBulan[] = $start->copy();
                $start->addDay();
            }

            // KODE ASLI: Statistik per pegawai
            $statistik = [
                'total_pemeriksaan' => $dcus->count(),
                'fit' => $dcus->where('status_hasil', 'fit')->count(),
                'unfit' => $dcus->where('status_hasil', 'unfit')->count(),
            ];

            // KODE ASLI: Nama bulan
            $namaBulan = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
            ];

            // KODE ASLI: Data untuk PDF
            $data = [
                'pegawai' => $pegawai,
                'dcus' => $dcus,
                'tanggalBulan' => $tanggalBulan,
                'statistik' => $statistik,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'namaBulan' => $namaBulan,
                'company' => 'PT. PPL Port Tanjung Wangi',
                'pelaksanaan' => 'MANDIRI / PPL',
                'generated_at' => now(),
            ];

            // KODE ASLI: Generate PDF
            $pdf = Pdf::loadView('admin.dcus.pdf_pegawai_bulanan', $data)
                ->setPaper('A4', 'portrait');

            $filename = 'formulir-dcu-bulanan-' . $pegawai->nama_pegawai . '-' . $namaBulan[$bulan] . '-' . $tahun . '.pdf';
            return $pdf->stream($filename);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat export laporan bulanan: ' . $e->getMessage());
        }
    }

    public function exportExcelPegawaiBulanan(Request $request)
    {
        try {
            // Ambil dari request query parameter
            $noIdCard = $request->input('pegawai_id');
            $bulan = $request->input('bulan');
            $tahun = $request->input('tahun');
            
            // Validasi input
            if (!$noIdCard || !$bulan || !$tahun) {
                return redirect()->back()->with('error', 'Data tidak lengkap. Silakan pilih pegawai, bulan, dan tahun.');
            }

            // Ambil data pegawai + jabatan
            $pegawai = Pegawai::with('jabatan')->where('no_id_card', $noIdCard)->firstOrFail();

            // Ambil data DCU bulan itu
            $dcus = Dcu::where('pegawai_no_id_card', $noIdCard)
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->orderBy('tanggal')
                ->get()
                ->keyBy(function ($item) {
                    return Carbon::parse($item->tanggal)->format('Y-m-d');
                });

            // Buat daftar tanggal dalam bulan
            $start = Carbon::create($tahun, $bulan, 1);
            $end   = $start->copy()->endOfMonth();
            $tanggalBulan = [];
            while ($start->lte($end)) {
                $tanggalBulan[] = $start->copy();
                $start->addDay();
            }

            // Statistik per pegawai
            $statistik = [
                'total_pemeriksaan' => $dcus->count(),
                'fit' => $dcus->where('status_hasil', 'fit')->count(),
                'unfit' => $dcus->where('status_hasil', 'unfit')->count(),
            ];

            // Nama bulan
            $namaBulan = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
            ];

            return Excel::download(
                new class($pegawai, $dcus, $tanggalBulan, $statistik, $bulan, $tahun, $namaBulan) implements FromView {
                    protected $pegawai, $dcus, $tanggalBulan, $statistik, $bulan, $tahun, $namaBulan;
                    
                    public function __construct($pegawai, $dcus, $tanggalBulan, $statistik, $bulan, $tahun, $namaBulan)
                    {
                        $this->pegawai = $pegawai;
                        $this->dcus = $dcus;
                        $this->tanggalBulan = $tanggalBulan;
                        $this->statistik = $statistik;
                        $this->bulan = $bulan;
                        $this->tahun = $tahun;
                        $this->namaBulan = $namaBulan;
                    }

                    public function view(): View
                    {
                        return view('admin.dcus.excel.pegawai_bulanan', [
                            'pegawai' => $this->pegawai,
                            'dcus' => $this->dcus,
                            'tanggalBulan' => $this->tanggalBulan,
                            'statistik' => $this->statistik,
                            'bulan' => $this->bulan,
                            'tahun' => $this->tahun,
                            'namaBulan' => $this->namaBulan,
                        ]);
                    }
                }, 
                'DCU_Bulanan_' . $pegawai->nama_pegawai . '_' . $namaBulan[$bulan] . '_' . $tahun . '.xlsx'
            );

        } catch (\Exception $e) {
            Log::error('Error export Excel DCU pegawai bulanan: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat export Excel: ' . $e->getMessage());
        }
    }
    // Method untuk API atau AJAX request data statistik bulanan
    // public function getStatistikBulanan(Request $request)
    // {
    //     try {
    //         $bulan = $request->bulan ?? Carbon::now()->month;
    //         $tahun = $request->tahun ?? Carbon::now()->year;
            
    //         $baseQuery = Dcu::whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
            
    //         $statistik = [
    //             'periode' => [
    //                 'bulan' => $bulan,
    //                 'tahun' => $tahun,
    //                 'nama_bulan' => [
    //                     1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    //                     5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    //                     9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    //                 ][$bulan]
    //             ],
    //             'total_pemeriksaan' => $baseQuery->count(),
    //             'total_pegawai' => $baseQuery->distinct('pegawai_no_id_card')->count(),
    //             'status_count' => [
    //                 'fit' => $baseQuery->where('status_hasil', 'fit')->count(),
    //                 'unfit' => $baseQuery->where('status_hasil', 'unfit')->count(),
    //             ],
    //             'persentase' => [],
    //         ];
            
    //         // Hitung persentase jika ada data
    //         if ($statistik['total_pemeriksaan'] > 0) {
    //             foreach ($statistik['status_count'] as $status => $count) {
    //                 $statistik['persentase'][$status] = round(($count / $statistik['total_pemeriksaan']) * 100, 1);
    //             }
    //         }
            
    //         return response()->json($statistik);
            
    //     } catch (\Exception $e) {
    //         return response()->json(['error' => $e->getMessage()], 500);
    //     }
    // }

    public function exportHarian(Request $request)
    {
        try {
            $tanggal = $request->tanggal ?? Carbon::today()->toDateString();

            // KODE ASLI: Ambil semua pegawai dengan data DCU hari itu
            $pegawais = Pegawai::with([
                'jabatan',
                'dcus' => function($query) use ($tanggal) {
                    $query->whereDate('tanggal', $tanggal);
                }
            ])
            ->where('status_pekerja', '!=', 'non_aktif')
            ->orderBy('jabatan_id', 'asc')
            ->orderBy('nama_pegawai', 'asc')
            ->get();

            // KODE ASLI: Kumpulkan semua DCU yang ada
            $dcusHariIni = $pegawais->flatMap(function($pegawai) {
                return $pegawai->dcus;
            });

            // KODE ASLI: Statistik dasar
            $statistik = [
                'total_pegawai' => $pegawais->count(),
                'total_dcu' => $dcusHariIni->count(),
                'belum_dcu' => $pegawais->count() - $dcusHariIni->count(),
                'fit' => $dcusHariIni->where('status_hasil', 'fit')->count(),
                'unfit' => $dcusHariIni->where('status_hasil', 'unfit')->count(),
            ];

            // TAMBAHAN: Tambahkan status info untuk setiap pegawai (TIDAK MENGUBAH STRUKTUR ASLI)
            $pegawais->each(function($pegawai) use ($tanggal) {
                $statusInfo = Dcu::getStatusDcuPegawai($pegawai, $tanggal);
                $pegawai->status_dcu_info = $statusInfo;
            }); 

            // KODE ASLI: Data untuk PDF
            $data = [
                'pegawais' => $pegawais,
                'statistik' => $statistik,
                'tanggal' => Carbon::parse($tanggal),
                'company' => 'PT. PPL Port Tanjung Wangi',
                'pelaksanaan' => 'MANDIRI / PPL',
                'generated_at' => Carbon::now()
            ];

            // KODE ASLI: Generate PDF
            $pdf = Pdf::loadView('admin.dcus.laporan_harian', $data);
            $pdf->setPaper('A4', 'landscape');

            $filename = 'formulir-dcu-harian-' . Carbon::parse($tanggal)->format('Y-m-d') . '.pdf';
            return $pdf->stream($filename);

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat export laporan harian: ' . $e->getMessage());
        }
    }

    public function exportExcelHarian(Request $request)
    {
        try {
            $tanggal = $request->tanggal ?? Carbon::today()->toDateString();

            // Ambil semua pegawai dengan data DCU hari itu
            $pegawais = Pegawai::with([
                'jabatan',
                'dcus' => function($query) use ($tanggal) {
                    $query->whereDate('tanggal', $tanggal);
                }
            ])
            ->where('status_pekerja', '!=', 'non_aktif')
            ->orderBy('jabatan_id', 'asc')
            ->orderBy('nama_pegawai', 'asc')
            ->get();

            // Kumpulkan semua DCU yang ada
            $dcusHariIni = $pegawais->flatMap(function($pegawai) {
                return $pegawai->dcus;
            });

            // Statistik dasar
            $statistik = [
                'total_pegawai' => $pegawais->count(),
                'total_dcu' => $dcusHariIni->count(),
                'belum_dcu' => $pegawais->count() - $dcusHariIni->count(),
                'fit' => $dcusHariIni->where('status_hasil', 'fit')->count(),
                'unfit' => $dcusHariIni->where('status_hasil', 'unfit')->count(),
            ];

            // Tambahkan status info untuk setiap pegawai
            $pegawais->each(function($pegawai) use ($tanggal) {
                $statusInfo = Dcu::getStatusDcuPegawai($pegawai, $tanggal);
                $pegawai->status_dcu_info = $statusInfo;
            });

            $company = 'PT. PPL Port Tanjung Wangi';
            $pelaksanaan = 'MANDIRI / PPL';

            return Excel::download(
                new class($pegawais, $statistik, Carbon::parse($tanggal), $company, $pelaksanaan) implements FromView {
                    protected $pegawais, $statistik, $tanggal, $company, $pelaksanaan;
                    
                    public function __construct($pegawais, $statistik, $tanggal, $company, $pelaksanaan)
                    {
                        $this->pegawais = $pegawais;
                        $this->statistik = $statistik;
                        $this->tanggal = $tanggal;
                        $this->company = $company;
                        $this->pelaksanaan = $pelaksanaan;
                    }

                    public function view(): View
                    {
                        return view('admin.dcus.excel.laporan_harian', [
                            'pegawais' => $this->pegawais,
                            'statistik' => $this->statistik,
                            'tanggal' => $this->tanggal,
                            'company' => $this->company,
                            'pelaksanaan' => $this->pelaksanaan,
                        ]);
                    }
                }, 
                'DCU_Harian_' . Carbon::parse($tanggal)->format('Y-m-d') . '.xlsx'
            );

        } catch (\Exception $e) {
            Log::error('Error export Excel DCU harian: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat export Excel: ' . $e->getMessage());
        }
    }

    public function generateSuratIzinPdf($pegawai, $tanggal)
    {
        try {
            $dcu = Dcu::where('pegawai_no_id_card', $pegawai)
                      ->whereDate('tanggal', $tanggal)
                      ->with('pegawai.jabatan')
                      ->firstOrFail();
            
            // Pastikan status UNFIT (tidak layak kerja)
            if ($dcu->status_hasil === 'fit') {
                return redirect()->back()->with('error', 
                    'Surat izin hanya dapat dicetak untuk pegawai dengan status UNFIT TO WORK (tidak layak kerja).');
            }

            $pdf = PDF::loadView('admin.dcus.surat_izin_tidak_layakkerja', compact('dcu'));
            
            // Stream ke browser, bukan download langsung
            return $pdf->stream(
                'Surat_Izin_Tidak_Kerja_' . $dcu->pegawai->nama_pegawai . '_' . $dcu->tanggal->format('Y-m-d') . '.pdf'
            );
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat membuat surat izin: ' . $e->getMessage());
        }
    }
}