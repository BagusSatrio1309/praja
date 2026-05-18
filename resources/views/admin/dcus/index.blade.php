@extends('layouts.app')

@section('title', ' Data DCU')

@section('content')
<style>
table.table thead.dark-header th {
    background-color: #212529 !important;
    color: #ffffff !important;
    border: 3px solid #ffffff !important;
    font-weight: 700 !important;
    text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5) !important;
    font-size: 15px !important;
    padding: 12px 8px !important;
    text-align: center !important;
}

table.table thead.dark-header th.small,
table.table thead.dark-header .small {
    font-size: 15px !important;
    font-weight: 700 !important;
    line-height: 1.3 !important;
}

table.table thead.dark-header tr {
    background-color: #212529 !important;
}
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-heartbeat me-2"></i>Data Daily Check Up (DCU)
                    </h3>
                    <div class="card-tools">
                    <div class="btn-group me-2">
                        <button type="button" class="btn btn-secondary dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fas fa-file-export me-1"></i>Export Harian
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end p-2" style="min-width: 260px;">
                            
                            {{-- Export Hari Ini --}}
                            <li class="dropdown-header fw-bold">Export Hari Ini</li>

                            <li>
                                <a href="{{ route('admin.dcus.exportHarian', ['tanggal' => \Carbon\Carbon::today()->toDateString()]) }}"
                                target="_blank" 
                                class="dropdown-item">
                                    <i class="fas fa-file-pdf text-danger me-2"></i>
                                    PDF Hari Ini ({{ \Carbon\Carbon::today()->format('d/m/Y') }})
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('admin.dcus.exportExcelHarian', ['tanggal' => \Carbon\Carbon::today()->toDateString()]) }}"
                                class="dropdown-item">
                                    <i class="fas fa-file-excel text-success me-2"></i>
                                    Excel Hari Ini ({{ \Carbon\Carbon::today()->format('d/m/Y') }})
                                </a>
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            {{-- Export Pilih Tanggal - PDF --}}
                            <li class="dropdown-header fw-bold">Pilih Tanggal Lain</li>
                            <li class="px-3 py-2">
                                <form action="{{ route('admin.dcus.exportHarian') }}" method="GET" target="_blank">
                                    <label class="form-label small mb-1">Export PDF:</label>
                                    <div class="input-group input-group-sm mb-2">
                                        <input type="date"
                                            name="tanggal"
                                            class="form-control"
                                            value="{{ \Carbon\Carbon::today()->toDateString() }}"
                                            max="{{ \Carbon\Carbon::today()->toDateString() }}">
                                        <button type="submit" class="btn btn-danger">
                                            <i class="fas fa-file-pdf"></i>
                                        </button>
                                    </div>
                                </form>

                                <form action="{{ route('admin.dcus.exportExcelHarian') }}" method="GET">
                                    <label class="form-label small mb-1">Export Excel:</label>
                                    <div class="input-group input-group-sm">
                                        <input type="date"
                                            name="tanggal"
                                            class="form-control"
                                            value="{{ \Carbon\Carbon::today()->toDateString() }}"
                                            max="{{ \Carbon\Carbon::today()->toDateString() }}">
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-file-excel"></i>
                                        </button>
                                    </div>
                                </form>
                            </li>

                        </ul>
                    </div>
                        <a href="{{ route('admin.dcus.bulanan') }}" class="btn btn-info me-2">
                            <i class="fas fa-calendar-alt"></i> Lihat Bulanan
                        </a>
                        <a href="{{ route('admin.dcus.create') }}" class="btn btn-success">
                            <i class="fas fa-plus"></i> Tambah DCU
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

                    {{-- STATUS EXPLANATION --}}
                    <div class="alert alert-info mb-4">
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
                            <strong>Catatan:</strong> Kolom "Status Hasil" menampilkan hasil pemeriksaan (FIT/UNFIT). 
                            Status kelayakan kerja (FIT TO WORK/UNFIT TO WORK) dapat dilihat di halaman detail.
                        </p>
                    </div>

                    {{-- Filter --}}
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <form method="GET" class="d-flex gap-2 align-items-end flex-wrap">
                                <div class="flex-fill">
                                    <label class="form-label">Cari Nama/No ID Card</label>
                                    <input type="text" name="search" class="form-control" 
                                           placeholder="Masukkan nama pegawai atau no ID card..." 
                                           value="{{ request('search') }}">
                                </div>
                                <div class="flex-fill">
                                    <label class="form-label">Tanggal</label>
                                    <input type="date" name="tanggal" class="form-control" 
                                           value="{{ request('tanggal', $tanggalFilter->format('Y-m-d')) }}"
                                           max="{{ Carbon\Carbon::today()->toDateString() }}">
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-info">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>
                                    <a href="{{ route('admin.dcus.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Reset
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- Info Tanggal --}}
                    <div class="alert alert-light border">
                        <i class="fas fa-calendar-day me-2"></i>
                        <strong>Menampilkan data untuk tanggal: {{ $tanggalFilter->format('d/m/Y') }}</strong>
                        @if($tanggalFilter->isToday())
                            <span class="badge bg-success ms-2">HARI INI</span>
                        @else
                            <span class="badge bg-secondary ms-2">{{ $tanggalFilter->diffForHumans() }}</span>
                        @endif
                    </div>

                    {{-- Tabel dengan header bertingkat --}}
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="dark-header">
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
                                    <th rowspan="2" width="10%" class="align-middle text-center">Aksi</th>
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
                                @forelse($pegawais as $index => $pegawai)
                                @php
                                    $dcu = $pegawai->dcus->first(); // Ambil DCU pertama (seharusnya hanya 1 per hari)
                                @endphp
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    
                                    {{-- Kolom Tanggal & Jam --}}
                                    <td class="text-center">
                                        @if($dcu)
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
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    
                                    {{-- Kolom Nama Pegawai --}}
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $pegawai->photo ? asset('storage/photos/' . $pegawai->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($pegawai->nama_pegawai) . '&background=0D8ABC&color=fff' }}" 
                                            alt="Photo" class="rounded-circle me-2" width="30" height="30"
                                            onerror="this.src='https://ui-avatars.com/api/?name=User&background=cccccc&color=fff'">
                                            <div>
                                                <div><strong>{{ $pegawai->nama_pegawai }}</strong></div>
                                                <small class="text-muted">{{ $pegawai->no_id_card }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    {{-- Kolom Status Pekerja --}}
                                    <td class="text-center">
                                        <span class="badge {{ $pegawai->status_pekerja == 'shift' ? 'bg-primary' : ($pegawai->status_pekerja == 'non_shift' ? 'bg-secondary' : 'bg-dark') }}">
                                            {{ strtoupper(str_replace('_', ' ', $pegawai->status_pekerja)) }}
                                        </span>
                                    </td>
                                    
                                    {{-- Kolom Jabatan --}}
                                    <td class="text-center">
                                        <span>
                                            {{ $pegawai->jabatan->nama_jabatan ?? 'Tidak ada jabatan' }}
                                        </span>
                                    </td>
                                    
                                    {{-- Kolom Kategori Pekerjaan --}}
                                    <td class="text-center">
                                        <span >
                                            {{ $pegawai->kategori_pekerjaan ?? '-' }}
                                        </span>
                                    </td>
                                    
                                    {{-- Hasil Pemeriksaan - Tekanan Darah Sistolik --}}
                                    <td class="text-center">
                                        @if($dcu)
                                            <strong class="{{ $dcu->tekanan_darah_sistolik < 100 || $dcu->tekanan_darah_sistolik >= 140 ? 'text-danger' : 'text-success' }}">
                                                {{ $dcu->tekanan_darah_sistolik }}
                                            </strong>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    
                                    {{-- Hasil Pemeriksaan - Tekanan Darah Diastolik --}}
                                    <td class="text-center">
                                        @if($dcu)
                                            <strong class="{{ $dcu->tekanan_darah_diastolik < 65 || $dcu->tekanan_darah_diastolik >= 90 ? 'text-danger' : 'text-success' }}">
                                                {{ $dcu->tekanan_darah_diastolik }}
                                            </strong>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    
                                    {{-- Hasil Pemeriksaan - Suhu --}}
                                    <td class="text-center">
                                        @if($dcu)
                                            <strong class="{{ $dcu->suhu < 35.7 || $dcu->suhu > 37.5 ? 'text-danger' : 'text-success' }}">
                                                {{ $dcu->suhu }}
                                            </strong>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    
                                    {{-- Hasil Pemeriksaan - SpO2 --}}
                                    <td class="text-center">
                                        @if($dcu)
                                            <strong class="{{ $dcu->spo2 < 95 ? 'text-danger' : 'text-success' }}">
                                                {{ $dcu->spo2 }}
                                            </strong>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    
                                    {{-- Kolom Tindak Lanjut --}}
                                    <td>
                                        @if($dcu && $dcu->tindak_lanjut)
                                            <div class="small" title="{{ $dcu->tindak_lanjut }}">
                                                {{ Str::limit($dcu->tindak_lanjut, 50) }}
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    
                                    {{-- Kolom Status Hasil - DIPERBAIKI DI SINI --}}
                                    <td class="text-center">
                                        @php
                                            // TAMBAHAN: Ambil status info yang sudah di-set di controller
                                            $statusInfo = $pegawai->status_dcu_info ?? null;
                                            $dcu = $pegawai->dcus->first();
                                        @endphp
                                        
                                        @if($dcu)
                                            {{-- KODE ASLI: Jika ada DCU, tampilkan STATUS HASIL saja (FIT/UNFIT) --}}
                                            <span class="badge fs-6 {{ $dcu->status_hasil === 'fit' ? 'bg-success' : 'bg-danger' }}">
                                                {{ strtoupper($dcu->status_hasil) }}
                                            </span>
                                        @elseif($statusInfo)
                                            {{-- TAMBAHAN: Jika tidak ada DCU, tampilkan status dari integrasi --}}
                                            @php
                                                $badgeClasses = [
                                                    'libur' => 'bg-dark',
                                                    'sakit' => 'bg-warning text-dark',
                                                    'izin' => 'bg-warning text-dark',
                                                    'cuti' => 'bg-warning text-dark',
                                                    'dinas' => 'bg-warning text-dark',
                                                    'belum_dcu' => 'bg-secondary'
                                                ];
                                                $badgeClass = $badgeClasses[$statusInfo['status']] ?? 'bg-secondary';
                                            @endphp
                                            <span class="badge fs-6 {{ $badgeClass }}">
                                                {{ $statusInfo['label'] }}
                                            </span>
                                            
                                            {{-- Tooltip info tambahan --}}
                                            @if($statusInfo['status'] === 'libur')
                                                {{-- <br><small class="text-muted">Jadwal Libur</small> --}}
                                            @elseif(in_array($statusInfo['status'], ['sakit', 'izin', 'cuti', 'dinas']))
                                                {{-- <br><small class="text-muted">Dari Presensi</small> --}}
                                            @endif
                                        @else
                                            {{-- KODE ASLI: Default jika tidak ada info --}}
                                            <span class="badge bg-secondary">BELUM DCU</span>
                                        @endif
                                    </td>
                                                                        
                                    {{-- Kolom Aksi --}}
                                    <td>
                                        @php
                                            $statusInfo = $pegawai->status_dcu_info ?? null;
                                            $dcu = $pegawai->dcus->first();
                                        @endphp
                                        
                                        @if($dcu)
                                            {{-- KODE ASLI: Jika ada DCU, tampilkan tombol detail, edit, surat izin --}}
                                            <div class="btn-group-vertical btn-group-sm" role="group">
                                                <a href="{{ route('admin.dcus.show', $dcu) }}" 
                                                class="btn btn-info btn-sm" title="Detail">
                                                    <i class="fas fa-eye"></i> Detail
                                                </a>
                                                
                                                @if($dcu->tanggal->isToday())
                                                    <a href="{{ route('admin.dcus.edit', $dcu) }}" 
                                                    class="btn btn-warning btn-sm" title="Edit (Hanya hari ini)">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </a>
                                                @else
                                                    <button class="btn btn-secondary btn-sm" disabled>
                                                        <i class="fas fa-lock"></i> Terkunci
                                                    </button>
                                                @endif

                                                @if($dcu->status_hasil === 'unfit')
                                                    <a href="{{ route('admin.dcus.suratIzin.pdf', [
                                                            'pegawai' => $dcu->pegawai_no_id_card,
                                                            'tanggal' => $dcu->tanggal->format('Y-m-d')
                                                        ]) }}" 
                                                    class="btn btn-outline-danger btn-sm" target="_blank" title="Cetak Surat Izin Tidak Layak Kerja">
                                                        <i class="fas fa-file-medical"></i> Surat Izin
                                                    </a>
                                                @endif
                                            </div>
                                        @elseif($statusInfo && in_array($statusInfo['status'], ['libur', 'sakit', 'izin', 'cuti', 'dinas']))
                                            {{-- TAMBAHAN: Jika status khusus (libur/sakit/dll), tampilkan info --}}
                                            <div class="btn-group-vertical btn-group-sm" role="group">
                                                <span class="btn btn-outline-secondary btn-sm disabled">
                                                    <i class="fas fa-info-circle"></i> {{ $statusInfo['label'] }}
                                                </span>
                                            </div>
                                        @else
                                            {{-- KODE ASLI: Default jika belum DCU --}}
                                            <div class="btn-group-vertical btn-group-sm" role="group">
                                                <span class="btn btn-outline-secondary btn-sm disabled">
                                                    <i class="fas fa-minus"></i> Belum DCU
                                                </span>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="13" class="text-center py-4">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                        <br>
                                        <span class="text-muted">Belum ada data pegawai</span>
                                        @if(request()->has('search'))
                                            <br>
                                            <a href="{{ route('admin.dcus.index') }}" class="btn btn-sm btn-outline-primary mt-2">
                                                <i class="fas fa-times"></i> Reset Pencarian
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Info Total --}}
                    <div class="card-footer d-flex justify-content-between align-items-center small">
                        <span>
                            Total {{ $pegawais->count() }} pegawai ditampilkan
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection