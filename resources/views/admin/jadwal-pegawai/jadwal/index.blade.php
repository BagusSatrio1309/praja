{{-- File: resources/views/admin/jadwal-pegawai/jadwal/index.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="font-weight-bold"><i class="fas fa-calendar-alt me-2"></i>Jadwal Pegawai</h2>
        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i><strong>Berhasil!</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i><strong>Gagal!</strong> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div> 
    @endif

    @if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i><strong>Perhatian!</strong> {{ session('warning') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- FILTER & ACTION BUTTONS --}}
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.jadwal.index') }}" method="GET">
                <div class="row g-3 align-items-end">
                    {{-- Filter Bulan --}}
                    <div class="col-md-3">
                        <label for="bulan" class="form-label">Bulan</label>
                        <select class="form-select" id="bulan" name="bulan">
                            @for($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ (request('bulan', now()->month) == $i) ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($i)->locale('id')->translatedFormat('F') }}
                            </option>
                            @endfor
                        </select>
                    </div>

                    {{-- Filter Tahun --}}
                    <div class="col-md-3">
                        <label for="tahun" class="form-label">Tahun</label>
                        <select class="form-select" id="tahun" name="tahun">
                            @for($i = now()->year - 1; $i <= now()->year + 2; $i++)
                            <option value="{{ $i }}" {{ (request('tahun', now()->year) == $i) ? 'selected' : '' }}>
                                {{ $i }}
                            </option>
                            @endfor
                        </select>
                    </div>

                    {{-- Filter Jabatan --}}
                    <div class="col-md-3">
                        <label for="jabatan_id" class="form-label">Jabatan</label>
                        <select class="form-select" id="jabatan_id" name="jabatan_id">
                            <option value="">Semua Jabatan</option>
                            @foreach($jabatans as $jab)
                            <option value="{{ $jab->id }}" {{ request('jabatan_id') == $jab->id ? 'selected' : '' }}>
                                {{ $jab->nama_jabatan }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-success">
                            <i class="fa fa-filter"></i> Filter
                        </button>
                        <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">
                            <i class="fa fa-sync"></i> Reset
                        </a>
                    </div>
                </div>
            </form>

            {{-- Form Cetak PDF (Terpisah dari form filter) --}}
            @if(request('jabatan_id'))
            <div class="row mt-3">
                <div class="col-md-12">
                    <form action="{{ route('admin.jadwal.cetak-pdf') }}" method="POST" target="_blank" class="d-inline">
                        @csrf
                        <input type="hidden" name="jabatan_id" value="{{ request('jabatan_id') }}">
                        <input type="hidden" name="bulan" value="{{ request('bulan', now()->month) }}">
                        <input type="hidden" name="tahun" value="{{ request('tahun', now()->year) }}">
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fa fa-file-pdf"></i> Cetak PDF
                        </button>
                    </form>
                    <form action="{{ route('admin.jadwal.cetak-excel') }}" method="POST" class="d-inline">
                        @csrf
                        <input type="hidden" name="jabatan_id" value="{{ request('jabatan_id') }}">
                        <input type="hidden" name="bulan" value="{{ request('bulan') }}">
                        <input type="hidden" name="tahun" value="{{ request('tahun') }}">
                        <button type="submit" class="btn btn-success btn-sm">
                            <i class="fas fa-file-excel"></i> Cetak Excel
                        </button>
                    </form>
                </div>
            </div>
            @else
            <div class="row mt-3">
                <div class="col-md-12">
                    <div class="alert alert-warning mb-0">
                        <i class="fa fa-info-circle"></i> <strong>Pilih jabatan</strong> terlebih dahulu untuk mencetak PDF dan EXCEL
                    </div>
                </div>
            </div>
            @endif
                </div>
            </form>
        </div>
    </div>

    @php
        $bulan = (int) request('bulan', now()->month);
        $tahun = (int) request('tahun', now()->year);
        $jabatan_id = request('jabatan_id');
            
        // Hitung jumlah hari dalam bulan
        $tanggalAwal = \Carbon\Carbon::create($tahun, $bulan, 1);
        $jumlahHari = $tanggalAwal->daysInMonth;
        
        // Group jadwal berdasarkan jabatan dulu, lalu kelompok shift
        $jadwalByJabatan = $jadwal->groupBy(function($item) {
            return $item->pegawai->jabatan_id;
        })->sortKeys();
    @endphp

    {{-- TABEL JADWAL BULANAN --}}
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">
                📋 Jadwal
                @if($jabatan_id)
                    {{ $jabatans->find($jabatan_id)->nama_jabatan ?? '' }}
                @else
                    Semua Jabatan
                @endif
                bulan {{ \Carbon\Carbon::create()->month($bulan)->locale('id')->translatedFormat('F') }} {{ $tahun }}
            </h5>
        </div>
        <div class="card-body p-0">
            @if($jadwalByJabatan->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada jadwal untuk periode ini.</p>
                    <a href="{{ route('admin.jadwal.form-generate') }}" class="btn btn-primary">
                        <i class="fa fa-cogs me-2"></i>Generate Jadwal
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-sm mb-0" style="font-size: 12px;">
                        <thead style="background: #28a745; color: white;">
                            <tr>
                                <th rowspan="2" class="align-middle text-center" style="min-width: 160px;">Nama</th>
                                <th rowspan="2" class="align-middle text-center" style="min-width: 90px;">Jabatan</th>
                                <th colspan="{{ $jumlahHari }}" class="text-center">Tanggal</th>
                            </tr>
                            <tr>
                                @for($hari = 1; $hari <= $jumlahHari; $hari++)
                                <th class="text-center" style="min-width: 35px; padding: 2px;">{{ $hari }}</th>
                                @endfor
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($jadwalByJabatan as $jabatanId => $jadwalPerJabatan)
                                @php
                                    $namaJabatan = $jabatans->find($jabatanId)->nama_jabatan ?? 'Tidak Diketahui';
                                    
                                    // Group by kelompok shift dalam jabatan ini, dan sort
                                    $jadwalByKelompok = $jadwalPerJabatan->groupBy('kelompok_shift_id')->sortKeys();
                                @endphp

                                {{-- Loop kelompok dalam jabatan --}}
                                @foreach($jadwalByKelompok as $kelompokId => $jadwalKelompok)
                                    @php
                                        // Group by pegawai dalam kelompok ini
                                        $jadwalByPegawai = $jadwalKelompok->groupBy('pegawai_no_id_card');
                                        
                                        if ($kelompokId) {
                                            $kelompokNama = $jadwalKelompok->first()->kelompokShift->nama_kelompok ?? 'Tanpa Kelompok';
                                        } else {
                                            $kelompokNama = '(NON-SHIFT)';
                                        }
                                    @endphp

                                    {{-- Header Kelompok --}}
                                    <tr style="background: #e9ecef;">
                                        <td colspan="{{ $jumlahHari + 2 }}">
                                            <i class="fas fa-users"></i> <strong>{{ $kelompokNama }}</strong>
                                        </td>
                                    </tr>

                                    {{-- Loop SEMUA pegawai dalam kelompok --}}
                                    @foreach($jadwalByPegawai as $pegawaiId => $jadwalPegawai)
                                        @php
                                            $pegawai = $jadwalPegawai->first()->pegawai;
                                            $jabatanPegawai = $pegawai->jabatan->nama_jabatan ?? '-';
                                            
                                            // Buat array jadwal per tanggal
                                            $jadwalPerTanggal = [];
                                            foreach($jadwalPegawai as $j) {
                                                $jadwalPerTanggal[$j->tanggal->day] = $j;
                                            }
                                        @endphp
                                        <tr>
                                            {{-- Nama Pegawai --}}
                                            <td style="font-size: 14px; padding: 8px;">
                                                <strong>{{ $pegawai->nama_pegawai }}</strong>
                                            </td>
                                            
                                            {{-- Jabatan --}}
                                            <td class="text-center" style="font-size: 13px; padding: 8px;">
                                                <small>{{ $jabatanPegawai }}</small>
                                            </td>
                                            
                                            {{-- Loop SEMUA hari dalam bulan --}}
                                            @for($hari = 1; $hari <= $jumlahHari; $hari++)
                                                @php
                                                    $jadwalHariIni = $jadwalPerTanggal[$hari] ?? null;
                                                    $kodeShift = $jadwalHariIni ? $jadwalHariIni->jenisShift->kode_shift : '-';
                                                    
                                                    // Tentukan warna berdasarkan kode shift
                                                    $bgColor = '#ffffff';
                                                    $textColor = '#000000';
                                                    
                                                    if ($kodeShift == 'P') {
                                                        $bgColor = '#28a745';
                                                        $textColor = '#ffffff';
                                                    } elseif ($kodeShift == 'S') {
                                                        $bgColor = '#ffc107';
                                                        $textColor = '#000000';
                                                    } elseif ($kodeShift == 'M') {
                                                        $bgColor = '#343a40';
                                                        $textColor = '#ffffff';
                                                    } elseif ($kodeShift == 'L') {
                                                        $bgColor = '#dc3545';
                                                        $textColor = '#ffffff';
                                                    } elseif ($kodeShift == 'H') {
                                                        $bgColor = '#17a2b8';
                                                        $textColor = '#ffffff';
                                                    } elseif ($kodeShift == 'PS') {
                                                        $bgColor = '#6f42c1';
                                                        $textColor = '#ffffff';
                                                    } elseif ($kodeShift == 'SM') {
                                                        $bgColor = '#fd7e14';
                                                        $textColor = '#000000';
                                                    }
                                                @endphp
                                                <td class="text-center" 
                                                    style="background: {{ $bgColor }}; color: {{ $textColor }}; padding: 6px; font-weight: bold; font-size: 13px;"
                                                    title="{{ $jadwalHariIni ? $jadwalHariIni->jenisShift->nama_shift : 'Libur' }}">
                                                    {{ $kodeShift }}
                                                </td>
                                            @endfor
                                        </tr>
                                    @endforeach
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- LEGENDA --}}
               <div class="card-footer bg-light">
                    <h6 class="mb-2"><strong>Keterangan:</strong></h6>
                    <div class="row">
                        <div class="col-md-12">
                            <span class="badge me-2" style="background: #28a745; color: white;">P</span>
                            <small>: Pagi</small>

                            <span class="badge me-2 ms-3" style="background: #ffc107; color: black;">S</span>
                            <small>: Siang</small>

                            <span class="badge me-2 ms-3" style="background: #343a40; color: white;">M</span>
                            <small>: Malam</small>

                            <span class="badge me-2 ms-3" style="background: #dc3545; color: white;">L</span>
                            <small>: Libur</small>

                            <span class="badge me-2 ms-3" style="background: #17a2b8; color: white;">H</span>
                            <small>: Hadir</small>

                            <span class="badge me-2 ms-3" style="background: #6f42c1; color: white;">PS</span>
                            <small>: Pagi Siang</small>

                            <span class="badge me-2 ms-3" style="background: #fd7e14; color: white;">SM</span>
                            <small>: Siang Malam</small>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection