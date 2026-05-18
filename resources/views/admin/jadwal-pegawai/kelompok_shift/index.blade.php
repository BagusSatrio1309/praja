@extends('layouts.app')

@section('title', 'Kelompok Shift')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-users-cog me-2"></i>Kelompok Shift</h2>
    <div>
        <a href="{{ route('admin.kelompok-shift.swap-form') }}" class="btn btn-warning me-2">
            <i class="fas fa-exchange-alt me-2"></i>Swap Pegawai
        </a>
        <a href="{{ route('admin.kelompok-shift.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Tambah Kelompok
        </a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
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
                        <th>Jabatan</th>
                        <th class="ps-4">Nama Kelompok</th>
                        <th>Jumlah Anggota</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kelompokShift as $kelompok)
                    <tr>
                        <td>{{ $loop->iteration + ($kelompokShift->currentPage() - 1) * $kelompokShift->perPage() }}</td>
                        <td>{{ $kelompok->jabatan->nama_jabatan ?? '-' }}</td>
                        <td class="ps-4">{{ $kelompok->nama_kelompok }}</td>
                        <td><span>{{ $kelompok->pegawai_count }} Pegawai</span></td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.kelompok-shift.show', $kelompok->id) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.kelompok-shift.edit', $kelompok->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.kelompok-shift.destroy', $kelompok) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus kelompok {{ $kelompok->nama_kelompok }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada data kelompok shift</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-center">
            {{ $kelompokShift->links() }}
        </div>
    </div>
</div>
@endsection