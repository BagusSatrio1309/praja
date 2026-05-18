@extends('layouts.app')

@section('title', 'Buat Penugasan Lembur')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-clock me-2"></i>Buat Penugasan Lembur</h4>
            </div>
            <div class="card-body">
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

                <div class="alert alert-info mb-3">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Cara Kerja Penugasan Lembur:</strong>
                    <ol class="mb-0 mt-2">
                        <li><strong>Admin</strong> membuat penugasan lembur dengan memilih pegawai dan tanggal</li>
                        <li><strong>Pegawai</strong> akan melakukan presensi lembur (mulai & selesai) secara mandiri</li>
                        <li>Pegawai hanya bisa lembur <strong>di luar jam kerja</strong> atau saat <strong>libur</strong></li>
                        <li>Sistem akan otomatis validasi agar tidak bentrok dengan jadwal kerja</li>
                    </ol>
                </div>

                <form action="{{ route('admin.lembur.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="pegawai_no_id_card" class="form-label">
                            Pilih Pegawai <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('pegawai_no_id_card') is-invalid @enderror" 
                                id="pegawai_no_id_card"
                                name="pegawai_no_id_card" 
                                required>
                            <option value="">-- Pilih Pegawai --</option>
                            @foreach($pegawais as $pegawai)
                            <option value="{{ $pegawai->no_id_card }}" 
                                    {{ old('pegawai_no_id_card') == $pegawai->no_id_card ? 'selected' : '' }}>
                                {{ $pegawai->no_id_card }} - {{ $pegawai->nama_pegawai }} 
                                ({{ $pegawai->jabatan->nama_jabatan ?? '-' }})
                            </option>
                            @endforeach
                        </select> 
                        @error('pegawai_no_id_card')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tanggal" class="form-label">
                            Tanggal Lembur <span class="text-danger">*</span>
                        </label>
                        <input type="date" 
                            class="form-control @error('tanggal') is-invalid @enderror" 
                            id="tanggal"
                            name="tanggal" 
                            value="{{ old('tanggal', now()->format('Y-m-d')) }}"
                            min="{{ now()->format('Y-m-d') }}"
                            required>
                        @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            <i class="fas fa-lightbulb me-1"></i>
                            Pegawai hanya bisa melakukan presensi lembur pada tanggal ini
                        </small>
                    </div>

                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Catatan Penting</strong>
                        <ul class="mb-0 mt-2">
                            <li>Admin <strong>TIDAK PERLU</strong> menentukan jam mulai dan jam selesai lembur</li>
                            <li>Pegawai akan <strong>mengisi sendiri</strong> jam mulai dan selesai saat melakukan presensi</li>
                            <li>Sistem akan otomatis <strong>validasi</strong> agar lembur tidak bentrok dengan jam kerja</li>
                            <li>Pegawai yang sedang <strong>libur</strong> dapat lembur kapan saja</li>
                            <li>Satu pegawai hanya bisa memiliki <strong>satu penugasan lembur</strong> per tanggal</li>
                        </ul>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.lembur.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Buat Penugasan Lembur
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection