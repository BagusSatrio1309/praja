@extends('layouts.app')

@section('title', 'Swap Jadwal Pegawai')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">

        <div class="card shadow-sm">

            {{-- HEADER --}}
            <div class="card-header">
                <h4 class="mb-0">
                    <i class="fas fa-exchange-alt me-2"></i>
                    Swap Jadwal Pegawai
                </h4>
            </div>

            <div class="card-body">

                {{-- SUCCESS --}}
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>
                @endif

                {{-- ERROR SESSION --}}
                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>

                    <strong>Error!</strong>
                    {{ session('error') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>
                @endif

                {{-- VALIDATION ERROR --}}
                @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">

                    <i class="fas fa-exclamation-triangle me-2"></i>

                    <strong>Terjadi Kesalahan!</strong>

                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>
                @endif

                {{-- INFO --}}
                <div class="alert alert-info mb-4">
                    <i class="fas fa-info-circle me-2"></i>

                    Pilih 2 pegawai shift dengan jabatan yang sama
                    untuk menukar jadwal pada tanggal tertentu.
                    <br>

                    <small>
                        Swap hanya mengubah jadwal pada tanggal tersebut
                        dan tidak mempengaruhi jadwal hari berikutnya.
                    </small>
                </div>

                {{-- FILTER JABATAN --}}
                <form action="{{ route('admin.kelompok-shift.swap-form') }}"
                      method="GET"
                      class="mb-4 pb-4 border-bottom">

                    <div class="row">

                        <div class="col-md-12">
                            <div class="mb-3">

                                <label for="jabatan_id" class="form-label">
                                    Filter berdasarkan Jabatan
                                </label>

                                <select name="jabatan_id"
                                        id="jabatan_id"
                                        class="form-select"
                                        onchange="this.form.submit()">

                                    <option value="">
                                        -- Semua Jabatan --
                                    </option>

                                    @foreach($jabatans as $jabatan)
                                    <option value="{{ $jabatan->id }}"
                                        {{ $selectedJabatan == $jabatan->id ? 'selected' : '' }}>

                                        {{ $jabatan->nama_jabatan }}

                                    </option>
                                    @endforeach

                                </select>

                            </div>
                        </div>



                    </div>

                </form>

                {{-- FORM SWAP --}}
                @if($pegawaisShift->count() > 0)

                <form action="{{ route('admin.kelompok-shift.swap') }}"
                      method="POST"
                      onsubmit="return confirm('Apakah Anda yakin ingin melakukan swap jadwal?');">

                    @csrf

                    {{-- TANGGAL SWAP --}}
                    <div class="row mb-4">

                        <div class="col-md-4">

                            <label for="tanggal_swap" class="form-label">
                                Tanggal Swap
                                <span class="text-danger">*</span>
                            </label>

                            <input type="date"
                                   name="tanggal_swap"
                                   id="tanggal_swap"
                                   class="form-control @error('tanggal_swap') is-invalid @enderror"
                                   value="{{ old('tanggal_swap', now()->format('Y-m-d')) }}"
                                   min="{{ now()->format('Y-m-d') }}"
                                   >

                            @error('tanggal_swap')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror

                        </div>

                    </div>

                    <div class="row">

                        {{-- PEGAWAI 1 --}}
                        <div class="col-md-5">

                            <div class="mb-3">

                                <label for="pegawai_1" class="form-label">
                                    Pegawai 1
                                    <span class="text-danger">*</span>
                                </label>

                                <select name="pegawai_1"
                                        id="pegawai_1"
                                        class="form-select @error('pegawai_1') is-invalid @enderror"
                                        >

                                    <option value="">
                                        -- Pilih Pegawai --
                                    </option>

                                    @foreach($pegawaisShift->groupBy('jabatan.nama_jabatan') as $jabatanNama => $pegawais)

                                    <optgroup label="{{ $jabatanNama }}">

                                        @foreach($pegawais as $pegawai)

                                        <option value="{{ $pegawai->no_id_card }}"
                                            {{ old('pegawai_1') == $pegawai->no_id_card ? 'selected' : '' }}>

                                            {{ $pegawai->nama_pegawai }}
                                            -
                                            {{ $pegawai->kelompokShift->nama_kelompok ?? '-' }}

                                        </option>

                                        @endforeach

                                    </optgroup>

                                    @endforeach

                                </select>

                                @error('pegawai_1')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>

                        </div>

                        {{-- ICON --}}
                        <div class="col-md-2 d-flex align-items-center justify-content-center">

                            <div class="text-center">

                                <i class="fas fa-exchange-alt fa-3x text-warning"></i>

                            </div>

                        </div>

                        {{-- PEGAWAI 2 --}}
                        <div class="col-md-5">

                            <div class="mb-3">

                                <label for="pegawai_2" class="form-label">
                                    Pegawai 2
                                    <span class="text-danger">*</span>
                                </label>

                                <select name="pegawai_2"
                                        id="pegawai_2"
                                        class="form-select @error('pegawai_2') is-invalid @enderror"
                                        >

                                    <option value="">
                                        -- Pilih Pegawai --
                                    </option>

                                    @foreach($pegawaisShift->groupBy('jabatan.nama_jabatan') as $jabatanNama => $pegawais)

                                    <optgroup label="{{ $jabatanNama }}">

                                        @foreach($pegawais as $pegawai)

                                        <option value="{{ $pegawai->no_id_card }}"
                                            {{ old('pegawai_2') == $pegawai->no_id_card ? 'selected' : '' }}>

                                            {{ $pegawai->nama_pegawai }}
                                            -
                                            {{ $pegawai->kelompokShift->nama_kelompok ?? '-' }}

                                        </option>

                                        @endforeach

                                    </optgroup>

                                    @endforeach

                                </select>

                                @error('pegawai_2')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror

                            </div>

                        </div>

                    </div>

                    {{-- PREVIEW --}}
                    @if(old('pegawai_1') && old('pegawai_2'))

                        @php

                            $p1 = $pegawaisShift->firstWhere('no_id_card', old('pegawai_1'));
                            $p2 = $pegawaisShift->firstWhere('no_id_card', old('pegawai_2'));

                        @endphp

                        @if($p1 && $p2)

                        <div class="alert alert-secondary mt-4">

                            <h6 class="mb-3">
                                <i class="fas fa-info-circle me-2"></i>
                                Preview Swap
                            </h6>

                            <div class="row">

                                <div class="col-md-5">

                                    <div class="card border-primary">

                                        <div class="card-body">

                                            <h6>{{ $p1->nama_pegawai }}</h6>

                                            <small class="text-muted">
                                                {{ $p1->jabatan->nama_jabatan ?? '-' }}
                                            </small>

                                            <br>

                                            <span class="badge bg-primary mt-2">
                                                {{ $p1->kelompokShift->nama_kelompok ?? '-' }}
                                            </span>

                                        </div>

                                    </div>

                                </div>

                                <div class="col-md-2 d-flex align-items-center justify-content-center">

                                    <i class="fas fa-exchange-alt fa-2x text-warning"></i>

                                </div>

                                <div class="col-md-5">

                                    <div class="card border-success">

                                        <div class="card-body">

                                            <h6>{{ $p2->nama_pegawai }}</h6>

                                            <small class="text-muted">
                                                {{ $p2->jabatan->nama_jabatan ?? '-' }}
                                            </small>

                                            <br>

                                            <span class="badge bg-success mt-2">
                                                {{ $p2->kelompokShift->nama_kelompok ?? '-' }}
                                            </span>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            {{-- VALIDASI --}}
                            <div class="mt-3">

                                @if($p1->jabatan_id != $p2->jabatan_id)

                                <div class="alert alert-warning mb-0">
                                    <i class="fas fa-exclamation-triangle me-2"></i>

                                    Jabatan pegawai berbeda.
                                    Swap hanya bisa dilakukan jika jabatan sama.

                                </div>

                                @elseif($p1->no_id_card == $p2->no_id_card)

                                <div class="alert alert-warning mb-0">
                                    <i class="fas fa-exclamation-triangle me-2"></i>

                                    Pegawai tidak boleh sama.

                                </div>

                                @else

                                <div class="alert alert-success mb-0">

                                    <i class="fas fa-check-circle me-2"></i>

                                    Swap jadwal dapat dilakukan.

                                </div>

                                @endif

                            </div>

                        </div>

                        @endif

                    @endif

                    {{-- BUTTON --}}
                    <div class="d-flex justify-content-between mt-4">

                        <a href="{{ route('admin.kelompok-shift.index') }}"
                           class="btn btn-secondary">

                            <i class="fas fa-arrow-left me-2"></i>
                            Kembali

                        </a>

                        <button type="submit"
                                class="btn btn-warning">

                            <i class="fas fa-exchange-alt me-2"></i>
                            Swap Jadwal

                        </button>

                    </div>

                </form>

                @else

                {{-- EMPTY --}}
                <div class="text-center py-5">

                    <i class="fas fa-users-slash"
                       style="font-size: 4rem; color: #ccc;"></i>

                    <p class="text-muted mt-3">

                        @if($selectedJabatan)

                            Tidak ada pegawai shift untuk jabatan yang dipilih.

                        @else

                            Tidak ada pegawai shift yang tersedia.

                        @endif

                    </p>

                    <a href="{{ route('admin.kelompok-shift.index') }}"
                       class="btn btn-primary">

                        <i class="fas fa-arrow-left me-2"></i>
                        Kembali

                    </a>

                </div>

                @endif

            </div>

        </div>

    </div>
</div>
@endsection