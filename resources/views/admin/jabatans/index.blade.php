@extends('layouts.app')

@section('title', 'Data Jabatan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-briefcase me-2"></i>Data Jabatan</h2>
    <a href="{{ route('admin.jabatans.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Tambah Jabatan
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Jabatan</th>
                        <th>Jumlah Pegawai</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jabatans as $jabatan)
                    <tr>
                        <td>{{ $loop->iteration + ($jabatans->currentPage() - 1) * $jabatans->perPage() }}</td>
                        <td>{{ $jabatan->nama_jabatan }}</td>
                        <td>
                            <span >{{ $jabatan->pegawais_count ?? $jabatan->pegawais->count() }} Pegawai</span>
                        </td>
                        <td>{{ Str::limit($jabatan->deskripsi, 50) ?? '-' }}</td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.jabatans.show', $jabatan) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.jabatans.edit', $jabatan) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.jabatans.destroy', $jabatan) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus jabatan ini?')">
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
                        <td colspan="5" class="text-center">Tidak ada data jabatan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-center">
            {{ $jabatans->links() }}
        </div>
    </div>
</div>
@endsection