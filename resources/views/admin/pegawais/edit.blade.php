@extends('layouts.app')

@section('title', 'Edit Pegawai')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-user-edit me-2"></i>Edit Pegawai</h4>
            </div>
            <div class="card-body">
                @if ($errors->has('error'))
                    <div class="alert alert-danger">
                        {{ $errors->first('error') }}
                    </div>
                @endif
                
                <form action="{{ route('admin.pegawais.update', $pegawai) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="no_id_card" class="form-label">No ID Card</label>
                        <input type="text" class="form-control @error('no_id_card') is-invalid @enderror" 
                               id="no_id_card" name="no_id_card" value="{{ old('no_id_card', $pegawai->no_id_card) }}" required>
                        @error('no_id_card')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="nama_pegawai" class="form-label">Nama Pegawai</label>
                        <input type="text" class="form-control @error('nama_pegawai') is-invalid @enderror" 
                               id="nama_pegawai" name="nama_pegawai" value="{{ old('nama_pegawai', $pegawai->nama_pegawai) }}" required>
                        @error('nama_pegawai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status_pekerja" class="form-label">Status Pekerja</label>
                        <select class="form-select @error('status_pekerja') is-invalid @enderror" 
                                id="status_pekerja" name="status_pekerja" required>
                            <option value="">Pilih Status Pekerja</option>
                            <option value="shift" {{ old('status_pekerja', $pegawai->status_pekerja) === 'shift' ? 'selected' : '' }}>Shift</option>
                            <option value="non_shift" {{ old('status_pekerja', $pegawai->status_pekerja) === 'non_shift' ? 'selected' : '' }}>Non Shift</option>
                        </select>
                        @error('status_pekerja')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email', $pegawai->user->email ?? '') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               id="password" name="password">
                        <div class="form-text">Kosongkan jika tidak ingin mengubah password</div>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                        <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" 
                               id="password_confirmation" name="password_confirmation">
                        <div class="form-text">Kosongkan jika tidak ingin mengubah password</div>
                        @error('password_confirmation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                        <select class="form-select @error('jenis_kelamin') is-invalid @enderror" 
                                id="jenis_kelamin" name="jenis_kelamin" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L" {{ old('jenis_kelamin', $pegawai->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $pegawai->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="jabatan_id" class="form-label">Jabatan</label>
                        <select class="form-select @error('jabatan_id') is-invalid @enderror" 
                                id="jabatan_id" name="jabatan_id" required>
                            <option value="">Pilih Jabatan</option>
                            @foreach($jabatans as $jabatan)
                                <option value="{{ $jabatan->id }}" {{ old('jabatan_id', $pegawai->jabatan_id) == $jabatan->id ? 'selected' : '' }}>
                                    {{ $jabatan->nama_jabatan }}
                                </option>
                            @endforeach
                        </select>
                        @error('jabatan_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="kategori_pekerjaan" class="form-label">Kategori Pekerjaan <span class="text-muted">(Opsional)</span></label>
                        <input type="text" class="form-control @error('kategori_pekerjaan') is-invalid @enderror" 
                               id="kategori_pekerjaan" name="kategori_pekerjaan" value="{{ old('kategori_pekerjaan', $pegawai->kategori_pekerjaan) }}"
                               placeholder="Contoh: Operasional, Administrasi, Teknis, dll">
                        <div class="form-text">Kosongkan jika tidak ada kategori khusus.</div>
                        @error('kategori_pekerjaan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="hak_akses" class="form-label">Hak Akses</label>
                        <select class="form-select @error('hak_akses') is-invalid @enderror" 
                                id="hak_akses" name="hak_akses" required>
                            <option value="">Pilih Hak Akses</option>
                            <option value="1" {{ old('hak_akses', $pegawai->hak_akses) === '1' ? 'selected' : '' }}>Admin</option>
                            <option value="2" {{ old('hak_akses', $pegawai->hak_akses) === '2' ? 'selected' : '' }}>Pegawai</option>
                        </select>
                        @error('hak_akses')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="photo" class="form-label">Foto</label>
                        @if($pegawai->photo)
                            <div class="mb-2">
                                <img src="{{ $pegawai->photo_url }}" class="img-thumbnail" width="100" height="100" alt="Current Photo">
                                <small class="d-block text-muted">Foto saat ini</small>
                            </div>
                        @endif
                        <input type="file" class="form-control @error('photo') is-invalid @enderror" 
                               id="photo" name="photo" accept="image/*">
                        <div class="form-text">Format: JPG, JPEG, PNG, GIF. Maksimal 2MB. Kosongkan jika tidak ingin mengubah foto.</div>
                        @error('photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.pegawais.index') }}" class="btn btn-secondary">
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