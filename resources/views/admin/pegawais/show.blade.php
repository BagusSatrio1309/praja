@extends('layouts.app')

@section('title', 'Detail Pegawai - ' . $pegawai->nama_pegawai)

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="fas fa-user me-2"></i>Detail Pegawai</h4>
        <div>
            <a href="{{ route('admin.pegawais.edit', $pegawai->no_id_card) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-edit me-1"></i>Edit
            </a>
            <a href="{{ route('admin.pegawais.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 text-center">
                <img src="{{ $pegawai->photo_url }}" class="img-fluid rounded-circle mb-3" 
                     style="width: 200px; height: 200px; object-fit: cover;" alt="Foto Pegawai">
            </div>
            <div class="col-md-9">
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <th width="200">No ID Card:</th>
                            <td>{{ $pegawai->no_id_card }}</td>
                        </tr>
                        <tr>
                            <th>Nama Pegawai:</th>
                            <td>{{ $pegawai->nama_pegawai }}</td>
                        </tr>
                        <tr>
                            <th>Status Pekerja:</th>
                            <td>
                                <span class="badge bg-{{ $pegawai->status_pekerja === 'shift' ? 'info' : 'success' }}">
                                    {{ $pegawai->status_pekerja_text }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Email:</th>
                            <td>{{ $pegawai->user->email ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Jenis Kelamin:</th>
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
                        </tr>
                        <tr>
                            <th>Jabatan:</th>
                            <td>{{ $pegawai->jabatan->nama_jabatan ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Kategori Pekerjaan:</th>
                            <td>
                                @if($pegawai->kategori_pekerjaan)
                                    <span class="badge bg-light text-dark">{{ $pegawai->kategori_pekerjaan }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Hak Akses:</th>
                            <td>
                                <span class="badge bg-{{ $pegawai->hak_akses === '1' ? 'danger' : 'secondary' }}">
                                    {{ $pegawai->hak_akses_text }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>User ID:</th>
                            <td>{{ $pegawai->user_id ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Dibuat:</th>
                            <td>{{ $pegawai->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Terakhir Diupdate:</th>
                            <td>{{ $pegawai->updated_at->format('d M Y H:i') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection