@extends('layouts.app_pegawai')

@section('title', 'Riwayat DCU Saya')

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
                        <i class="fas fa-heartbeat me-2"></i>Riwayat Daily Check Up (DCU) Saya
                    </h3>
                    <div class="card-tools">
                        @if(!$todayDcu)
                            <a href="{{ route('pegawai.dcus.create') }}" class="btn btn-light">
                                <i class="fas fa-plus"></i> Input DCU Hari Ini
                            </a>
                        @else
                            <span class="btn btn-secondary disabled">
                                <i class="fas fa-check-circle"></i> Sudah DCU Hari Ini
                            </span>
                        @endif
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

                    {{-- STATUS DCU HARI INI - DISESUAIKAN FIT/UNFIT --}}
                    @if(!$todayDcu)
                        {{-- Jika belum DCU, cek alasannya --}}
                        @if($statusHariIni['status'] === 'libur')
                            {{-- Pegawai sedang LIBUR --}}
                            <div class="alert alert-info mb-3">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Anda sedang LIBUR hari ini ({{ now()->format('d/m/Y') }})</strong>
                                <br><small>Berdasarkan jadwal kerja Anda. DCU tetap dapat dilakukan jika diperlukan.</small>
                                <a href="{{ route('pegawai.dcus.create') }}" class="btn btn-info btn-sm ms-2">
                                    <i class="fas fa-plus"></i> DCU (Opsional)
                                </a>
                            </div>
                        @elseif(in_array($statusHariIni['status'], ['sakit', 'izin', 'cuti', 'dinas']))
                            {{-- Pegawai sedang Sakit/Izin/Cuti/Dinas --}}
                            <div class="alert alert-warning mb-3">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Status Anda hari ini: {{ $statusHariIni['label'] }} ({{ now()->format('d/m/Y') }})</strong>
                                <br><small>Berdasarkan data presensi. DCU tidak diperlukan untuk status ini.</small>
                            </div>
                        @else
                            {{-- Default: Belum DCU dan seharusnya DCU --}}
                            <div class="alert alert-warning mb-3">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Belum melakukan DCU hari ini ({{ now()->format('d/m/Y') }})</strong>
                                - Silakan lakukan DCU terlebih dahulu sebelum bekerja
                                <a href="{{ route('pegawai.dcus.create') }}" class="btn btn-warning btn-sm ms-2">
                                    <i class="fas fa-plus"></i> DCU Sekarang
                                </a>
                            </div>
                        @endif
                    @else
                        {{-- Jika sudah DCU --}}
                        <div class="alert alert-{{ $todayDcu->status_hasil === 'fit' ? 'success' : 'danger' }} mb-3">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>Sudah melakukan DCU hari ini ({{ $todayDcu->jam->format('H:i') }} WIB)</strong>
                            - Status: {!! $todayDcu->status_badge !!} 
                            - TD: {{ $todayDcu->tekanan_darah_sistolik }}/{{ $todayDcu->tekanan_darah_diastolik }} mmHg
                            - Suhu: {{ $todayDcu->suhu }}°C - SpO2: {{ $todayDcu->spo2 }}%
                            
                            {{-- Info tambahan jika pegawai sebenarnya libur/sakit tapi tetap DCU --}}
                            @if($statusHariIni['status'] === 'libur')
                                <br><small class="text-muted"><i class="fas fa-info-circle"></i> (Jadwal Anda sebenarnya LIBUR hari ini)</small>
                            @elseif(in_array($statusHariIni['status'], ['sakit', 'izin', 'cuti', 'dinas']))
                                <br><small class="text-muted"><i class="fas fa-info-circle"></i> (Status presensi: {{ $statusHariIni['label'] }})</small>
                            @endif
                        </div>
                    @endif

                    {{-- STATUS EXPLANATION - DISESUAIKAN FIT/UNFIT --}}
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
                                <p class="small text-success mb-0"><strong>→ Status: FIT TO WORK (Layak Bekerja)</strong></p>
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
                                <p class="small text-danger mb-0"><strong>→ Status: UNFIT TO WORK (Tidak Layak Bekerja)</strong></p>
                            </div>
                        </div>
                    </div>

                    {{-- Filter --}}
