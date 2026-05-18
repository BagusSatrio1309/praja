<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Pegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center min-vh-100 align-items-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h4><i class="fas fa-user-plus me-2"></i>Register Pegawai</h4>
                    </div>
                    <div class="card-body p-4">
                        @if(session('failed'))
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-circle me-2"></i>{{ session('failed') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register.process') }}" enctype="multipart/form-data">
                            @csrf
                            
                            <!-- No ID Card -->
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-id-card me-2"></i>No ID Card</label>
                                <input type="text" name="no_id_card" class="form-control @error('no_id_card') is-invalid @enderror" 
                                       value="{{ old('no_id_card') }}" required>
                                @error('no_id_card')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Nama Pegawai -->
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-user me-2"></i>Nama Pegawai</label>
                                <input type="text" name="nama_pegawai" class="form-control @error('nama_pegawai') is-invalid @enderror" 
                                       value="{{ old('nama_pegawai') }}" required>
                                @error('nama_pegawai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status Pekerja -->
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-clock me-2"></i>Status Pekerja</label>
                                <select name="status_pekerja" class="form-select @error('status_pekerja') is-invalid @enderror" required>
                                    <option value="">Pilih Status Pekerja</option>
                                    <option value="shift" {{ old('status_pekerja') == 'shift' ? 'selected' : '' }}>Shift</option>
                                    <option value="non_shift" {{ old('status_pekerja') == 'non_shift' ? 'selected' : '' }}>Non Shift</option>
                                </select>
                                @error('status_pekerja')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-envelope me-2"></i>Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-lock me-2"></i>Password</label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-lock me-2"></i>Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>

                            <!-- Jenis Kelamin -->
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-venus-mars me-2"></i>Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                                @error('jenis_kelamin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Jabatan -->
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-briefcase me-2"></i>Jabatan</label>
                                <select name="jabatan_id" class="form-select @error('jabatan_id') is-invalid @enderror" required>
                                    <option value="">Pilih Jabatan</option>
                                    @foreach($jabatans as $jabatan)
                                        <option value="{{ $jabatan->id }}" {{ old('jabatan_id') == $jabatan->id ? 'selected' : '' }}>
                                            {{ $jabatan->nama_jabatan }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('jabatan_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Kategori Pekerjaan -->
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-tags me-2"></i>Kategori Pekerjaan <span class="text-muted">(Opsional)</span></label>
                                <input type="text" name="kategori_pekerjaan" class="form-control @error('kategori_pekerjaan') is-invalid @enderror" 
                                       value="{{ old('kategori_pekerjaan') }}" placeholder="Contoh: High, Non High, -">
                                @error('kategori_pekerjaan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Kosongkan jika tidak ada kategori khusus.</small>
                            </div>

                            <!-- Photo -->
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-camera me-2"></i>Foto <span class="text-muted">(Opsional)</span></label>
                                <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror" 
                                       accept="image/*">
                                @error('photo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Format: JPG, JPEG, PNG, GIF. Max: 2MB</small>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-user-plus me-2"></i>Daftar
                                </button>
                            </div>
                        </form>

                        <div class="text-center mt-3">
                            <p>Sudah punya akun? <a href="{{ route('login') }}">Login disini</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>