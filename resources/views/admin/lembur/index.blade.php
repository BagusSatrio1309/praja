@extends('layouts.app')

@section('title', 'Data Lembur')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="fas fa-clock me-2"></i>Lembur</h4>
                <a href="{{ route('admin.lembur.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Buat Penugasan Lembur
                </a>
            </div>
            <div class="card-body">
                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-times-circle me-2"></i>
                    {!! session('error') !!}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <!-- Filter -->
                <form method="GET" action="{{ route('admin.lembur.index') }}" class="mb-3">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">Filter Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" 
                                   value="{{ $tanggal }}" 
                                   onchange="this.form.submit()">
                        </div>
                    </div>
                </form>

                <!-- Info Box -->
                <div class="alert alert-info mb-3">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Keterangan Status:</strong>
                    <ul class="mb-0 mt-2">
                        <li><span class="badge bg-warning">Menunggu</span> - Pegawai belum mulai lembur</li>
                        <li><span class="badge bg-primary">Sedang Lembur</span> - Pegawai sedang dalam masa lembur</li>
                        <li><span class="badge bg-success">Selesai</span> - Lembur sudah selesai</li>
                    </ul>
                </div>

                <!-- Tabel Lembur -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th width="5%">No</th>
                                <th width="12%">Tanggal</th>
                                <th width="10%">No ID Card</th>
                                <th width="18%">Nama Pegawai</th>
                                <th width="12%">Jabatan</th>
                                <th width="10%">Status</th>
                                <th width="10%">Mulai</th>
                                <th width="10%">Selesai</th>
                                <th width="10%">Durasi</th>
                                <th width="8%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lembur as $index => $item)
                            <tr>
                                <td class="text-center">{{ $lembur->firstItem() + $index }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                                <td>{{ $item->pegawai->no_id_card }}</td>
                                <td>{{ $item->pegawai->nama_pegawai }}</td>
                                <td>{{ $item->pegawai->jabatan->nama_jabatan ?? '-' }}</td>
                                <td class="text-center">{!! $item->status_badge !!}</td>
                                <td class="text-center">
                                    @if($item->mulai_lembur)
                                        <span class="badge bg-success">{{ \Carbon\Carbon::parse($item->mulai_lembur)->format('H:i') }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($item->selesai_lembur)
                                        <span class="badge bg-success">{{ \Carbon\Carbon::parse($item->selesai_lembur)->format('H:i') }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($item->status === 'selesai')
                                        <span class="badge bg-info">{{ $item->durasi_lembur_format }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('admin.lembur.destroy', $item->id) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Yakin ingin menghapus penugasan lembur ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" 
                                                title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Tidak ada data lembur</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-3">
                    {{ $lembur->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection