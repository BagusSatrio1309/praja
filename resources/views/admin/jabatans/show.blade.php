@extends('layouts.app')

@section('title', 'Detail Jabatan - ' . $jabatan->nama_jabatan)

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="fas fa-briefcase me-2"></i>{{ $jabatan->nama_jabatan }}</h4>
        <div>
            <a href="{{ route('admin.jabatans.edit', $jabatan) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-edit me-1"></i>Edit
            </a>
            <a href="{{ route('admin.jabatans.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <h6><strong>Nama Jabatan:</strong></h6>
                <p>{{ $jabatan->nama_jabatan }}</p>
            </div>
            <div class="col-md-6">
                <h6><strong>Jumlah Pegawai:</strong></h6>
                <p><span>{{ $pegawais->total() }} Pegawai</span></p>
            </div>
        </div>
        
        @if($jabatan->deskripsi)
        <div class="mb-4">
            <h6><strong>Deskripsi:</strong></h6>
            <p>{{ $jabatan->deskripsi }}</p>
        </div>
        @endif

        <h5 class="mb-3"><i class="fas fa-users me-2"></i>Daftar Pegawai</h5>
        
        @if($pegawais->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>No ID Card</th>
                        <th>Nama Pegawai</th>
                        <th>Jenis Kelamin</th>
                        <th>Hak Akses</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pegawais as $pegawai)
                    <tr>
                        <td>{{ $loop->iteration + ($pegawais->currentPage() - 1) * $pegawais->perPage() }}</td>
                        <td>
                            <img src="{{ $pegawai->photo_url }}" class="rounded-circle" width="40" height="40" alt="Photo">
                        </td>
                        <td>{{ $pegawai->no_id_card }}</td>
                        <td>{{ $pegawai->nama_pegawai }}</td>
                        <td>
                            <span class="badge bg-{{ $pegawai->jenis_kelamin === 'L' ? 'primary' : 'pink' }}">
                                {{ $pegawai->jenis_kelamin_text }}
                            </span>
                            <style>
                                .bg-pink {
                                    background-color: #e91e63 !important;
                                }
                            </style>  
                        </td>
                        <td>
                            <span class="badge bg-{{ $pegawai->hak_akses === '1' ? 'danger' : 'secondary' }}">
                                {{ $pegawai->hak_akses_text }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-center">
            {{ $pegawais->links() }}
        </div>
        @else
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>Belum ada pegawai untuk jabatan ini.
        </div>
        @endif
    </div>
</div>
@endsection