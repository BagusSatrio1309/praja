@extends('layouts.app')

@section('title', 'Detail Kelompok Shift')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-info-circle me-2"></i>Detail Kelompok Shift</h2>
    <div>
        <a href="{{ route('admin.kelompok-shift.edit', $kelompokShift->id) }}" class="btn btn-warning me-2">
            <i class="fas fa-edit me-2"></i>Edit
        </a>
        <a href="{{ route('admin.kelompok-shift.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="row">
    <!-- Informasi Kelompok -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-users-cog me-2"></i>Informasi Kelompok</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted">Nama Kelompok</small>
                    <h5 class="mb-0">{{ $kelompokShift->nama_kelompok }}</h5>
                </div>

                <div class="mb-3">
                    <small class="text-muted">Jabatan</small>
                    <p class="mb-0">
                        <span class="badge bg-secondary fs-6">{{ $kelompokShift->jabatan->nama_jabatan ?? '-' }}</span>
                    </p>
                </div>

                <hr>

                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="border rounded p-3">
                            <i class="fas fa-users fa-2x text-primary mb-2"></i>
                            <h4 class="mb-0">{{ $stats['total_anggota'] }}</h4>
                            <small class="text-muted">Total Anggota</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="border rounded p-3">
                            <i class="fas fa-calendar-alt fa-2x text-info mb-2"></i>
                            <h4 class="mb-0">{{ $stats['total_jadwal'] }}</h4>
                            <small class="text-muted">Total Jadwal</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Anggota -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-users me-2"></i>Daftar Anggota Kelompok</h5>
                    <span class="badge bg-primary">{{ $stats['total_anggota'] }} Anggota</span>
                </div>
            </div>
            <div class="card-body">
                @if($kelompokShift->pegawai->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Jabatan</th>
                                <th>ID Card</th>
                                <th>Nama Pegawai</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kelompokShift->pegawai as $index => $pegawai)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <span>{{ $pegawai->jabatan->nama_jabatan ?? '-' }}</span>
                                </td>
                                <td>{{ $pegawai->no_id_card }}</td>
                                <td>{{ $pegawai->nama_pegawai }}</td>
                                <td>
                                    <form action="{{ route('admin.kelompok-shift.remove-member', ['id' => $kelompokShift->id, 'pegawai' => $pegawai->no_id_card]) }}" 
                                          method="POST" 
                                          style="display: inline;" 
                                          onsubmit="return confirm('Yakin ingin mengeluarkan {{ $pegawai->nama_pegawai }} dari kelompok ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Keluarkan dari kelompok">
                                            <i class="fas fa-user-minus"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-5">
                    <i class="fas fa-users-slash" style="font-size: 4rem; color: #ccc;"></i>
                    <p class="text-muted mt-3">Belum ada anggota dalam kelompok ini.</p>
                    <a href="{{ route('admin.kelompok-shift.edit', $kelompokShift->id) }}" class="btn btn-primary">
                        <i class="fas fa-user-plus me-2"></i>Tambah Anggota
                    </a>
                </div>
                @endif
            </div>
        </div>

        <!-- Informasi Tambahan -->
        @if($stats['total_anggota'] > 0)
        <div class="card mt-3">
            <div class="card-body">
                <div class="alert alert-info mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    Untuk memindahkan anggota ke kelompok lain, gunakan fitur <strong>Swap Pegawai</strong>.
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection