@extends('layouts.app')

@section('title', 'Data Pegawai')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-users me-2"></i>Data Pegawai Aktif</h2>
    <div>
        <a href="{{ route('admin.pegawais.riwayat') }}" class="btn btn-secondary me-2">
            <i class="fas fa-history me-2"></i>Riwayat Pegawai Non-Aktif
        </a>
        <a href="{{ route('admin.pegawais.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Tambah Pegawai
        </a>
    </div>
</div>

{{-- @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif --}}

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
                        <th>Status Pekerja</th>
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
                            <span class="badge bg-{{ $pegawai->status_pekerja === 'shift' ? 'info' : 'success' }}">
                                {{ $pegawai->status_pekerja_text }}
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
                                <a href="{{ route('admin.pegawais.edit', $pegawai->no_id_card) }}" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.pegawais.nonaktifkan', $pegawai->no_id_card) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menonaktifkan pegawai {{ $pegawai->nama_pegawai }}?\n\nPegawai akan dipindahkan ke Riwayat Non-Aktif.')">
                                    @csrf
                                    @method('POST')
                                    <input type="hidden" name="_method" value="PATCH">
                                    <button type="submit" class="btn btn-secondary btn-sm" title="Non-aktifkan">
                                        <i class="fas fa-user-times"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center">Tidak ada data pegawai aktif</td>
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