@extends('layouts.app_pegawai')

@section('title', 'Lembur Saya')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-clock me-2"></i>Lembur Saya</h4>
            </div>
            <div class="card-body">
                {{-- @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {!! session('success') !!}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-times-circle me-2"></i>
                    {!! session('error') !!}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif --}}

                <!-- Info Box -->
                <div class="alert alert-info mb-4">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Panduan Lembur:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Anda hanya bisa <strong>mulai lembur</strong> pada tanggal yang ditugaskan dan di luar jam kerja</li>
                        <li>Anda hanya bisa <strong>selesai lembur</strong> pada hari yang sama saat memulai</li>
                        <li>Pastikan Anda mengklik tombol <strong>"Mulai Lembur"</strong> saat akan mulai dan <strong>"Selesai Lembur"</strong> saat selesai</li>
                    </ul>
                </div>
 
                <!-- Tabel Lembur -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">Tanggal</th>
                                <th width="12%">Status</th>
                                <th width="12%">Mulai</th>
                                <th width="12%">Selesai</th>
                                <th width="15%">Durasi</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lemburs as $index => $lembur)
                            <tr>
                                <td class="text-center">{{ $lemburs->firstItem() + $index }}</td>
                                <td>{{ \Carbon\Carbon::parse($lembur->tanggal)->format('d/m/Y') }}</td>
                                <td class="text-center">{!! $lembur->status_badge !!}</td>
                                <td class="text-center">
                                    @if($lembur->mulai_lembur)
                                        <span class="badge bg-success">{{ \Carbon\Carbon::parse($lembur->mulai_lembur)->format('H:i') }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($lembur->selesai_lembur)
                                        <span class="badge bg-success">{{ \Carbon\Carbon::parse($lembur->selesai_lembur)->format('H:i') }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($lembur->status === 'selesai')
                                        <span class="badge bg-info">{{ $lembur->durasi_lembur_format }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($lembur->bisaDimulai())
                                        <!-- Tombol Mulai Lembur -->
                                        <form action="{{ route('pegawai.lembur.mulai', $lembur->id) }}" 
                                              method="POST" 
                                              style="display: inline;"
                                              onsubmit="return confirm('Apakah Anda yakin ingin mulai lembur sekarang?')">
                                            @csrf
                                            <button type="submit" class="btn btn-primary btn-sm">
                                                <i class="fas fa-play me-1"></i>Mulai Lembur
                                            </button>
                                        </form>
                                    @elseif($lembur->bisaDiselesaikan())
                                        <!-- Tombol Selesai Lembur -->
                                        <form action="{{ route('pegawai.lembur.selesai', $lembur->id) }}" 
                                              method="POST" 
                                              style="display: inline;"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menyelesaikan lembur sekarang?')">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm">
                                                <i class="fas fa-stop me-1"></i>Selesai Lembur
                                            </button>
                                        </form>
                                    @elseif($lembur->status === 'selesai')
                                        <span class="badge bg-secondary">Selesai</span>
                                    @else
                                        <span class="text-muted">Menunggu tanggal</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Anda belum memiliki penugasan lembur</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-3">
                    {{ $lemburs->links() }}
                </div>
            </div>
        </div>

        <!-- Card Info Tambahan -->
        <div class="card mt-3">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Penting!</h5>
            </div>
            <div class="card-body">
                <ul class="mb-0">
                    <li>Pastikan Anda <strong>mengklik tombol "Mulai Lembur"</strong> saat akan memulai lembur</li>
                    <li>Pastikan Anda <strong>mengklik tombol "Selesai Lembur"</strong> saat lembur selesai</li>
                    <li>Lembur hanya bisa dilakukan <strong>di luar jam kerja</strong> Anda</li>
                    <li>Jika Anda sedang <strong>libur</strong>, Anda bisa lembur kapan saja</li>
                    <li>Tombol hanya akan muncul pada <strong>tanggal yang ditugaskan</strong></li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection