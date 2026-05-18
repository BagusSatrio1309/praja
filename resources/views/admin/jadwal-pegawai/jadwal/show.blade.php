{{-- File: resources/views/admin/jadwal-pegawai/jadwal/show.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    {{-- HEADER --}}
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="font-weight-bold">👤 Jadwal Pegawai</h2>
            <p class="text-muted">Detail jadwal shift pegawai per bulan</p>
        </div>
    </div>

    <div class="row">
        {{-- INFO PEGAWAI --}}
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">📋 Informasi Pegawai</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <img src="{{ $pegawai->photo_url }}" 
                             alt="{{ $pegawai->nama_pegawai }}" 
                             class="rounded-circle" 
                             style="width: 100px; height: 100px; object-fit: cover;">
                    </div>

                    <table class="table table-sm table-borderless">
                        <tr>
                            <td class="text-muted" width="40%">Nama:</td>
                            <td class="font-weight-bold">{{ $pegawai->nama_pegawai }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">No ID:</td>
                            <td><code>{{ $pegawai->no_id_card }}</code></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Jabatan:</td>
                            <td>
                                <span class="badge badge-secondary">
                                    {{ $pegawai->jabatan->nama_jabatan ?? '-' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Status:</td>
                            <td>
                                <span class="badge badge-info">
                                    {{ $pegawai->status_pekerja_text }}
                                </span>
                            </td>
                        </tr>
                    </table>

                    <hr>

                    {{-- Filter Bulan --}}
                    <form action="{{ route('admin.jadwal.show', $pegawai->no_id_card) }}" method="GET">
                        <div class="form-group">
                            <label for="bulan">Pilih Periode:</label>
                            <div class="row">
                                <div class="col-7">
                                    <select class="form-control form-control-sm" id="bulan" name="bulan" onchange="this.form.submit()">
                                        @for($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                                        </option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="col-5">
                                    <select class="form-control form-control-sm" name="tahun" onchange="this.form.submit()">
                                        @for($i = now()->year - 1; $i <= now()->year + 1; $i++)
                                        <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>
                                            {{ $i }}
                                        </option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                        </div>
                    </form>

                    <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary btn-block mt-3">
                        <i class="fa fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

            {{-- STATISTIK --}}
            <div class="card shadow-sm mt-3">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0">📊 Statistik Bulan Ini</h6>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted">Total Hari Kerja:</td>
                            <td class="font-weight-bold text-right">
                                <span class="badge badge-primary">
                                    {{ $statistik['total_hari_kerja'] ?? 0 }} Hari
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Total Hari Libur:</td>
                            <td class="font-weight-bold text-right">
                                <span class="badge badge-info">
                                    {{ $statistik['total_hari_libur'] ?? 0 }} Hari
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Total Jam Kerja:</td>
                            <td class="font-weight-bold text-right">
                                <span class="badge badge-success">
                                    {{ $statistik['total_jam_kerja'] ?? 0 }} Jam
                                </span>
                            </td>
                        </tr>
                    </table>

                    <hr>

                    <h6 class="font-weight-bold small">Detail per Shift:</h6>
                    @if(isset($statistik['per_shift']))
                        @foreach($statistik['per_shift'] as $shiftNama => $jumlah)
                        <div class="d-flex justify-content-between mb-2">
                            <small>{{ $shiftNama }}:</small>
                            <span class="badge badge-secondary">{{ $jumlah }} hari</span>
                        </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        {{-- KALENDER JADWAL --}}
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        📅 Jadwal Bulan {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }}
                    </h5>
                </div>
                <div class="card-body">
                    @if($jadwal->count() > 0)
                        {{-- TABEL JADWAL --}}
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="thead-dark">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th width="15%">Tanggal</th>
                                        <th width="12%">Hari</th>
                                        <th width="20%">Shift</th>
                                        <th width="15%">Jam Kerja</th>
                                        <th width="10%">Durasi</th>
                                        <th width="18%">Catatan</th>
                                        <th width="5%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($jadwal as $index => $item)
                                    <tr class="{{ $item->tanggal->isToday() ? 'table-warning' : '' }}">
                                        {{-- Nomor --}}
                                        <td>{{ $index + 1 }}</td>
                                        
                                        {{-- Tanggal --}}
                                        <td>
                                            <strong>{{ $item->tanggal->format('d/m/Y') }}</strong>
                                            @if($item->tanggal->isToday())
                                                <br><small class="badge badge-warning">Hari Ini</small>
                                            @endif
                                        </td>
                                        
                                        {{-- Hari --}}
                                        <td>{{ $item->nama_hari }}</td>
                                        
                                        {{-- Shift --}}
                                        <td>
                                            @if($item->jenisShift->kode_shift == 'L')
                                                <span class="badge badge-info badge-lg">
                                                    {{ $item->jenisShift->nama_shift }}
                                                </span>
                                            @else
                                                <span class="badge badge-success badge-lg">
                                                    {{ $item->jenisShift->nama_shift }}
                                                </span>
                                            @endif
                                        </td>
                                        
                                        {{-- Jam Kerja --}}
                                        <td>
                                            @if($item->jenisShift->jam_mulai && $item->jenisShift->jam_selesai)
                                                <small>
                                                    {{ \Carbon\Carbon::parse($item->jenisShift->jam_mulai)->format('H:i') }} - 
                                                    {{ \Carbon\Carbon::parse($item->jenisShift->jam_selesai)->format('H:i') }}
                                                </small>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        
                                        {{-- Durasi --}}
                                        <td>
                                            <span class="badge badge-primary">
                                                {{ $item->jenisShift->durasi_jam ?? 0 }} Jam
                                            </span>
                                        </td>
                                        
                                        {{-- Catatan --}}
                                        <td>
                                            <small class="text-muted">
                                                @if($item->dibuat_manual)
                                                    <span class="badge badge-warning">Manual</span>
                                                @endif
                                                {{ $item->catatan ?? '-' }}
                                            </small>
                                        </td>
                                        
                                        {{-- Aksi --}}
                                        <td>
                                            <a href="{{ route('admin.jadwal.edit', $item->id) }}" 
                                               class="btn btn-sm btn-warning" 
                                               title="Edit">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- TOMBOL CETAK --}}
                        <div class="mt-3">
                            <button class="btn btn-success" onclick="window.print()">
                                <i class="fa fa-print"></i> Cetak Jadwal
                            </button>
                            <a href="{{ route('admin.jadwal.index', ['bulan' => $bulan, 'tahun' => $tahun, 'pegawai_id' => $pegawai->no_id_card]) }}" 
                               class="btn btn-primary">
                                <i class="fa fa-list"></i> Lihat di Jadwal Bulanan
                            </a>
                        </div>
                    @else
                        {{-- TIDAK ADA JADWAL --}}
                        <div class="text-center py-5">
                            <i class="fa fa-calendar-times fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">Belum Ada Jadwal</h5>
                            <p class="text-muted">
                                Jadwal untuk bulan {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }} 
                                belum di-generate.
                            </p>
                            <a href="{{ route('admin.jadwal.generate') }}" class="btn btn-primary">
                                <i class="fa fa-cogs"></i> Generate Jadwal
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            {{-- INFO KELOMPOK --}}
            @if($pegawai->kelompokShiftAktif())
            <div class="card shadow-sm mt-3 bg-light">
                <div class="card-body">
                    <h6 class="font-weight-bold mb-3">👥 Kelompok Shift Aktif</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-2">
                                <strong>Kelompok:</strong><br>
                                {{ $pegawai->kelompokShiftAktif()->kelompokShift->nama_kelompok ?? '-' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2">
                                <strong>Pola Shift:</strong><br>
                                {{ $pegawai->kelompokShiftAktif()->kelompokShift->polaShift->nama_pola ?? '-' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-0">
                                <strong>Tanggal Mulai:</strong><br>
                                {{ $pegawai->kelompokShiftAktif()->tanggal_mulai->format('d/m/Y') }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-0">
                                <strong>Offset Hari:</strong><br>
                                Hari {{ $pegawai->kelompokShiftAktif()->kelompokShift->hari_offset ?? 0 }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- STYLE UNTUK PRINT --}}
<style>
@media print {
    .btn, .card-header, .form-group, .navbar, .sidebar {
        display: none !important;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
}
</style>
@endsection