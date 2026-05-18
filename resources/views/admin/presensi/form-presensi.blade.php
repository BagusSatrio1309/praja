@extends('layouts.app')

@section('title', 'Form Presensi')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-clipboard-check me-2"></i>Presensi</h4>
            </div>
            <div class="card-body">
                {{-- @if(session('success'))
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
                @endif --}}

                @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Terjadi Kesalahan:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <form action="{{ route('admin.presensi.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="jenis_presensi" class="form-label">Jenis Presensi <span class="text-danger">*</span></label>
                        <select class="form-select @error('jenis_presensi') is-invalid @enderror" 
                                id="jenis_presensi" 
                                name="jenis_presensi" 
                                required>
                            <option value="">-- Pilih Jenis Presensi --</option>
                            <option value="masuk" {{ old('jenis_presensi') == 'masuk' ? 'selected' : '' }}>
                                Presensi Masuk
                            </option>
                            <option value="pulang" {{ old('jenis_presensi') == 'pulang' ? 'selected' : '' }}>
                                Presensi Pulang
                            </option>
                        </select>
                        @error('jenis_presensi')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="no_id_card" class="form-label">No ID Card <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('no_id_card') is-invalid @enderror" 
                               id="no_id_card" 
                               name="no_id_card" 
                               placeholder="No ID Card pegawai" 
                               value="{{ old('no_id_card') }}" 
                               required 
                               autofocus>
                        @error('no_id_card')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="alert alert-success">
                                <h6 class="mb-2">
                                    <i class="fas fa-sign-in-alt me-2"></i>Presensi Masuk
                                </h6>
                                <ul class="mb-0 small">
                                    <li>Pegawai harus memiliki jadwal hari ini</li>
                                    <li>Status pegawai harus AKTIF</li>
                                    <li>Toleransi keterlambatan: <strong>5 menit</strong></li>
                                    <li>Shift LIBUR tidak bisa presensi</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="alert alert-info">
                                <h6 class="mb-2">
                                    <i class="fas fa-sign-out-alt me-2"></i>Presensi Pulang
                                </h6>
                                <ul class="mb-0 small">
                                    <li>Harus sudah presensi masuk</li>
                                    <li>Bisa dilakukan mulai jam selesai shift</li>
                                    <li>Durasi kerja otomatis dihitung</li>
                                    <li>Shift malam: sistem auto-adjust tanggal</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Link Cepat:</strong>
                        <div class="mt-2">
                            <a href="{{ route('admin.presensi.formInputManual') }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-keyboard me-1"></i>Input Manual
                            </a>
                            <a href="{{ route('admin.lembur.index') }}" class="btn btn-info btn-sm ms-2">
                                <i class="fas fa-chart-bar me-1"></i>Lembur
                            </a>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.presensi.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-check me-2"></i>Proses Presensi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection