@extends('layouts.app')

@section('title', 'Edit Kelompok Shift')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Kelompok Shift</h4>
            </div>
            <div class="card-body">
                <!-- ✅ TAMBAHKAN INI: Alert untuk Error -->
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

                <form action="{{ route('admin.kelompok-shift.update', $kelompokShift->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="jabatan_id" class="form-label">Jabatan <span class="text-danger">*</span></label>
                        <select name="jabatan_id" 
                                id="jabatan_id" 
                                class="form-select @error('jabatan_id') is-invalid @enderror" 
                                required
                                @if($kelompokShift->pegawai->count() > 0 || $kelompokShift->jadwal->count() > 0) disabled @endif>
                            <option value="">-- Pilih Jabatan --</option>
                            @foreach($jabatans as $jabatan)
                            <option value="{{ $jabatan->id }}" 
                                    {{ old('jabatan_id', $kelompokShift->jabatan_id) == $jabatan->id ? 'selected' : '' }}>
                                {{ $jabatan->nama_jabatan }}
                            </option>
                            @endforeach
                        </select>
                        @error('jabatan_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        
                        @if($kelompokShift->pegawai->count() > 0 || $kelompokShift->jadwal->count() > 0)
                        <input type="hidden" name="jabatan_id" value="{{ $kelompokShift->jabatan_id }}">
                        <small class="form-text text-warning">
                            <i class="fas fa-lock me-1"></i>
                            Jabatan tidak dapat diubah karena kelompok sudah memiliki anggota atau jadwal
                        </small>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="nama_kelompok" class="form-label">Nama Kelompok <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="nama_kelompok" 
                               id="nama_kelompok" 
                               class="form-control @error('nama_kelompok') is-invalid @enderror" 
                               value="{{ old('nama_kelompok', $kelompokShift->nama_kelompok) }}"
                               placeholder="Contoh: Kelompok A"
                               required>
                        @error('nama_kelompok')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Informasi Statistik -->
                    <div class="mb-3">
                        <label class="form-label">Statistik Kelompok</label>
                        <div class="d-flex gap-2">
                            <span class="badge bg-secondary">{{ $kelompokShift->jabatan->nama_jabatan ?? '-' }}</span>
                            <span class="badge bg-primary">{{ $kelompokShift->pegawai->count() }} Pegawai</span>
                            <span class="badge bg-info">{{ $kelompokShift->jadwal->count() }} Jadwal</span>
                        </div>
                    </div>

                    @if($kelompokShift->pegawai->count() > 0)
                    <!-- Daftar Anggota -->
                    <div class="mb-3">
                        <label class="form-label">Anggota Kelompok</label>
                        <div class="border rounded p-3" style="max-height: 300px; overflow-y: auto; background-color: #f8f9fa;">
                            @foreach($kelompokShift->pegawai as $pegawai)
                            <div class="d-flex align-items-center mb-2 p-2 bg-white rounded">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-user-circle fa-2x text-secondary"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <div class="fw-bold">{{ $pegawai->nama_pegawai }}</div>
                                    <small class="text-muted">{{ $pegawai->no_id_card }}</small>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @if($kelompokShift->pegawai->count() < 2)
                        <small class="form-text text-danger">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            Kelompok memiliki kurang dari 2 anggota. Tambahkan anggota untuk dapat generate jadwal.
                        </small>
                        @else
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Untuk mengelola anggota, gunakan menu Detail atau Swap Pegawai
                        </small>
                        @endif
                    </div>
                    @endif

                    <!-- Form Tambah Anggota (muncul jika anggota < 2) -->
                    @if($kelompokShift->pegawai->count() < 2 && $availablePegawais->count() > 0)
                    <div class="mb-4 pb-4 border-top pt-4">
                        <h5 class="mb-3">
                            <i class="fas fa-user-plus me-2"></i>Tambah Anggota Kelompok
                            <span class="badge bg-warning text-dark">Opsional</span>
                        </h5>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Tersedia <strong>{{ $availablePegawais->count() }} pegawai shift</strong> untuk jabatan <strong>{{ $kelompokShift->jabatan->nama_jabatan }}</strong>.
                            <br>
                            Anda dapat menambahkan maksimal <strong>{{ 2 - $kelompokShift->pegawai->count() }} pegawai</strong> lagi.
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pilih Pegawai</label>
                            <div class="border rounded p-3 @error('pegawai_ids') border-danger @enderror" style="max-height: 300px; overflow-y: auto; background-color: #f8f9fa;">
                                <div class="row">
                                    @foreach($availablePegawais as $pegawai)
                                    <div class="col-md-12 mb-2">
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
                    </div>
                    @elseif($kelompokShift->pegawai->count() < 2 && $availablePegawais->count() == 0)
                    <div class="mb-4 pb-4 border-top pt-4">
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Tidak ada pegawai shift yang tersedia untuk ditambahkan ke kelompok ini.
                        </div>
                    </div>
                    @endif

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.kelompok-shift.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection