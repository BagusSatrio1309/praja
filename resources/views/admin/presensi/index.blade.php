@extends('layouts.app')

@section('title', 'Presensi Hari Ini')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-clipboard-check me-2"></i>Log Presensi & Absensi</h2>
    <div>
{{-- Tombol Export Harian (PDF & Excel dalam satu dropdown) --}}
<div class="btn-group me-2">
    <button type="button" class="btn btn-secondary dropdown-toggle" data-bs-toggle="dropdown">
        <i class="fas fa-file-export me-1"></i>Export Harian
    </button>
    <ul class="dropdown-menu dropdown-menu-end p-2" style="min-width: 260px;">
        
        {{-- Export Hari Ini --}}
        <li class="dropdown-header fw-bold">Export Hari Ini</li>

        <li>
            <a href="{{ route('admin.presensi.exportHarian', ['tanggal' => Carbon\Carbon::today()->toDateString()]) }}"
               target="_blank" 
               class="dropdown-item">
                <i class="fas fa-file-pdf text-danger me-2"></i>
                PDF Hari Ini ({{ Carbon\Carbon::today()->format('d/m/Y') }})
            </a>
        </li>

        <li>
            <a href="{{ route('admin.presensi.exportExcelHarian', ['tanggal' => Carbon\Carbon::today()->toDateString()]) }}"
               class="dropdown-item">
                <i class="fas fa-file-excel text-success me-2"></i>
                Excel Hari Ini ({{ Carbon\Carbon::today()->format('d/m/Y') }})
            </a>
        </li>

        <li><hr class="dropdown-divider"></li>

        {{-- Export Pilih Tanggal --}}
        <li class="dropdown-header fw-bold">Pilih Tanggal Lain</li>
        <li class="px-3 py-2">
            <form action="{{ route('admin.presensi.exportHarian') }}" method="GET" target="_blank">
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

            <form action="{{ route('admin.presensi.exportExcelHarian') }}" method="GET">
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
<div class="btn-group me-2">
    <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown">
        <i class="fas fa-calendar-alt me-1"></i>Export Bulanan
    </button>
    <ul class="dropdown-menu dropdown-menu-end p-2" style="min-width: 280px;">
        <li class="dropdown-header fw-bold">Export Bulanan (Semua Pegawai)</li>

        <li class="px-3 py-2">
            <form action="{{ route('admin.presensi.cetakPDFBulanan') }}" method="GET" target="_blank" id="formPDFBulanan">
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

            <form action="{{ route('admin.presensi.exportExcelBulanan') }}" method="GET">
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
        {{-- Export Per Pegawai PDF --}}
        <li class="dropdown-header fw-bold">Export Per Pegawai</li>
        <li class="px-3 py-2">
            <form action="{{ route('admin.presensi.cetakPDFPerPegawai') }}" method="GET" target="_blank">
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

        {{-- Export Per Pegawai Excel --}}
        <li class="px-3 py-2">
            <form action="{{ route('admin.presensi.exportExcelPerPegawai') }}" method="GET">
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

