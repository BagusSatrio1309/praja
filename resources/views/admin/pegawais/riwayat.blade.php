@extends('layouts.app')

@section('title', 'Riwayat Pegawai Non-Aktif')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-history me-2"></i>Data Pegawai Non-Aktif</h2>
    <a href="{{ route('admin.pegawais.index') }}" class="btn btn-primary">
        <i class="fas fa-arrow-left me-2"></i>Kembali ke Pegawai Aktif
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if ($errors->has('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ $errors->first('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>No ID Card</th>
                        <th>Nama Pegawai</th>
                        <th>Status</th>
                        <th>Email</th>
                        <th>Jenis Kelamin</th>
                        <th>Jabatan</th>
                        <th>Kategori Pekerjaan</th>
                        <th>Hak Akses</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pegawais as $pegawai)
                    <tr>
                        <td>{{ $loop->iteration + ($pegawais->currentPage() - 1) * $pegawais->perPage() }}</td>
                        <td>
                            <img src="{{ $pegawai->photo_url }}" class="rounded-circle" width="50" height="50" alt="Photo">
                        </td>
                        <td>{{ $pegawai->no_id_card }}</td>
                        <td>{{ $pegawai->nama_pegawai }}</td>
                        <td>
                            <span class="badge bg-dark">
                                Non Aktif
                            </span>
                        </td>
                        <td>{{ $pegawai->user->email ?? '-' }}</td>
                        <td>
                            <span class="badge bg-{{ $pegawai->jenis_kelamin === 'L' ? 'primary' : 'pink' }}">
                                {{ $pegawai->jenis_kelamin_text }}
                            </span>
                        </td>
                        <style>
                            .bg-pink {
                                background-color: #e91e63 !important;
                            }
                        </style>
                        <td>{{ $pegawai->jabatan->nama_jabatan ?? '-' }}</td>
                        <td>
                            @if($pegawai->kategori_pekerjaan)
                                <span>{{ $pegawai->kategori_pekerjaan }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $pegawai->hak_akses === '1' ? 'danger' : 'secondary' }}">
                                {{ $pegawai->hak_akses_text }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.pegawais.show', $pegawai->no_id_card) }}" class="btn btn-info btn-sm" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-success btn-sm dropdown-toggle" data-bs-toggle="dropdown" title="Aktifkan Kembali">
                                        <i class="fas fa-user-check"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <form action="{{ route('admin.pegawais.aktifkan', $pegawai->no_id_card) }}" method="POST" onsubmit="return confirm('Aktifkan {{ $pegawai->nama_pegawai }} sebagai Pegawai Shift?')">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="shift">
                                                <button type="submit" class="dropdown-item">
                                                    <i class="fas fa-clock me-2"></i>Aktifkan sebagai Shift
                                                </button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="{{ route('admin.pegawais.aktifkan', $pegawai->no_id_card) }}" method="POST" onsubmit="return confirm('Aktifkan {{ $pegawai->nama_pegawai }} sebagai Pegawai Non-Shift?')">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="non_shift">
                                                <button type="submit" class="dropdown-item">
                                                    <i class="fas fa-user-tie me-2"></i>Aktifkan sebagai Non-Shift
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center">Tidak ada data pegawai non-aktif</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-center">
            {{ $pegawais->links() }}
        </div>
    </div>
</div>
@endsection