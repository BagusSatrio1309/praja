@extends('layouts.app')

@section('title', 'Data DCU Bulanan')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-calendar-alt me-2"></i>Data DCU Bulanan - {{ $namaBulan[$bulan] }} {{ $tahun }}
                    </h3>
                    <div class="card-tools">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-danger dropdown-toggle" data-bs-toggle="dropdown">
                                <i class="fas fa-file-pdf me-1"></i>Export Bulanan
                            </button> 
                            <ul class="dropdown-menu dropdown-menu-end p-2" style="min-width: 280px;"">
                                <li><h6 class="dropdown-header">Export PDF Bulanan</h6></li>
                                <li class="px-3 py-2">
                                    <form action="{{ route('admin.dcus.exportBulanan') }}" method="GET" target="_blank" id="formPDFBulanan">
                                        <label class="form-label small mb-1">Pilih Periode:</label>
                                        
                                        <div class="row g-2 mb-2">
                                            <div class="col-6">
                                                <label class="form-label small mb-1">Bulan:</label>
                                                <select name="bulan" class="form-select form-select-sm" required>
                                                    @for($i = 1; $i <= 12; $i++)
                                                    <option value="{{ $i }}" {{ (now()->month == $i) ? 'selected' : '' }}>
                                                        {{ \Carbon\Carbon::create()->month($i)->isoFormat('MMMM') }}
                                                    </option>
                                                    @endfor
                                                </select>
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label small mb-1">Tahun:</label>
                                                <select name="tahun" class="form-select form-select-sm" required>
                                                    @for($y = now()->year - 2; $y <= now()->year + 1; $y++)
                                                    <option value="{{ $y }}" {{ (now()->year == $y) ? 'selected' : '' }}>
                                                        {{ $y }}
                                                    </option>
                                                    @endfor
                                                </select>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-sm btn-danger w-100 mb-2">
                                            <i class="fas fa-file-pdf me-1"></i> Export PDF
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.dcus.exportExcelBulanan') }}" method="GET">
                                        <div class="row g-2 mb-2">
                                            <div class="col-6">
                                                <select name="bulan" class="form-select form-select-sm" required>
                                                    @for($i = 1; $i <= 12; $i++)
                                                    <option value="{{ $i }}" {{ (now()->month == $i) ? 'selected' : '' }}>
                                                        {{ \Carbon\Carbon::create()->month($i)->isoFormat('MMMM') }}
                                                    </option>
                                                    @endfor
                                                </select>
                                            </div>
                                            <div class="col-6">
                                                <select name="tahun" class="form-select form-select-sm" required>
                                                    @for($y = now()->year - 2; $y <= now()->year + 1; $y++)
                                                    <option value="{{ $y }}" {{ (now()->year == $y) ? 'selected' : '' }}>
                                                        {{ $y }}
                                                    </option>
                                                    @endfor
                                                </select>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-sm btn-success w-100">
                                            <i class="fas fa-file-excel me-1"></i> Export Excel
                                        </button>
                                    </form>
                                </li> 
                                <li><hr class="dropdown-divider"></li>
                                <li><h6 class="dropdown-header">Cetak Per Pegawai</h6></li>
                                <li class="px-3 py-2">
                                    <form action="{{ route('admin.dcus.pdfPegawaiBulanan') }}" method="GET" target="_blank">
                                        <label class="form-label small mb-1">Export PDF Per Pegawai:</label>
                                        <select name="pegawai_id" class="form-select form-select-sm mb-2" required>
                                            <option value="">-- Pilih Pegawai --</option>
                                            @foreach(\App\Models\Pegawai::aktif()->orderBy('nama_pegawai')->get() as $peg)
                                            <option value="{{ $peg->no_id_card }}" {{ request('pegawai_id') == $peg->no_id_card ? 'selected' : '' }}>
                                                {{ $peg->nama_pegawai }}
                                            </option>
                                            @endforeach
                                        </select>
                                        
                                        <div class="row g-2 mb-2">
                                            <div class="col-6">
                                                <label class="form-label small mb-1">Bulan:</label>
                                                <select name="bulan" class="form-select form-select-sm" required>
                                                    @for($i = 1; $i <= 12; $i++)
                                                    <option value="{{ $i }}" {{ (request('bulan', now()->month) == $i) ? 'selected' : '' }}>
                                                        {{ \Carbon\Carbon::create()->month($i)->isoFormat('MMM') }}
                                                    </option>
                                                    @endfor
                                                </select>
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label small mb-1">Tahun:</label>
                                                <select name="tahun" class="form-select form-select-sm" required>
                                                    @for($y = now()->year - 2; $y <= now()->year + 1; $y++)
                                                    <option value="{{ $y }}" {{ (request('tahun', now()->year) == $y) ? 'selected' : '' }}>
                                                        {{ $y }}
                                                    </option>
                                                    @endfor
                                                </select>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-sm btn-danger w-100">
                                            <i class="fas fa-file-pdf me-1"></i> Export PDF
                                        </button>
                                    </form>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li class="px-3 py-2">
                                    <form action="{{ route('admin.dcus.exportExcelPegawaiBulanan') }}" method="GET">
                                        <label class="form-label small mb-1">Export Excel Per Pegawai:</label>
                                        <select name="pegawai_id" class="form-select form-select-sm mb-2" required>
                                            <option value="">-- Pilih Pegawai --</option>
                                            @foreach(\App\Models\Pegawai::aktif()->orderBy('nama_pegawai')->get() as $peg)
                                            <option value="{{ $peg->no_id_card }}" {{ request('pegawai_id') == $peg->no_id_card ? 'selected' : '' }}>
                                                {{ $peg->nama_pegawai }}
                                            </option>
                                            @endforeach
                                        </select>
                                        
                                        <div class="row g-2 mb-2">
                                            <div class="col-6">
                                                <label class="form-label small mb-1">Bulan:</label>
                                                <select name="bulan" class="form-select form-select-sm" required>
                                                    @for($i = 1; $i <= 12; $i++)    
                                                    <option value="{{ $i }}" {{ (request('bulan', now()->month) == $i) ? 'selected' : '' }}>
                                                        {{ \Carbon\Carbon::create()->month($i)->isoFormat('MMM') }}
                                                    </option>
                                                    @endfor
                                                </select>
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label small mb-1">Tahun:</label>
                                                <select name="tahun" class="form-select form-select-sm" required>
                                                    @for($y = now()->year - 2; $y <= now()->year + 1; $y++)
                                                    <option value="{{ $y }}" {{ (request('tahun', now()->year) == $y) ? 'selected' : '' }}>
                                                        {{ $y }}
                                                    </option>
                                                    @endfor
                                                </select>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-sm btn-success w-100">
                                            <i class="fas fa-file-excel me-1"></i> Export Excel
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                        <a href="{{ route('admin.dcus.index') }}" class="btn btn-info">
                            <i class="fas fa-arrow-left"></i> Kembali ke Harian
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- Info Kriteria - DIPERBAIKI --}}
                    {{-- <div class="alert alert-info mb-4">
                        <h6><i class="fas fa-info-circle me-2"></i>Penjelasan Status DCU:</h6>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <strong><span class="badge bg-success fs-6">FIT</span></strong>
                                <p class="small mt-2 mb-1"><strong>Kriteria Hasil FIT (semua parameter harus terpenuhi):</strong></p>
                                <ul class="small mb-1">
                                    <li><strong>Tekanan Darah Sistolik:</strong> 100-139 mmHg</li>
                                    <li><strong>Tekanan Darah Diastolik:</strong> 65-89 mmHg</li>
                                    <li><strong>Suhu:</strong> 35.7 - 37.5°C</li>
                                    <li><strong>SpO2:</strong> ≥95%</li>
                                </ul>
                                <p class="small text-success mb-0"><strong>→ Status Kelayakan: FIT TO WORK (Layak Bekerja)</strong></p>
                            </div>
                            <div class="col-md-6 mb-2">
                                <strong><span class="badge bg-danger fs-6">UNFIT</span></strong>
                                <p class="small mt-2 mb-1"><strong>Kriteria Hasil UNFIT (jika salah satu terpenuhi):</strong></p>
                                <ul class="small mb-1">
                                    <li><strong>Tekanan Darah Sistolik:</strong> <100 atau ≥140 mmHg</li>
                                    <li><strong>Tekanan Darah Diastolik:</strong> <65 atau ≥90 mmHg</li>
                                    <li><strong>Suhu:</strong> <35.7°C atau >37.5°C</li>
                                    <li><strong>SpO2:</strong> <95%</li>
                                </ul>
                                <p class="small text-danger mb-0"><strong>→ Status Kelayakan: UNFIT TO WORK (Tidak Layak Bekerja)</strong></p>
                            </div>
                        </div>
                        <hr class="my-2">
                        <p class="small text-muted mb-0">
                            <i class="fas fa-lightbulb me-1"></i>
                            <strong>Catatan:</strong> Kolom "Status" menampilkan hasil pemeriksaan (FIT/UNFIT). 
                            Status kelayakan kerja (FIT TO WORK/UNFIT TO WORK) mengikuti hasil pemeriksaan tersebut.
                        </p>
                    </div> --}}

                    {{-- Filter --}}
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <form method="GET" class="d-flex gap-2 align-items-end flex-wrap">
                                <div class="flex-fill">
                                    <label class="form-label">Bulan</label>
                                    <select name="bulan" class="form-control">
                                        @foreach($namaBulan as $key => $nama)
                                            <option value="{{ $key }}" {{ $bulan == $key ? 'selected' : '' }}>
                                                {{ $nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="flex-fill">
                                    <label class="form-label">Tahun</label>
                                    <select name="tahun" class="form-control">
                                        @for($i = date('Y'); $i >= date('Y')-5; $i--)
                                            <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>
                                                {{ $i }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="flex-fill">
                                    <label class="form-label">Cari Nama/No ID Card</label>
                                    <input type="text" name="search" class="form-control" 
                                           placeholder="Masukkan nama pegawai atau no ID card..." 
                                           value="{{ request('search') }}">
                                </div>
                                <div class="flex-fill">
                                    <label class="form-label">Status</label>
                                    <select name="status_hasil" class="form-control">
                                        <option value="">Semua Status</option>
                                        <option value="fit" {{ request('status_hasil') == 'fit' ? 'selected' : '' }}>FIT</option>
                                        <option value="unfit" {{ request('status_hasil') == 'unfit' ? 'selected' : '' }}>UNFIT</option>
                                    </select>
                                </div>
                                <div class="flex-fill">
                                    <label class="form-label">Tampilkan</label>
                                    <select name="per_page" class="form-control">
                                        <option value="10" {{ request('per_page') == '10' ? 'selected' : '' }}>10 per halaman</option>
                                        <option value="20" {{ request('per_page', '20') == '20' ? 'selected' : '' }}>20 per halaman</option>
                                        <option value="50" {{ request('per_page') == '50' ? 'selected' : '' }}>50 per halaman</option>
                                        <option value="100" {{ request('per_page') == '100' ? 'selected' : '' }}>100 per halaman</option>
                                        <option value="all" {{ request('per_page') == 'all' ? 'selected' : '' }}>Tampilkan Semua</option>
                                    </select>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-info">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>
                                    <a href="{{ route('admin.dcus.bulanan', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Reset
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- Statistik Ringkasan - DIPERBAIKI --}}
                    <div class="alert alert-light border mb-4">
                        <i class="fas fa-chart-bar me-2"></i>
                        <strong>Statistik {{ $namaBulan[$bulan] }} {{ $tahun }}:</strong>
                        <div class="row mt-2">
                            <div class="col-md-3 text-center">
                                <div class="border-end pe-3">
                                    <h5 class="mb-0 text-primary">{{ number_format($statistik['total_pemeriksaan']) }}</h5>
                                    <small class="text-muted">Total Pemeriksaan</small>
                                </div>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="border-end pe-3">
                                    <h5 class="mb-0 text-info">{{ number_format($statistik['total_pegawai']) }}</h5>
                                    <small class="text-muted">Total Pegawai</small>
                                </div>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="border-end pe-3">
                                    <h5 class="mb-0 text-success">{{ number_format($statistik['fit']) }}</h5>
                                    <small class="text-muted">FIT (Fit To Work)</small>
                                </div>
                            </div>
                            <div class="col-md-3 text-center">
                                <div>
                                    <h5 class="mb-0 text-danger">{{ number_format($statistik['unfit']) }}</h5>
                                    <small class="text-muted">UNFIT (Unfit To Work)</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Tabel dengan header bertingkat seperti index --}}
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="table-dark">
                                {{-- Header Level 1 --}}
                                <tr>
                                    <th rowspan="2" width="3%" class="align-middle text-center">No</th>
                                    <th rowspan="2" width="8%" class="align-middle text-center">Tanggal &<br>Jam</th>
                                    <th rowspan="2" width="15%" class="align-middle text-center">Nama<br>Pegawai</th>
                                    <th rowspan="2" width="8%" class="align-middle text-center">Status<br>Pekerja</th>
                                    <th rowspan="2" width="10%" class="align-middle text-center">Jabatan</th>
                                    <th rowspan="2" width="10%" class="align-middle text-center">Kategori<br>Pekerjaan</th>
                                    <th colspan="4" class="text-center">Hasil Pemeriksaan</th>
                                    <th rowspan="2" width="8%" class="align-middle text-center">Tindak<br>Lanjut</th>
                                    <th rowspan="2" width="8%" class="align-middle text-center">Status<br>Hasil</th>
                                </tr>
                                {{-- Header Level 2 --}}
                                <tr>
                                    <th class="text-center small" width="6%">TD<br>Sistolik<br>(mmHg)</th>
                                    <th class="text-center small" width="6%">TD<br>Diastolik<br>(mmHg)</th>
                                    <th class="text-center small" width="5%">Suhu<br>(°C)</th>
                                    <th class="text-center small" width="5%">SpO2<br>(%)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($dcus as $index => $dcu)
                                <tr>
                                    <td class="text-center">
                                        @if(request('per_page') == 'all')
                                            {{ $index + 1 }}
                                        @else
                                            {{ $dcus->firstItem() + $index }}
                                        @endif
                                    </td>
                                    
                                    {{-- Kolom Tanggal & Jam --}}
                                    <td class="text-center">
                                        <div class="small">
                                            <strong>{{ $dcu->tanggal->format('d/m/Y') }}</strong><br>
                                            <span class="text-muted">{{ $dcu->jam->format('H:i') }} WIB</span>
                                            @if($dcu->updated_at->ne($dcu->created_at))
                                                <br><small class="badge bg-warning text-dark">
                                                    <i class="fas fa-edit"></i> Diedit {{ $dcu->updated_at->format('H:i') }}
                                                </small>
                                            @endif
                                            @if(!$dcu->tanggal->isToday())
                                                <br><small class="badge bg-secondary">{{ $dcu->tanggal->diffForHumans() }}</small>
                                            @else
                                                <br><small class="badge bg-info">Hari Ini</small>
                                            @endif
                                        </div>
                                    </td>
                                    
                                    {{-- Kolom Nama Pegawai --}}
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $dcu->pegawai->photo ? asset('storage/photos/' . $dcu->pegawai->photo) : asset('images/default-avatar.png') }}" 
                                                 alt="Photo" class="rounded-circle me-2" width="30" height="30"
                                                 onerror="this.src='{{ asset('images/default-avatar.png') }}'">
                                            <div>
                                                <div><strong>{{ $dcu->pegawai->nama_pegawai }}</strong></div>
                                                <small class="text-muted">{{ $dcu->pegawai->no_id_card }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    {{-- Kolom Status Pekerja --}}
                                    <td class="text-center">
                                        <span class="badge {{ $dcu->pegawai->status_pekerja == 'shift' ? 'bg-primary' : ($dcu->pegawai->status_pekerja == 'non_shift' ? 'bg-secondary' : 'bg-dark') }}">
                                            {{ strtoupper(str_replace('_', ' ', $dcu->pegawai->status_pekerja)) }}
                                        </span>
                                    </td>
                                    
                                    {{-- Kolom Jabatan --}}
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark">
                                            {{ $dcu->pegawai->jabatan->nama_jabatan ?? '-' }}
                                        </span>
                                    </td>
                                    
                                    {{-- Kolom Kategori Pekerjaan --}}
                                    <td class="text-center">
                                        <span class="badge bg-info">
                                            {{ $dcu->pegawai->kategori_pekerjaan ?? '-' }}
                                        </span>
                                    </td>
                                    
                                    {{-- Hasil Pemeriksaan - Tekanan Darah Sistolik --}}
                                    <td class="text-center">
                                        <strong class="{{ $dcu->tekanan_darah_sistolik < 100 || $dcu->tekanan_darah_sistolik >= 140 ? 'text-danger' : 'text-success' }}">
                                            {{ $dcu->tekanan_darah_sistolik }}
                                        </strong>
                                    </td>
                                    
                                    {{-- Hasil Pemeriksaan - Tekanan Darah Diastolik --}}
                                    <td class="text-center">
                                        <strong class="{{ $dcu->tekanan_darah_diastolik < 65 || $dcu->tekanan_darah_diastolik >= 90 ? 'text-danger' : 'text-success' }}">
                                            {{ $dcu->tekanan_darah_diastolik }}
                                        </strong>
                                    </td>
                                    
                                    {{-- Hasil Pemeriksaan - Suhu --}}
                                    <td class="text-center">
                                        <strong class="{{ $dcu->suhu < 35.7 || $dcu->suhu > 37.5 ? 'text-danger' : 'text-success' }}">
                                            {{ $dcu->suhu }}
                                        </strong>
                                    </td>
                                    
                                    {{-- Hasil Pemeriksaan - SpO2 --}}
                                    <td class="text-center">
                                        <strong class="{{ $dcu->spo2 < 95 ? 'text-danger' : 'text-success' }}">
                                            {{ $dcu->spo2 }}
                                        </strong>
                                    </td>
                                    
                                    {{-- Kolom Tindak Lanjut --}}
                                    <td>
                                        @if($dcu->tindak_lanjut)
                                            <div class="small" title="{{ $dcu->tindak_lanjut }}">
                                                {{ Str::limit($dcu->tindak_lanjut, 50) }}
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    
                                    {{-- Kolom Status Hasil - DIPERBAIKI --}}
                                    <td class="text-center">
                                        {{-- Tampilkan STATUS HASIL saja (FIT/UNFIT) --}}
                                        <span class="badge fs-6 {{ $dcu->status_hasil === 'fit' ? 'bg-success' : 'bg-danger' }}">
                                            {{ strtoupper($dcu->status_hasil) }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="12" class="text-center py-4">
                                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                        <br>
                                        <span class="text-muted">Belum ada data DCU untuk {{ $namaBulan[$bulan] }} {{ $tahun }}</span>
                                        @if(request()->has('search') || request()->has('status_hasil'))
                                            <br>
                                            <a href="{{ route('admin.dcus.bulanan', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="btn btn-sm btn-outline-primary mt-2">
                                                <i class="fas fa-times"></i> Reset Filter
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Info Total dan Pagination --}}
                    <div class="card-footer d-flex justify-content-between align-items-center small">
                        <span>
                            @if(request('per_page') == 'all')
                                Menampilkan semua <strong>{{ number_format($dcus->total()) }}</strong> data
                                <span class="badge bg-success ms-2">Tampil Semua Aktif</span>
                            @else
                                Menampilkan {{ $dcus->firstItem() ?? 0 }} - {{ $dcus->lastItem() ?? 0 }} dari {{ number_format($dcus->total()) }} data
                                <span class="badge bg-info ms-2">{{ request('per_page', 20) }} per halaman</span>
                            @endif
                        </span>
                        <div>
                            @if(request('per_page') != 'all')
                                {{ $dcus->appends(request()->query())->onEachSide(1)->links() }}
                            @else
                                <span class="text-muted fst-italic">Pagination dinonaktifkan (tampil semua)</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection