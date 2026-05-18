@extends('layouts.app')

@section('title', 'Tambah Kelompok Shift')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-plus me-2"></i>Tambah Kelompok Shift</h4>
            </div>
            <div class="card-body">
                <!-- Alert untuk Error Umum -->
                @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong><i class="fas fa-exclamation-circle me-2"></i>Terjadi Kesalahan!</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <!-- FORM 1: Pilih Jabatan untuk Load Pegawai -->
                <form action="{{ route('admin.kelompok-shift.create') }}" method="GET" class="mb-4 pb-4 border-bottom">
                    <h5 class="mb-3"><i class="fas fa-filter me-2"></i>Langkah 1: Pilih Jabatan</h5>
                    
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="jabatan_id" class="form-label">Jabatan <span class="text-danger">*</span></label>
                                <select name="jabatan_id" id="jabatan_id" class="form-select @error('jabatan_id') is-invalid @enderror" required onchange="this.form.submit()">
                                    <option value="">-- Pilih Jabatan --</option>
                                    @foreach($jabatans as $jabatan)
                                    <option value="{{ $jabatan->id }}" {{ $selectedJabatan == $jabatan->id ? 'selected' : '' }}>
                                        {{ $jabatan->nama_jabatan }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('jabatan_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label d-block">&nbsp;</label>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-2"></i>Tampilkan Pegawai
                            </button>
                        </div>
                    </div>
                </form>

                <!-- FORM 2: Simpan Kelompok + Anggota (muncul jika jabatan sudah dipilih) -->
                @if($selectedJabatan)
                <form action="{{ route('admin.kelompok-shift.store') }}" method="POST">
                    @csrf
                    
                    <!-- Hidden field untuk jabatan yang dipilih -->
                    <input type="hidden" name="jabatan_id" value="{{ $selectedJabatan }}">
                    
                    <!-- Informasi Kelompok -->
                    <div class="mb-4 pb-4 border-bottom">
                        <h5 class="mb-3"><i class="fas fa-info-circle me-2"></i>Langkah 2: Informasi Kelompok</h5>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Jabatan Terpilih</label>
                                    <input type="text" class="form-control bg-light" value="{{ $jabatans->find($selectedJabatan)->nama_jabatan }}" disabled readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama_kelompok" class="form-label">Nama Kelompok <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           name="nama_kelompok" 
                                           id="nama_kelompok" 
                                           class="form-control @error('nama_kelompok') is-invalid @enderror" 
                                           value="{{ old('nama_kelompok') }}"
                                           placeholder="Contoh: Kelompok A"
                                           required>
                                    @error('nama_kelompok')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pilih Anggota Kelompok -->
                    <div class="mb-4">
                        <h5 class="mb-3"><i class="fas fa-users me-2"></i>Langkah 3: Pilih Anggota Kelompok (Opsional)</h5>

                        @if($pegawais->count() > 0)
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                Ditemukan <strong>{{ $pegawais->count() }} pegawai shift</strong> yang tersedia untuk jabatan <strong>{{ $jabatans->find($selectedJabatan)->nama_jabatan }}</strong>.
                                <br><small class="text-muted">Anda dapat membuat kelompok kosong atau menambahkan maksimal 2 pegawai.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Daftar Pegawai Shift (Opsional)</label>
                                
                                <div class="border rounded p-3 @error('pegawai_ids') border-danger @enderror" style="max-height: 400px; overflow-y: auto; background-color: #f8f9fa;">
                                    <div class="row">
                                        @foreach($pegawais as $pegawai)
                                        <div class="col-md-6 mb-2">
                                            <div class="form-check p-2 rounded bg-white">
                                                <input class="form-check-input" 
                                                       type="checkbox" 
                                                       name="pegawai_ids[]" 
                                                       value="{{ $pegawai->no_id_card }}" 
                                                       id="pegawai_{{ $pegawai->no_id_card }}"
                                                       {{ is_array(old('pegawai_ids')) && in_array($pegawai->no_id_card, old('pegawai_ids')) ? 'checked' : '' }}>
                                                <label class="form-check-label w-100" for="pegawai_{{ $pegawai->no_id_card }}" style="cursor: pointer;">
                                                    <div class="d-flex justify-content-between">
                                                        <span>{{ $pegawai->nama_pegawai }}</span>
                                                        <span class="badge bg-secondary">{{ $pegawai->no_id_card }}</span>
                                                    </div>
                                                    @if($pegawai->jenis_kelamin)
                                                    <small class="text-muted">
                                                        <i class="fas fa-{{ $pegawai->jenis_kelamin == 'L' ? 'mars' : 'venus' }} me-1"></i>
                                                        {{ $pegawai->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                                    </small>
                                                    @endif
                                                </label>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                
                                @error('pegawai_ids')
                                <div class="text-danger mt-2">
                                    <small><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</small>
                                </div>
                                @enderror
                            </div> 
                        @else
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Tidak ada pegawai shift yang tersedia untuk jabatan <strong>{{ $jabatans->find($selectedJabatan)->nama_jabatan }}</strong>.
                                <br><small class="text-muted">Anda masih bisa membuat kelompok kosong dan menambahkan pegawai nanti.</small>
                            </div>
                        @endif
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.kelompok-shift.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan
                        </button>
                    </div>
                </form>
                @else
                <div class="alert alert-info">
                    <i class="fas fa-arrow-up me-2"></i>
                    Pilih jabatan di atas untuk melanjutkan pembuatan kelompok shift.
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection