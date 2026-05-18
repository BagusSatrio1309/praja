@extends('layouts.app_pegawai')

@section('title', 'Presensi Saya')

@section('content')

{{-- HEADER --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>
        <i class="fas fa-clipboard-check"> </i>
        Presensi Saya
    </h2>

    <a href="{{ route('pegawai.presensi.riwayat') }}" class="btn btn-info">
        <i class="fas fa-history me-2"></i>Log Presensi & Absensi
    </a>
</div>

{{-- ALERT SHIFT BELUM PULANG --}}
@if($presensiKemarinBelumPulang)
<div class="alert alert-warning">
    <div class="d-flex align-items-start">
        <i class="fas fa-exclamation-triangle me-3 mt-1"></i>

        <div>
            <strong>Shift Sebelumnya Belum Presensi Pulang</strong>

            <div class="mt-2">
                Shift:
                <strong>
                    {{ $presensiKemarinBelumPulang->jadwal->jenisShift->nama_shift }}
                </strong>

                ({{ $presensiKemarinBelumPulang->jadwal->jenisShift->jam_mulai }}
                -
                {{ $presensiKemarinBelumPulang->jadwal->jenisShift->jam_selesai }})
            </div>

            <div class="mt-1">
                Tanggal:
                {{ \Carbon\Carbon::parse($presensiKemarinBelumPulang->tanggal)->isoFormat('dddd, D MMMM YYYY') }}
            </div>

            <div class="mt-1">
                Jam Masuk:
                <span class="badge bg-success">
                    {{ \Carbon\Carbon::parse($presensiKemarinBelumPulang->jam_masuk)->format('H:i') }}
                </span>
            </div>
        </div>
    </div>
</div>
@endif


{{-- STATUS PRESENSI --}}
@if($presensiHariIni)
<div class="card mb-3">
    <div class="card-header">
        <strong>
            <i class="fas fa-info-circle me-2"></i>Status Presensi Hari Ini
        </strong>
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-4 mb-3">
                <label class="form-label">
                    Status Kehadiran
                </label>

                <div>
                    {!! $presensiHariIni->status_badge !!}
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">
                    Jam Masuk
                </label>

                <div>
                    @if($presensiHariIni->jam_masuk)
                    <span class="badge bg-success">
                        <i class="fas fa-sign-in-alt me-1"></i>
                        {{ \Carbon\Carbon::parse($presensiHariIni->jam_masuk)->format('H:i') }}
                    </span>
                    @else
                    <span class="text-muted">
                        Belum presensi masuk
                    </span>
                    @endif
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">
                    Jam Pulang
                </label>

                <div>
                    @if($presensiHariIni->jam_pulang)
                    <span class="badge bg-danger">
                        <i class="fas fa-sign-out-alt me-1"></i>
                        {{ \Carbon\Carbon::parse($presensiHariIni->jam_pulang)->format('H:i') }}
                    </span>
                    @else
                    <span class="text-muted">
                        Belum presensi pulang
                    </span>
                    @endif
                </div>
            </div>

        </div>

        @if($presensiHariIni->durasi_kerja_format)
        <div class="mt-2">
            <label class="form-label">
                Durasi Kerja
            </label>

            <div>
                <span class="badge bg-primary">
                    <i class="fas fa-hourglass-half me-1"></i>
                    {{ $presensiHariIni->durasi_kerja_format }}
                </span>
            </div>
        </div>
        @endif

        @if($presensiHariIni->keterangan)
        <div class="alert alert-warning mt-3 mb-0">
            <strong>Keterangan:</strong>
            {{ $presensiHariIni->keterangan }}
        </div>
        @endif

    </div>
</div>
@endif

@php
    $isLiburHariIni = $jadwalHariIni && in_array($jadwalHariIni->jenisShift->kode_shift, ['L']);
    $adaShiftBelumPulang = $presensiKemarinBelumPulang !== null;
    $bisaPresensi = (!$isLiburHariIni && $jadwalHariIni) || $adaShiftBelumPulang;

    $sudahMasuk = $presensiHariIni && $presensiHariIni->sudahPresensiMasuk();
    $sudahPulang = $presensiHariIni && $presensiHariIni->sudahPresensiPulang();
@endphp

{{-- FORM PRESENSI --}}
@if($bisaPresensi)

<form action="{{ route('pegawai.presensi.store') }}" method="POST">
    @csrf

    <div class="row">

        {{-- PRESENSI MASUK --}}
        <div class="col-md-6 mb-3">
            <div class="card h-100">

                <div class="card-body text-center">

                    <i class="fas fa-sign-in-alt fa-3x text-success mb-3"></i>

                    <h5 class="mb-2">
                        Presensi Masuk
                    </h5>

                    <p class="text-muted small">
                        Lakukan presensi saat mulai bekerja
                    </p>

                    @if($sudahMasuk)

                    <button type="button" class="btn btn-success w-100" disabled>
                        <i class="fas fa-check me-2"></i>
                        Sudah Presensi Masuk
                    </button>

                    @else

                    <button type="submit"
                            name="jenis_presensi"
                            value="masuk"
                            class="btn btn-success w-100">

                        <i class="fas fa-sign-in-alt me-2"></i>
                        Presensi Masuk
                    </button>

                    @endif

                </div>

            </div>
        </div>

        {{-- PRESENSI PULANG --}}
        <div class="col-md-6 mb-3">
            <div class="card h-100">

                <div class="card-body text-center">

                    <i class="fas fa-sign-out-alt fa-3x text-danger mb-3"></i>

                    <h5 class="mb-2">
                        Presensi Pulang
                    </h5>

                    <p class="text-muted small">
                        Lakukan presensi saat selesai bekerja
                    </p>

                    @php
                        $bisaPulang = false;

                        if ($adaShiftBelumPulang) {
                            $bisaPulang = true;
                        } elseif (
                            $presensiHariIni &&
                            $presensiHariIni->sudahPresensiMasuk() &&
                            !$presensiHariIni->sudahPresensiPulang()
                        ) {
                            $bisaPulang = true;
                        }
                    @endphp

                    @if($sudahPulang)

                    <button type="button" class="btn btn-danger w-100" disabled>
                        <i class="fas fa-check me-2"></i>
                        Sudah Presensi Pulang
                    </button>

                    @elseif($bisaPulang)

                    <button type="submit"
                            name="jenis_presensi"
                            value="pulang"
                            class="btn btn-danger w-100">

                        <i class="fas fa-sign-out-alt me-2"></i>
                        Presensi Pulang
                    </button>

                    @else

                    <button type="button" class="btn btn-secondary w-100" disabled>
                        <i class="fas fa-lock me-2"></i>
                        Belum Bisa Presensi Pulang
                    </button>

                    @endif

                </div>

            </div>
        </div>

    </div>
</form>

{{-- LIBUR --}}
@elseif($isLiburHariIni)

<div class="card">
    <div class="card-body text-center py-5">

        <i class="fas fa-umbrella-beach fa-3x text-warning mb-3"></i>

        <h4>
            Anda Sedang Libur Hari Ini
        </h4>

        <p class="text-muted mb-0">
            Nikmati hari libur Anda
        </p>

    </div>
</div>

{{-- TIDAK ADA JADWAL --}}
@else

<div class="card">
    <div class="card-body text-center py-5">

        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>

        <h4>
            Tidak Ada Jadwal Hari Ini
        </h4>

        <p class="text-muted mb-0">
            Hubungi admin jika ada pertanyaan
        </p>

    </div>
</div>

@endif

@endsection