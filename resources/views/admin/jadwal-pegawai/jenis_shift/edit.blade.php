@extends('layouts.app')

@section('title', 'Edit Jenis Shift')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Jenis Shift</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.jenis-shift.update', $jenisShift->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="jabatan_id" class="form-label">Jabatan <span class="text-danger">*</span></label>
                        <select class="form-control @error('jabatan_id') is-invalid @enderror" 
                                id="jabatan_id"
                                name="jabatan_id" 
                                required>
                            <option value="">-- Pilih Jabatan --</option>
                            @foreach($jabatans as $jab)
                            <option value="{{ $jab->id }}" 
                                    {{ old('jabatan_id', $jenisShift->jabatan_id) == $jab->id ? 'selected' : '' }}>
                                {{ $jab->nama_jabatan }}
                            </option>
                            @endforeach
                        </select>
                        @error('jabatan_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="kode_shift" class="form-label">Kode Shift <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('kode_shift') is-invalid @enderror" 
                               id="kode_shift"
                               name="kode_shift" 
                               value="{{ old('kode_shift', $jenisShift->kode_shift) }}"
                               placeholder="Contoh: PS, SM, L, H"
                               maxlength="10"
                               required>
                        @error('kode_shift')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="nama_shift" class="form-label">Nama Shift <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('nama_shift') is-invalid @enderror" 
                               id="nama_shift"
                               name="nama_shift" 
                               value="{{ old('nama_shift', $jenisShift->nama_shift) }}"
                               placeholder="Contoh: Shift Pagi-Siang"
                               maxlength="50"
                               required>
                        @error('nama_shift')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jam_mulai" class="form-label">Jam Mulai</label>
                                <input type="time" 
                                       class="form-control @error('jam_mulai') is-invalid @enderror" 
                                       id="jam_mulai"
                                       name="jam_mulai" 
                                       value="{{ old('jam_mulai', $jenisShift->jam_mulai ? \Carbon\Carbon::parse($jenisShift->jam_mulai)->format('H:i') : '') }}">
                                @error('jam_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jam_selesai" class="form-label">Jam Selesai</label>
                                <input type="time" 
                                       class="form-control @error('jam_selesai') is-invalid @enderror" 
                                       id="jam_selesai"
                                       name="jam_selesai" 
                                       value="{{ old('jam_selesai', $jenisShift->jam_selesai ? \Carbon\Carbon::parse($jenisShift->jam_selesai)->format('H:i') : '') }}">
                                @error('jam_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.jenis-shift.index') }}" class="btn btn-secondary">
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