<div class="row mb-3">
    <div class="col-md-12">
        <form method="GET" class="d-flex gap-2 align-items-end flex-wrap">
            <div class="flex-fill">
                <label class="form-label">Tanggal</label>
                <input type="date" 
                       name="tanggal" 
                       class="form-control" 
                       value="{{ request('tanggal') }}"
                       onchange="this.form.submit()">
            </div>

            <div class="flex-fill">
                <label class="form-label">Bulan</label>
                <select name="bulan" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Bulan</option>

                    @foreach([
                        1 => 'Januari',
                        2 => 'Februari',
                        3 => 'Maret',
                        4 => 'April',
                        5 => 'Mei',
                        6 => 'Juni',
                        7 => 'Juli',
                        8 => 'Agustus',
                        9 => 'September',
                        10 => 'Oktober',
                        11 => 'November',
                        12 => 'Desember'
                    ] as $key => $value)

                    <option value="{{ $key }}"
                        {{ request('bulan') == $key ? 'selected' : '' }}>
                        {{ $value }}
                    </option>

                    @endforeach
                </select>
            </div>

            <div class="flex-fill">
                <label class="form-label">Tahun</label>

                <select name="tahun" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Tahun</option>

                    @for($i = date('Y'); $i >= date('Y')-2; $i--)
                        <option value="{{ $i }}"
                            {{ request('tahun') == $i ? 'selected' : '' }}>
                            {{ $i }}
                        </option>
                    @endfor
                </select>
            </div>

            <div>
                <a href="{{ route('pegawai.dcus.index') }}" 
                   class="btn btn-secondary">
                    <i class="fas fa-sync"></i>
                </a>
            </div>
        </form>
    </div>