@if(session('warning'))
<div class="alert alert-warning alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-triangle me-2"></i>
    {!! session('warning') !!}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.presensi.index') }}" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Tanggal</label>
                <input type="date" 
                       name="tanggal" 
                       class="form-control" 
                       value="{{ $tanggal }}" 
                       onchange="this.form.submit()">
            </div>
            <div class="col-md-4"> 
                <label class="form-label">Filter Jabatan</label>
                <select name="jabatan_id" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Semua Jabatan --</option>
                    @foreach($jabatans as $jabatan)
                    <option value="{{ $jabatan->id }}" 
                            {{ request('jabatan_id') == $jabatan->id ? 'selected' : '' }}>
                        {{ $jabatan->nama_jabatan }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <a href="{{ route('admin.presensi.index') }}" class="btn btn-secondary">
                    <i class="fas fa-sync me-2"></i>Reset
                </a>
            </div> 
        </form>
    </div>
</div>

<div class="card">
    {{-- <div class="card-header">
        <h4 class="mb-0"><i class="fas fa-list me-2"></i>{{ \Carbon\Carbon::parse($tanggal)->isoFormat('dddd, D MMMM YYYY') }}</h4>
    </div> --}}
    <div class="card-body">
        @if($dataPresensi->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th width="3%" class="text-center align-middle" rowspan="2" style="border: 1px solid #dee2e6;">No</th>
                        <th width="10%" class="text-center align-middle" rowspan="2" style="border: 1px solid #dee2e6;">No ID Card</th>
                        <th width="15%" class="text-center align-middle" rowspan="2" style="border: 1px solid #dee2e6;">Nama Pegawai</th>
                        <th width="12%" class="text-center align-middle" rowspan="2" style="border: 1px solid #dee2e6;">Jabatan</th>
                        <th width="10%" class="text-center align-middle" rowspan="2" style="border: 1px solid #dee2e6;">Jenis Shift</th>
                        <th width="32%" class="text-center align-middle" colspan="4" style="border: 1px solid #dee2e6;">Status Presensi & Absensi</th>
                        <th width="18%" class="text-center align-middle" rowspan="2" style="border: 1px solid #dee2e6;">Keterangan</th>
                    </tr>
                    <tr>
                        <th class="text-center" width="8%" style="border: 1px solid #dee2e6;">Jam Masuk</th>
                        <th class="text-center" width="8%" style="border: 1px solid #dee2e6;">Jam Pulang</th>
                        <th class="text-center" width="8%" style="border: 1px solid #dee2e6;">Durasi</th>
                        <th class="text-center" width="8%" style="border: 1px solid #dee2e6;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dataPresensi as $index => $data)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $data->pegawai->no_id_card }}</td>
                        <td><strong>{{ $data->pegawai->nama_pegawai }}</strong></td>
                        <td>{{ $data->pegawai->jabatan->nama_jabatan ?? '-' }}</td>
                        <td class="text-center">
                            @if($data->status_pekerja == 'shift')
                            <span>{{ $data->jadwal->jenisShift->nama_shift ?? 'Shift' }}</span>
                            @else
                            <span>Non Shift</span>
                            @endif
                        </td>
                        
                        {{-- Jam Masuk --}}
                        <td class="text-center">
                            @if($data->is_libur)
                            <span class="text-muted">-</span>
                            @elseif($data->presensi && $data->presensi->jam_masuk)
                            <span>
                                {{ \Carbon\Carbon::parse($data->presensi->jam_masuk)->format('H:i') }}
                            </span>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>

                        {{-- Jam Pulang --}}
                        <td class="text-center">
                            @if($data->is_libur)
                            <span class="text-muted">-</span>
                            @elseif($data->presensi && $data->presensi->jam_pulang)
                            <span>
                                {{ \Carbon\Carbon::parse($data->presensi->jam_pulang)->format('H:i') }}
                            </span>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>

                        {{-- Durasi Kerja --}}
                        <td class="text-center">
                            @if($data->is_libur)
                            <span class="text-muted">-</span>
                            @elseif($data->presensi && $data->presensi->jam_masuk && $data->presensi->jam_pulang)
                                @php
                                    $jamMasuk = \Carbon\Carbon::parse($data->presensi->jam_masuk);
                                    $jamPulang = \Carbon\Carbon::parse($data->presensi->jam_pulang);
                                    
                                    // Jika jam pulang lebih kecil dari jam masuk, berarti melewati tengah malam
                                    if ($jamPulang->lessThan($jamMasuk)) {
                                        $jamPulang->addDay();
                                    }
                                    
                                    $durasiMenit = $jamMasuk->diffInMinutes($jamPulang);
                                    $jam = floor($durasiMenit / 60);
                                    $menit = $durasiMenit % 60;
                                    $durasi = "{$jam}j {$menit}m";
                                @endphp
                                <span>{{ $durasi }}</span>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>

                        {{-- Status Kehadiran --}}
                        <td class="text-center">
                            @if($data->is_libur)
                            <span class="badge bg-dark">Libur</span>
                            @elseif($data->presensi)
                                @if($data->presensi->status_kehadiran == 'hadir')
                                <span class="badge bg-success">Hadir</span>
                                @elseif($data->presensi->status_kehadiran == 'terlambat')
                                <span class="badge bg-warning text-dark">Terlambat</span>
                                @elseif($data->presensi->status_kehadiran == 'izin')
                                <span class="badge bg-info">Izin</span>
                                @elseif($data->presensi->status_kehadiran == 'sakit')
                                <span class="badge bg-secondary">Sakit</span>
                                @elseif($data->presensi->status_kehadiran == 'cuti')
                                <span class="badge bg-primary">Cuti</span>
                                @elseif($data->presensi->status_kehadiran == 'dinas')
                                <span class="badge bg-info">Dinas</span>
                                @elseif($data->presensi->status_kehadiran == 'tanpa_keterangan')
                                <span class="badge bg-danger">Tanpa Keterangan</span>
                                @endif
                            @else
                            <span class="badge bg-danger">Belum Presensi</span>
                            @endif
                        </td>

                        {{-- Keterangan --}}
                        <td>
                            @if($data->is_libur)
                            <span class="text-muted fst-italic">Hari Libur</span>
                            @elseif($data->presensi)
                                @if($data->presensi->keterangan)
                                <small class="text-muted">{{ $data->presensi->keterangan }}</small>
                                @elseif($data->presensi->status_kehadiran == 'terlambat' && $data->presensi->jam_masuk)
                                    @php
                                        $jamMulai = \Carbon\Carbon::parse($data->jadwal->jenisShift->jam_mulai);
                                        $jamMasuk = \Carbon\Carbon::parse($data->presensi->jam_masuk);
                                        $menit = $jamMulai->diffInMinutes($jamMasuk);
                                        
                                        if ($menit < 60) {
                                            $ket = "Terlambat {$menit} menit";
                                        } else {
                                            $jam = floor($menit / 60);
                                            $sisaMenit = $menit % 60;
                                            $ket = $sisaMenit > 0 ? "Terlambat {$jam} jam {$sisaMenit} menit" : "Terlambat {$jam} jam";
                                        }
                                    @endphp
                                <small class="text-danger">{{ $ket }}</small>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="alert alert-info text-center mb-0">
            <i class="fas fa-info-circle me-2"></i>
            Tidak ada data pegawai dengan jadwal untuk tanggal {{ \Carbon\Carbon::parse($tanggal)->isoFormat('D MMMM YYYY') }}
        </div>
        @endif
    </div>
</div>
@endsection