@extends('layouts.app_pegawai')

@section('title', 'Jadwal Kerja')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">
                <i class="fas fa-calendar-alt me-2"></i>
                Jadwal 
            </h2>
            <small class="text-muted">
                Menampilkan seluruh jadwal pegawai dengan jabatan yang sama
            </small>
        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- FILTER --}}
    <div class="card shadow-sm mb-3">
        <div class="card-body">

            <form method="GET" action="{{ route('pegawai.jadwal.index') }}">
                <div class="row g-3 align-items-end">

                    {{-- BULAN --}}
                    <div class="col-md-4">
                        <label class="form-label">Bulan</label>
                        <select name="bulan" class="form-select">

                            @foreach($bulanList as $key => $nama)
                                <option value="{{ $key }}"
                                    {{ $bulan == $key ? 'selected' : '' }}>
                                    {{ $nama }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- TAHUN --}}
                    <div class="col-md-4">
                        <label class="form-label">Tahun</label>
                        <select name="tahun" class="form-select">

                            @foreach($tahunList as $thn)
                                <option value="{{ $thn }}"
                                    {{ $tahun == $thn ? 'selected' : '' }}>
                                    {{ $thn }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- BUTTON --}}
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-filter me-2"></i>
                            Filter
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- TABLE --}}
    <div class="card shadow-sm">

        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">
                📋 Jadwal Bulan
                {{ \Carbon\Carbon::create()->month($bulan)->locale('id')->translatedFormat('F') }}
                {{ $tahun }}
            </h5>
        </div>

        <div class="card-body p-0">

            @if($jadwalByKelompok->isEmpty())

                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">
                        Tidak ada jadwal pada periode ini
                    </p>
                </div>

            @else

                <div class="table-responsive">

                    <table class="table table-bordered table-sm mb-0"
                        style="font-size: 12px;">

                        <thead style="background: #198754; color: white;">

                            <tr>
                                <th rowspan="2"
                                    class="align-middle text-center"
                                    style="min-width: 180px;">
                                    Nama
                                </th>

                                <th rowspan="2"
                                    class="align-middle text-center"
                                    style="min-width: 100px;">
                                    Jabatan
                                </th>

                                <th colspan="{{ $jumlahHari }}"
                                    class="text-center">
                                    Tanggal
                                </th>
                            </tr>

                            <tr>

                                @for($hari = 1; $hari <= $jumlahHari; $hari++)

                                    <th class="text-center"
                                        style="min-width: 35px; padding: 2px;">
                                        {{ $hari }}
                                    </th>

                                @endfor

                            </tr>

                        </thead>

                        <tbody>

                            @foreach($jadwalByKelompok as $kelompokId => $jadwalKelompok)

                                @php
                                    $jadwalByPegawai = $jadwalKelompok
                                        ->groupBy('pegawai_no_id_card');

                                    if ($kelompokId) {
                                        $kelompokNama =
                                            $jadwalKelompok->first()
                                            ->kelompokShift
                                            ->nama_kelompok ?? 'Tanpa Kelompok';
                                    } else {
                                        $kelompokNama = '(NON SHIFT)';
                                    }
                                @endphp

                                {{-- HEADER KELOMPOK --}}
                                <tr style="background: #e9ecef;">

                                    <td colspan="{{ $jumlahHari + 2 }}">
                                        <i class="fas fa-users me-2"></i>
                                        <strong>{{ $kelompokNama }}</strong>
                                    </td>

                                </tr>

                                {{-- LOOP PEGAWAI --}}
                                @foreach($jadwalByPegawai as $pegawaiId => $jadwalPegawai)

                                    @php
                                        $pegawaiItem =
                                            $jadwalPegawai->first()->pegawai;

                                        $jabatanPegawai =
                                            $pegawaiItem->jabatan->nama_jabatan ?? '-';

                                        $jadwalPerTanggal = [];

                                        foreach($jadwalPegawai as $j) {
                                            $jadwalPerTanggal[$j->tanggal->day] = $j;
                                        }
                                    @endphp

                                    <tr>

                                        {{-- NAMA --}}
                                        <td style="padding: 8px; font-size: 13px;">
                                            <strong>
                                                {{ $pegawaiItem->nama_pegawai }}
                                            </strong>
                                        </td>

                                        {{-- JABATAN --}}
                                        <td class="text-center"
                                            style="padding: 8px;">
                                            {{ $jabatanPegawai }}
                                        </td>

                                        {{-- LOOP HARI --}}
                                        @for($hari = 1; $hari <= $jumlahHari; $hari++)

                                            @php
                                                $jadwalHariIni =
                                                    $jadwalPerTanggal[$hari] ?? null;

                                                $kodeShift =
                                                    $jadwalHariIni
                                                    ? $jadwalHariIni->jenisShift->kode_shift
                                                    : '-';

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
                                                style="
                                                    background: {{ $bgColor }};
                                                    color: {{ $textColor }};
                                                    padding: 6px;
                                                    font-weight: bold;
                                                    font-size: 13px;
                                                "
                                                title="{{ $jadwalHariIni ? $jadwalHariIni->jenisShift->nama_shift : '-' }}">

                                                {{ $kodeShift }}

                                            </td>

                                        @endfor

                                    </tr>

                                @endforeach

                            @endforeach

                        </tbody>

                    </table>

                </div>

                {{-- LEGENDA --}}
                <div class="card-footer bg-light">

                    <h6><strong>Keterangan:</strong></h6>

                    <span class="badge bg-success me-1">P</span> Pagi

                    <span class="badge bg-warning text-dark ms-3 me-1">S</span> Siang

                    <span class="badge bg-dark ms-3 me-1">M</span> Malam

                    <span class="badge bg-danger ms-3 me-1">L</span> Libur

                    <span class="badge bg-info ms-3 me-1">H</span> Hadir

                    <span class="badge ms-3 me-1"
                        style="background:#6f42c1;">
                        PS
                    </span>
                    Pagi Siang

                    <span class="badge ms-3 me-1"
                        style="background:#fd7e14;">
                        SM
                    </span>
                    Siang Malam

                </div>

            @endif

        </div>

    </div>

</div>

@endsection