</div>

                    {{-- Tabel dengan header bertingkat - DISESUAIKAN FIT/UNFIT --}}
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="dark-header">
                                {{-- Header Level 1 --}}
                                <tr>
                                    <th rowspan="2" width="5%" class="align-middle text-center">No</th>
                                    <th rowspan="2" width="15%" class="align-middle text-center">Tanggal & Jam</th>
                                    <th colspan="4" class="text-center">Hasil Pemeriksaan</th>
                                    <th rowspan="2" width="15%" class="align-middle text-center">Status Hasil</th>
                                    <th rowspan="2" width="12%" class="align-middle text-center">Tindak Lanjut</th>
                                    {{-- <th rowspan="2" width="12%" class="align-middle text-center">Aksi</th> --}}
                                </tr>
                                {{-- Header Level 2 --}}
                                <tr>
                                    <th class="text-center small" width="8%" style="font-size: 11px; padding: 8px 4px;">TD<br>Sistolik (mmHg)</th>
                                    <th class="text-center small" width="8%" style="font-size: 11px; padding: 8px 4px;">TD<br>Diastolik (mmHg)</th>
                                    <th class="text-center small" width="7%" style="font-size: 11px; padding: 8px 4px;">Suhu (°C)</th>
                                    <th class="text-center small" width="7%" style="font-size: 11px; padding: 8px 4px;">SpO2 (%)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($dcus as $index => $dcu)
                                <tr>
                                    <td class="text-center">{{ $dcus->firstItem() + $index }}</td>
                                    
                                    {{-- Tanggal & Jam --}}
                                    <td class="text-center">
                                        <div class="small">
                                            <strong>{{ $dcu->tanggal->format('d/m/Y') }}</strong><br>
                                            <span class="text-muted">{{ $dcu->jam->format('H:i') }} WIB</span>
                                            @if($dcu->tanggal->isToday())
                                                <br><small class="badge bg-info">Hari Ini</small>
                                            @else
                                                <br><small class="badge bg-secondary">{{ $dcu->tanggal->diffForHumans() }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    
                                    {{-- Hasil Pemeriksaan - Tekanan Darah Sistolik --}}
                                    <td class="text-center">
                                        <div class="small">
                                            <strong class="{{ $dcu->tekanan_darah_sistolik < 100 || $dcu->tekanan_darah_sistolik >= 140 ? 'text-danger' : 'text-success' }}">
                                                {{ $dcu->tekanan_darah_sistolik }}
                                            </strong><br>
                                            <small class="text-muted">mmHg</small>
                                        </div>
                                    </td>
                                    
                                    {{-- Hasil Pemeriksaan - Tekanan Darah Diastolik --}}
                                    <td class="text-center">
                                        <div class="small">
                                            <strong class="{{ $dcu->tekanan_darah_diastolik < 65 || $dcu->tekanan_darah_diastolik >= 90 ? 'text-danger' : 'text-success' }}">
                                                {{ $dcu->tekanan_darah_diastolik }}
                                            </strong><br>
                                            <small class="text-muted">mmHg</small>
                                        </div>
                                    </td>
                                    
                                    {{-- Hasil Pemeriksaan - Suhu --}}
                                    <td class="text-center">
                                        <div class="small">
                                            <strong class="{{ $dcu->suhu < 35.7 || $dcu->suhu > 37.5 ? 'text-danger' : 'text-success' }}">
                                                {{ $dcu->suhu }}
                                            </strong><br>
                                            <small class="text-muted">°C</small>
                                        </div>
                                    </td>
                                    
                                    {{-- Hasil Pemeriksaan - SpO2 --}}
                                    <td class="text-center">
                                        <div class="small">
                                            <strong class="{{ $dcu->spo2 < 95 ? 'text-danger' : 'text-success' }}">
                                                {{ $dcu->spo2 }}
                                            </strong><br>
                                            <small class="text-muted">%</small>
                                        </div>
                                    </td>
                                    
                                    {{-- Status Hasil - FIT/UNFIT --}}
                                    <td class="text-center">
                                        <span class="badge fs-6,5 {{ $dcu->status_hasil === 'fit' ? 'bg-success' : 'bg-danger' }}">
                                            {{ $dcu->status_hasil === 'fit' ? 'FIT' : 'UNFIT' }}
                                        </span>
                                        <br>
                                        {{-- <small class="text-muted">
                                            {{ $dcu->status_hasil === 'fit' ? 'Layak Kerja' : 'Tidak Layak' }}
                                        </small> --}}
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
                                    
                                    {{-- Aksi - Surat Izin hanya untuk UNFIT --}}
                                    {{-- <td class="text-center">
                                        @if($dcu->status_hasil === 'unfit')
                                            <a href="{{ route('pegawai.dcus.suratIzin', $dcu) }}" 
                                               class="btn btn-danger btn-sm" target="_blank" 
                                               title="Cetak Surat Izin Tidak Layak Kerja">
                                                <i class="fas fa-file-medical"></i> Surat Izin
                                            </a>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td> --}}
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                        <br>
                                        <span class="text-muted">Belum ada riwayat DCU</span>
                                        <br>
                                        <a href="{{ route('pegawai.dcus.create') }}" class="btn btn-success btn-sm mt-2">
                                            <i class="fas fa-plus"></i> Input DCU Pertama
                                        </a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    @if($dcus->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $dcus->links() }}
                        </div>
                    @endif
                </div>

                {{-- Card Footer --}}
                <div class="card-footer d-flex justify-content-between align-items-center">
                    <span class="text-muted">
                        Total {{ $dcus->total() }} DCU ditemukan
                    </span>
                    <span class="text-muted">
                        <i class="fas fa-info-circle"></i> 
                        Data DCU tidak dapat diedit setelah disimpan
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection