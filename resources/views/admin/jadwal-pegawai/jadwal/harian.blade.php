{{-- File: resources/views/admin/jadwal-pegawai/jadwal/harian.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    {{-- HEADER --}}
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="font-weight-bold">📆 Jadwal Shift Harian</h2>
            <p class="text-muted">Lihat jadwal shift pegawai untuk hari tertentu</p>
        </div>
    </div>

    {{-- FILTER TANGGAL --}}
    <div class="row mb-3">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="{{ route('admin.jadwal.harian') }}" method="GET" class="form-inline">
                        {{-- Filter Tanggal --}}
                        <div class="form-group mr-2 mb-2">
                            <label for="tanggal" class="mr-2">Tanggal:</label>
                            <input type="date" 
                                   class="form-control" 
                                   id="tanggal" 
                                   name="tanggal" 
                                   value="{{ $tanggal }}"
                                   onchange="this.form.submit()">
                        </div>

                        {{-- Filter Jabatan --}}
                        <div class="form-group mr-2 mb-2">
                            <label for="jabatan_id" class="mr-2">Jabatan:</label>
                            <select class="form-control" id="jabatan_id" name="jabatan_id" onchange="this.form.submit()">
                                <option value="">Semua Jabatan</option>
                                @foreach($jabatans as $jab)
                                <option value="{{ $jab->id }}" {{ $jabatan_id == $jab->id ? 'selected' : '' }}>
                                    {{ $jab->nama_jabatan }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Tombol --}}
                        <div class="form-group mb-2">
                            <a href="{{ route('admin.jadwal.harian') }}" class="btn btn-secondary mr-2">
                                <i class="fa fa-sync"></i> Reset
                            </a>
                            <button type="button" class="btn btn-success" onclick="window.print()">
                                <i class="fa fa-print"></i> Cetak
                            </button>
                        </div>
                    </form>

                    <hr>

                    <div class="btn-group">
                        <a href="{{ route('admin.jadwal.index') }}" class="btn btn-info">
                            <i class="fa fa-calendar"></i> Jadwal Bulanan
                        </a>
                        <a href="{{ route('admin.jadwal.generate') }}" class="btn btn-primary">
                            <i class="fa fa-cogs"></i> Generate Jadwal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- INFO HARI INI --}}
    <div class="row mb-3">
        <div class="col-md-12">
            <div class="alert alert-info">
                <h4 class="alert-heading">
                    <i class="fa fa-calendar-day"></i> 
                    {{ \Carbon\Carbon::parse($tanggal)->isoFormat('dddd, D MMMM YYYY') }}
                </h4>
                <p class="mb-0">
                    Total pegawai yang bertugas hari ini: 
                    <strong>{{ $jadwal->count() }} orang</strong>
                </p>
            </div>
        </div>
    </div>

    {{-- TABEL JADWAL HARIAN --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">📋 Daftar Pegawai Bertugas</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="thead-dark">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="15%">No ID</th>
                                    <th width="25%">Nama Pegawai</th>
                                    <th width="15%">Jabatan</th>
                                    <th width="15%">Shift</th>
                                    <th width="10%">Jam Kerja</th>
                                    <th width="15%">Kelompok</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($jadwal as $index => $item)
                                <tr>
                                    {{-- Nomor --}}
                                    <td>{{ $index + 1 }}</td>
                                    
                                    {{-- No ID --}}
                                    <td>
                                        <small class="text-monospace">{{ $item->pegawai_no_id_card }}</small>
                                    </td>
                                    
                                    {{-- Nama Pegawai --}}
                                    <td>
                                        <strong>{{ $item->pegawai->nama_pegawai ?? '-' }}</strong>
                                    </td>
                                    
                                    {{-- Jabatan --}}
                                    <td>
                                        <span class="badge badge-secondary">
                                            {{ $item->pegawai->jabatan->nama_jabatan ?? '-' }}
                                        </span>
                                    </td>
                                    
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
                                    
                                    {{-- Kelompok --}}
                                    <td>
                                        <small>{{ $item->kelompokShift->nama_kelompok ?? '-' }}</small>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fa fa-inbox fa-3x mb-3"></i>
                                            <p>Tidak ada jadwal untuk tanggal ini.</p>
                                            <a href="{{ route('admin.jadwal.generate') }}" class="btn btn-primary">
                                                <i class="fa fa-cogs"></i> Generate Jadwal
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Ringkasan Shift --}}
                    @if($jadwal->count() > 0)
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h6 class="font-weight-bold">📊 Ringkasan Shift Hari Ini:</h6>
                            <div class="row">
                                @php
                                    $shiftCount = $jadwal->groupBy('jenis_shift_id')->map->count();
                                @endphp
                                @foreach($shiftCount as $shiftId => $count)
                                    @php
                                        $shift = $jadwal->where('jenis_shift_id', $shiftId)->first()->jenisShift;
                                    @endphp
                                    <div class="col-md-3 mb-2">
                                        <div class="card {{ $shift->kode_shift == 'L' ? 'bg-info' : 'bg-success' }} text-white">
                                            <div class="card-body text-center">
                                                <h3 class="mb-0">{{ $count }}</h3>
                                                <small>{{ $shift->nama_shift }}</small>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection