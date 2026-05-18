@extends('layouts.app_pegawai')

@section('title', 'Log Presensi & Absensi')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">
        <i class="fas fa-clipboard-check me-2"></i>
        Log Presensi & Absensi
    </h2>
</div>

{{-- FILTER --}}
<div class="card mb-4 shadow-sm">
    <div class="card-body">
        <form method="GET" action="{{ route('pegawai.presensi.riwayat') }}">
            <div class="row g-3">

                {{-- FILTER TANGGAL --}}
                <div class="col-md-4">
                    <label class="form-label">Tanggal</label>
                    <input type="date"
                           name="tanggal"
                           class="form-control"
                           value="{{ request('tanggal') }}"
                           onchange="this.form.submit()">
                </div>

                {{-- FILTER BULAN --}}
                <div class="col-md-3">
                    <label class="form-label">Bulan</label>

                    <select name="bulan"
                            class="form-select"
                            onchange="this.form.submit()">

                        <option value="">-- Semua Bulan --</option>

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

                {{-- FILTER TAHUN --}}
                <div class="col-md-3">
                    <label class="form-label">Tahun</label>

                    <select name="tahun"
                            class="form-select"
                            onchange="this.form.submit()">

                        <option value="">-- Semua Tahun --</option>

                        @for($i = now()->year; $i >= now()->year - 5; $i--)
                        <option value="{{ $i }}"
                            {{ request('tahun') == $i ? 'selected' : '' }}>
                            {{ $i }}
                        </option>
                        @endfor

                    </select>
                </div>

                {{-- RESET --}}
                <div class="col-md-2 d-flex align-items-end">
                    <a href="{{ route('pegawai.presensi.riwayat') }}"
                       class="btn btn-secondary w-100">
                        <i class="fas fa-sync me-1"></i> Reset
                    </a>
                </div>

            </div>
        </form>
    </div>
</div>

{{-- TABEL --}}
<div class="card shadow-sm">
    <div class="card-body">

        @if($presensi->count() > 0)

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">

                <thead class="table-dark">
                    <tr>
                        <th width="5%"
                            class="text-center align-middle border border-white"
                            rowspan="2">
                            No
                        </th>

                        <th width="13%"
                            class="text-center align-middle border border-white"
                            rowspan="2">
                            Tanggal & Hari
                        </th>

                        <th width="18%"
                            class="text-center align-middle border border-white"
                            rowspan="2">
                            Shift
                        </th>

                        <th width="36%"
                            class="text-center align-middle border border-white"
                            colspan="4">
                            Status Presensi & Absensi
                        </th>

                        <th width="18%"
                            class="text-center align-middle border border-white"
                            rowspan="2">
                            Keterangan
                        </th>
                    </tr>

                    <tr>
                        <th class="text-center border border-white">
                            Jam Masuk
                        </th>

                        <th class="text-center border border-white">
                            Jam Pulang
                        </th>

                        <th class="text-center border border-white">
                            Durasi
                        </th>

                        <th class="text-center border border-white">
                            Status
                        </th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($presensi as $index => $item)

                    <tr>

                        {{-- NO --}}
                        <td class="text-center">
                            {{ $index + 1 }}
                        </td>

                        {{-- TANGGAL --}}
                        <td class="text-center">
                            <div class="fw-semibold">
                                {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                            </div>

                            <small class="text-muted">
                                {{ \Carbon\Carbon::parse($item->tanggal)->locale('id')->isoFormat('dddd') }}
                            </small>
                        </td>

                        {{-- SHIFT --}}
                        <td>
                            <div class="fw-semibold">
                                {{ $item->jadwal->jenisShift->nama_shift ?? 'Non Shift' }}
                            </div>

                            @if($item->jadwal && $item->jadwal->jenisShift)
                            <small class="text-muted">
                                <i class="fas fa-clock me-1"></i>
                                {{ \Carbon\Carbon::parse($item->jadwal->jenisShift->jam_mulai)->format('H:i') }}
                                -
                                {{ \Carbon\Carbon::parse($item->jadwal->jenisShift->jam_selesai)->format('H:i') }}
                            </small>
                            @endif
                        </td>

                        {{-- JAM MASUK --}}
                        <td class="text-center">
                            @if($item->jam_masuk)
                                <span class="badge bg-success">
                                    {{ \Carbon\Carbon::parse($item->jam_masuk)->format('H:i') }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        {{-- JAM PULANG --}}
                        <td class="text-center">
                            @if($item->jam_pulang)
                                <span class="badge bg-danger">
                                    {{ \Carbon\Carbon::parse($item->jam_pulang)->format('H:i') }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        {{-- DURASI --}}
                        <td class="text-center">
                            @if($item->durasi_kerja_format)
                                <span class="badge bg-primary">
                                    {{ $item->durasi_kerja_format }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        {{-- STATUS --}}
                        <td class="text-center">
                            {!! $item->status_badge !!}
                        </td>

                        {{-- KETERANGAN --}}
                        <td>
                            @if($item->keterangan)
                                <small>
                                    {{ $item->keterangan }}
                                </small>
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
            Tidak ada data presensi
        </div>

        @endif

    </div>
</div>

@endsection