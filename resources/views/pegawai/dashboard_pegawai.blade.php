@extends('layouts.app_pegawai')

@section('title', 'Dashboard - SiSO')

@section('content')
<div class="row">
    <!-- Welcome Section -->
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-0">Dashboard</h2>
                <p class="text-muted mb-0">Selamat datang di SiSO, {{ $pegawai->nama_pegawai }}</p>
            </div>
            <div class="text-end">
                <small class="text-muted">{{ date('l, d F Y') }}</small>
            </div>
        </div>
    </div>
</div>

<!-- Alert Messages -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <!-- Profile Card -->
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0"><i class="fas fa-user me-2"></i>Profil Pegawai</h5>
            </div>
            <div class="card-body text-center">
                <div class="mb-3">
                    @if($pegawai->photo)
                        <img src="{{ asset('storage/photos/' . $pegawai->photo) }}" 
                             alt="Photo" 
                             class="rounded-circle img-fluid"
                             style="width: 100px; height: 100px; object-fit: cover;">
                    @else
                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mx-auto" 
                             style="width: 100px; height: 100px;">
                            <i class="fas fa-user fa-3x text-white"></i>
                        </div>
                    @endif
                </div>
                <h5 class="card-title">{{ $pegawai->nama_pegawai }}</h5>
                <p class="card-text">
                    <strong>ID Card:</strong> {{ $pegawai->no_id_card }}<br>
                    <strong>Jabatan:</strong> {{ $pegawai->jabatan->nama_jabatan ?? 'Belum Ditentukan' }}<br>
                    <strong>Jenis Kelamin:</strong> {{ $pegawai->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}<br>
                    <strong>Email:</strong> {{ $user->email }}
                </p>
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                        <i class="fas fa-edit me-1"></i>Edit Profil
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                        <i class="fas fa-key me-1"></i>Ubah Password
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- DCU Statistics Cards -->
    <div class="col-lg-8 col-md-6 mb-4">
        <div class="row">
            <!-- Total DCU -->
            <div class="col-md-6 mb-3">
                <div class="card bg-info text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0">{{ $totalDcu }}</h4>
                                <p class="mb-0">Total Pemeriksaan DCU</p>
                            </div>
                            <div>
                                <i class="fas fa-heartbeat fa-3x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Latest DCU Status -->
            <div class="col-md-6 mb-3">
                <div class="card h-100 
                    @if($latestDcu)
                        @if($latestDcu->status_hasil == 'normal') bg-success
                        @elseif($latestDcu->status_hasil == 'waspada') bg-warning
                        @elseif($latestDcu->status_hasil == 'peringatan') bg-warning
                        @else bg-danger
                        @endif
                    @else bg-secondary
                    @endif
                    text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="mb-1">Status Terakhir</h6>
                                @if($latestDcu)
                                    <h4 class="mb-0 text-capitalize">{{ $latestDcu->status_hasil }}</h4>
                                    <small>{{ \Carbon\Carbon::parse($latestDcu->tanggal)->format('d/m/Y') }}</small>
                                @else
                                    <p class="mb-0">Belum Ada Data</p>
                                @endif
                            </div>
                            <div>
                                <i class="fas fa-clipboard-check fa-3x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DCU Status Breakdown -->
            <div class="col-md-3 mb-3">
                <div class="card bg-success text-white h-100">
                    <div class="card-body text-center">
                        <h3 class="mb-0">{{ $dcuStats['normal'] }}</h3>
                        <p class="mb-0 small">Normal</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card bg-warning text-white h-100">
                    <div class="card-body text-center">
                        <h3 class="mb-0">{{ $dcuStats['waspada'] + $dcuStats['peringatan'] }}</h3>
                        <p class="mb-0 small">Waspada</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card bg-danger text-white h-100">
                    <div class="card-body text-center">
                        <h3 class="mb-0">{{ $dcuStats['kritis'] }}</h3>
                        <p class="mb-0 small">Kritis</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card bg-primary text-white h-100">
                    <div class="card-body text-center">
                        <h3 class="mb-0">{{ $totalDcu }}</h3>
                        <p class="mb-0 small">Total</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- DCU History -->
@if($dcuHistory->count() > 0)
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-history me-2"></i>Riwayat Pemeriksaan DCU Terbaru</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Tekanan Darah</th>
                                <th>Suhu</th>
                                <th>SpO2</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dcuHistory as $dcu)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($dcu->tanggal)->format('d/m/Y') }}</td>
                                <td>{{ $dcu->jam }}</td>
                                <td>{{ $dcu->tekanan_darah_sistolik }}/{{ $dcu->tekanan_darah_diastolik }} mmHg</td>
                                <td>{{ $dcu->suhu }}°C</td>
                                <td>{{ $dcu->spo2 }}%</td>
                                <td>
                                    <span class="badge 
                                        @if($dcu->status_hasil == 'normal') bg-success
                                        @elseif($dcu->status_hasil == 'waspada') bg-warning
                                        @elseif($dcu->status_hasil == 'peringatan') bg-warning
                                        @else bg-danger
                                        @endif">
                                        {{ ucfirst($dcu->status_hasil) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Profil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('pegawai.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_pegawai" class="form-label">Nama Pegawai</label>
                        <input type="text" class="form-control" name="nama_pegawai" value="{{ $pegawai->nama_pegawai }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" value="{{ $user->email }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                        <select class="form-control" name="jenis_kelamin" required>
                            <option value="L" {{ $pegawai->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ $pegawai->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="photo" class="form-label">Foto Profil</label>
                        <input type="file" class="form-control" name="photo" accept="image/*">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Maksimal 2MB</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ubah Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('pegawai.password.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Password Lama</label>
                        <input type="password" class="form-control" name="current_password" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password Baru</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" class="form-control" name="password_confirmation" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Ubah Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection