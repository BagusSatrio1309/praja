{{-- File: resources/views/admin/jadwal-pegawai/jenis_shift/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Jenis Shift')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-clock me-2"></i>Jenis Shift</h2>
    <a href="{{ route('admin.jenis-shift.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Tambah Jenis Shift
    </a>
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
                        <th>Kode Shift</th>
                        <th>Nama Shift</th>
                        <th>Jam Mulai</th>
                        <th>Jam Selesai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jenisShift as $shift)
                    <tr>
                        <td>{{ $loop->iteration + ($jenisShift->currentPage() - 1) * $jenisShift->perPage() }}</td>
                        <td>{{ $shift->jabatan->nama_jabatan}}</td>
                        <td><span>{{ $shift->kode_shift }}</span></td>
                        <td>{{ $shift->nama_shift }}</td>
                        <td>{{ $shift->jam_mulai ? \Carbon\Carbon::parse($shift->jam_mulai)->format('H:i') : '-' }}</td>
                        <td>{{ $shift->jam_selesai ? \Carbon\Carbon::parse($shift->jam_selesai)->format('H:i') : '-' }}</td>
                        <td>
                            <div class="btn-group" role="group">
                                {{-- <a href="{{ route('admin.jenis-shift.show', $shift->id) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a> --}}
                                <a href="{{ route('admin.jenis-shift.edit', $shift->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.jenis-shift.destroy', $shift) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus jenis shift {{ $shift->nama_shift }} ({{ $shift->kode_shift }})?')">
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
                        <td colspan="7" class="text-center">Tidak ada data jenis shift</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-center">
            {{ $jenisShift->links() }}
        </div>
    </div>
</div>
@endsection