@extends('layouts.app')

@section('title', 'Rekap Presensi Bulanan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-chart-bar me-2"></i>Rekap Presensi Bulanan</h2>
    <div>
        <div class="btn-group me-2">
            <button type="button" class="btn btn-danger dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fas fa-file-pdf me-1"></i>Export PDF
            </button>
            <ul class="dropdown-menu">
                <li><h6 class="dropdown-header">Export PDF Bulanan</h6></li>
                <li>
                    @if($rekapPerPegawai->count() > 0)
                    <a href="{{ route('admin.presensi.cetakPDFBulanan', ['bulan' => $bulan, 'tahun' => $tahun, 'jabatan_id' => $jabatanId]) }}" 
                       class="dropdown-item" target="_blank">
                        <i class="fas fa-file-pdf me-1"></i>
                        Semua Pegawai ({{ \Carbon\Carbon::create()->month($bulan)->isoFormat('MMMM') }} {{ $tahun }})
                    </a>
                    @else
                    <a class="dropdown-item disabled" href="#">
                        <i class="fas fa-file-pdf me-1"></i>
                        Tidak Ada Data
                    </a>
                    @endif
                </li>
                <li><hr class="dropdown-divider"></li>
                <li><h6 class="dropdown-header">Cetak Per Pegawai</h6></li>
                @if($rekapPerPegawai->count() > 0)
                    @foreach($rekapPerPegawai as $rekap)
                    <li>
                        <a href="{{ route('admin.presensi.cetakPDFPerPegawai', [
                            'pegawai_id' => $rekap['pegawai']->no_id_card,
                            'bulan'      => $bulan,
                            'tahun'      => $tahun
                        ]) }}" 
                        class="dropdown-item" target="_blank">
                            <i class="fas fa-user me-1"></i>
                            {{ $rekap['pegawai']->nama_pegawai }}
                        </a>
                    </li>
                    @endforeach
                @else
                <li>
                    <a class="dropdown-item disabled" href="#">
                        <i class="fas fa-info-circle me-1"></i>
                        Tidak ada pegawai
                    </a>
                </li>
                @endif
            </ul>
        </div>
        <a href="{{ route('admin.presensi.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle me-2"></i>
    {!! session('success') !!}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fas fa-times-circle me-2"></i>
    {!! session('error') !!}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card mb-4">
    <div class="card-header">
        <h4 class="mb-0"><i class="fas fa-filter me-2"></i>Filter Rekap</h4>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.presensi.rekap') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Bulan</label>
                <select name="bulan" class="form-select" required>
                    <option value="">-- Pilih Bulan --</option>
                    @for($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($i)->isoFormat('MMMM') }}
                    </option>
                    @endfor
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Tahun</label>
                <select name="tahun" class="form-select" required>
                    <option value="">-- Pilih Tahun --</option>
                    @for($y = now()->year - 2; $y <= now()->year + 1; $y++)
                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>
                        {{ $y }}
                    </option>
                    @endfor
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Pegawai (Opsional)</label>
                <select name="pegawai_id" class="form-select">
                    <option value="">-- Semua Pegawai --</option>
                    @foreach($pegawais as $pegawai)
                    <option value="{{ $pegawai->no_id_card }}" 
                            {{ $pegawaiId == $pegawai->no_id_card ? 'selected' : '' }}>
                        {{ $pegawai->no_id_card }} - {{ $pegawai->nama_pegawai }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Jabatan (Opsional)</label>
                <select name="jabatan_id" class="form-select">
                    <option value="">-- Semua Jabatan --</option>
                    @foreach($jabatans as $jabatan)
                    <option value="{{ $jabatan->id }}" 
                            {{ $jabatanId == $jabatan->id ? 'selected' : '' }}>
                        {{ $jabatan->nama_jabatan }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-info flex-fill">
                    <i class="fas fa-search me-1"></i>Tampilkan
                </button>
                <a href="{{ route('admin.presensi.rekap') }}" class="btn btn-secondary">
                    <i class="fas fa-sync"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-2">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="card-subtitle mb-2 text-muted">Total Presensi</h6>
                <h2 class="card-title text-primary mb-0">{{ $stats['total_presensi'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="card-subtitle mb-2 text-muted">Hadir</h6>
                <h2 class="card-title text-success mb-0">{{ $stats['hadir'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="card-subtitle mb-2 text-muted">Terlambat</h6>
                <h2 class="card-title text-warning mb-0">{{ $stats['terlambat'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="card-subtitle mb-2 text-muted">Izin</h6>
                <h2 class="card-title text-info mb-0">{{ $stats['izin'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="card-subtitle mb-2 text-muted">Sakit</h6>
                <h2 class="card-title text-secondary mb-0">{{ $stats['sakit'] }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center">
            <div class="card-body">
                <h6 class="card-subtitle mb-2 text-muted">Tanpa Keterangan</h6>
                <h2 class="card-title text-danger mb-0">{{ $stats['tanpa_keterangan'] }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="mb-0">
                <i class="fas fa-users me-2"></i>Rekap Per Pegawai - 
                {{ \Carbon\Carbon::create()->month($bulan)->isoFormat('MMMM') }} {{ $tahun }}
            </h4>
            <span class="badge bg-secondary">
                Total: {{ $rekapPerPegawai->count() }} Pegawai
            </span>
        </div>
    </div>
    <div class="card-body">
        @if($rekapPerPegawai->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th width="5%" class="text-center align-middle" rowspan="2" style="border: 1px solid #dee2e6;">No</th>
                        <th width="10%" class="text-center align-middle" rowspan="2" style="border: 1px solid #dee2e6;">No ID Card</th>
                        <th width="20%" class="text-center align-middle" rowspan="2" style="border: 1px solid #dee2e6;">Nama Pegawai</th>
                        <th width="15%" class="text-center align-middle" rowspan="2" style="border: 1px solid #dee2e6;">Jabatan</th>
                        <th width="40%" class="text-center align-middle" colspan="5" style="border: 1px solid #dee2e6;">Status Kehadiran</th>
                        <th width="10%" class="text-center align-middle" rowspan="2" style="border: 1px solid #dee2e6;">Total Hari</th>
                    </tr>
                    <tr>
                        <th class="text-center" width="8%" style="border: 1px solid #dee2e6;">Hadir</th>
                        <th class="text-center" width="8%" style="border: 1px solid #dee2e6;">Terlambat</th>
                        <th class="text-center" width="8%" style="border: 1px solid #dee2e6;">Izin</th>
                        <th class="text-center" width="8%" style="border: 1px solid #dee2e6;">Sakit</th>
                        <th class="text-center" width="8%" style="border: 1px solid #dee2e6;">Tanpa Ket.</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rekapPerPegawai as $index => $rekap)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $rekap['pegawai']->no_id_card }}</td>
                        <td><strong>{{ $rekap['pegawai']->nama_pegawai }}</strong></td>
                        <td>{{ $rekap['pegawai']->jabatan->nama_jabatan ?? '-' }}</td>
                        <td class="text-center">{{ $rekap['hadir'] }}</td>
                        <td class="text-center">{{ $rekap['terlambat'] }}</td>
                        <td class="text-center">{{ $rekap['izin'] }}</td>
                        <td class="text-center">{{ $rekap['sakit'] }}</td>
                        <td class="text-center">{{ $rekap['tanpa_keterangan'] }}</td>
                        <td class="text-center">{{ $rekap['total'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="alert alert-info text-center mb-0">
            <i class="fas fa-info-circle me-2"></i>
            Belum ada data rekap untuk 
            <strong>{{ \Carbon\Carbon::create()->month($bulan)->isoFormat('MMMM') }} {{ $tahun }}</strong>
        </div>
        @endif
    </div>
</div>
@endsection