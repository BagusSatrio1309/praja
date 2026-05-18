@extends('layouts.app_pegawai')

@section('title', 'Detail DCU Saya')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-stethoscope me-2"></i>Detail DCU Saya - {{ $dcu->tanggal->format('d F Y') }}
                </h5>
                <div class="d-flex gap-2">
                    @if($dcu->tanggal->isToday())
                        <a href="{{ route('pegawai.dcus.edit', $dcu) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit me-1"></i>Edit
                        </a>
                    @endif
                    <a href="{{ route('pegawai.dcus.index') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>

            <div class="card-body">
                {{-- Status Badge dan Kelayakan Kerja --}}
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h4 class="mb-2">{!! $dcu->status_badge !!}</h4>
                            <span class="badge {{ in_array($dcu->status_hasil, ['normal', 'waspada']) ? 'bg-success' : 'bg-danger' }} fs-6">
                                {{ in_array($dcu->status_hasil, ['normal', 'waspada']) ? 'LAYAK KERJA' : 'TIDAK LAYAK KERJA' }}
                                @if($dcu->status_hasil == 'waspada')
                                    (dengan pengawasan)
                                @endif
                            </span>
                            
                            @if(in_array($dcu->status_hasil, ['peringatan', 'kritis']))
                                <div class="mt-2">
                                    <a href="{{ route('pegawai.dcus.surat-izin', $dcu) }}" class="btn btn-danger btn-sm" target="_blank">
                                        <i class="fas fa-file-medical me-1"></i>Cetak Surat Izin Tidak Kerja
                                    </a>
                                </div>
                            @endif
                        </div>
                        <div class="text-end">
                            <div class="badge bg-secondary mb-2">
                                {{ $dcu->created_at->format('d/m/Y H:i') }} WIB
                            </div>
                            @if($dcu->updated_at != $dcu->created_at)
                            <div class="badge bg-warning">
                                Update: {{ $dcu->updated_at->format('d/m/Y H:i') }}
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Informasi Pemeriksaan --}}
                <div class="card bg-light mb-4">
                    <div class="card-body">
                        <h6 class="card-title">
                            <i class="fas fa-clipboard-list me-2"></i>Informasi Pemeriksaan
                        </h6>
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless table-sm">
                                    <tr>
                                        <td width="40%"><strong>Tanggal</strong></td>
                                        <td>: {{ $dcu->tanggal->format('d F Y') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Jam</strong></td>
                                        <td>: {{ $dcu->jam->format('H:i') }} WIB</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Dicatat pada</strong></td>
                                        <td>: {{ $dcu->created_at->format('d F Y H:i') }} WIB</td>
                                    </tr>
                                    @if($dcu->updated_at != $dcu->created_at)
                                    <tr>
                                        <td><strong>Terakhir diupdate</strong></td>
                                        <td>: {{ $dcu->updated_at->format('d F Y H:i') }} WIB</td>
                                    </tr>
                                    @endif
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless table-sm">
                                    <tr>
                                        <td width="40%"><strong>Status</strong></td>
                                        <td>: {{ $dcu->tanggal->isToday() ? 'Hari Ini' : $dcu->tanggal->diffForHumans() }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Dapat Edit</strong></td>
                                        <td>: {{ $dcu->tanggal->isToday() ? 'Ya' : 'Tidak' }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Hasil Pemeriksaan Vital Signs --}}
                <div class="card bg-light mb-4">
                    <div class="card-body">
                        <h6 class="card-title mb-3">
                            <i class="fas fa-heartbeat me-2"></i>Hasil Pemeriksaan Vital Signs
                        </h6>
                        
                        <div class="row">
                            {{-- Tekanan Darah --}}
                            <div class="col-md-6 col-lg-3 mb-3">
                                @php $tdStatus = $dcu->getTekananDarahStatus(); @endphp
                                <div class="text-center p-3 border rounded bg-white h-100">
                                    <i class="fas fa-tint text-danger fa-2x mb-2"></i>
                                    <h5 class="mb-1 text-{{ $tdStatus['color'] }}">{{ $dcu->tekanan_darah }}</h5>
                                    <p class="text-muted mb-1">mmHg</p>
                                    <small class="text-muted d-block">Tekanan Darah</small>
                                    <div class="badge bg-{{ $tdStatus['color'] }} mt-2">{{ $tdStatus['label'] }}</div>
                                    <div class="mt-2">
                                        <small class="text-muted">Normal: 100-119 / 65-79</small>
                                    </div>
                                </div>
                            </div>
                            
                            {{-- Suhu Tubuh --}}
                            <div class="col-md-6 col-lg-3 mb-3">
                                @php $suhuStatus = $dcu->getSuhuStatus(); @endphp
                                <div class="text-center p-3 border rounded bg-white h-100">
                                    <i class="fas fa-thermometer-half text-warning fa-2x mb-2"></i>
                                    <h5 class="mb-1 text-{{ $suhuStatus['color'] }}">{{ $dcu->suhu }}°C</h5>
                                    <p class="text-muted mb-1">Celsius</p>
                                    <small class="text-muted d-block">Suhu Tubuh</small>
                                    <div class="badge bg-{{ $suhuStatus['color'] }} mt-2">{{ $suhuStatus['label'] }}</div>
                                    <div class="mt-2">
                                        <small class="text-muted">Normal: 35.7 - 37.5°C</small>
                                    </div>
                                </div>
                            </div>
                            
                            {{-- Saturasi Oksigen --}}
                            <div class="col-md-6 col-lg-3 mb-3">
                                @php $spo2Status = $dcu->getSpo2Status(); @endphp
                                <div class="text-center p-3 border rounded bg-white h-100">
                                    <i class="fas fa-lungs text-info fa-2x mb-2"></i>
                                    <h5 class="mb-1 text-{{ $spo2Status['color'] }}">{{ $dcu->spo2 }}%</h5>
                                    <p class="text-muted mb-1">Persentase</p>
                                    <small class="text-muted d-block">Saturasi Oksigen</small>
                                    <div class="badge bg-{{ $spo2Status['color'] }} mt-2">{{ $spo2Status['label'] }}</div>
                                    <div class="mt-2">
                                        <small class="text-muted">Normal: ≥95%</small>
                                    </div>
                                </div>
                            </div>
                            
                            {{-- Status Overall --}}
                            <div class="col-md-6 col-lg-3 mb-3">
                                <div class="text-center p-3 border rounded bg-white h-100">
                                    @php
                                        $statusIcon = [
                                            'normal' => ['check-circle', 'success'],
                                            'waspada' => ['exclamation-triangle', 'warning'],
                                            'peringatan' => ['exclamation-triangle', 'warning'],
                                            'kritis' => ['times-circle', 'danger']
                                        ][$dcu->status_hasil] ?? ['question-circle', 'secondary'];
                                    @endphp
                                    <i class="fas fa-{{ $statusIcon[0] }} text-{{ $statusIcon[1] }} fa-2x mb-2"></i>
                                    <h6 class="mb-1">{{ $dcu->status_label }}</h6>
                                    <small class="text-muted d-block">Status Keseluruhan</small>
                                    {!! $dcu->status_badge !!}
                                    <div class="mt-2">
                                        <small class="text-muted">
                                            @if($dcu->status_hasil == 'normal')
                                                Kondisi optimal
                                            @elseif($dcu->status_hasil == 'waspada')
                                                Perlu perhatian
                                            @elseif($dcu->status_hasil == 'peringatan')
                                                Butuh penanganan
                                            @else
                                                Kondisi darurat
                                            @endif
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tindak Lanjut & Keterangan --}}
                @if($dcu->tindak_lanjut || $dcu->keterangan)
                <div class="row">
                    @if($dcu->tindak_lanjut)
                    <div class="col-md-6 mb-3">
                        <div class="card bg-light h-100">
                            <div class="card-body">
                                <h6 class="card-title">
                                    <i class="fas fa-tasks me-2"></i>Tindak Lanjut
                                </h6>
                                <p class="card-text">{{ $dcu->tindak_lanjut }}</p>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    @if($dcu->keterangan)
                    <div class="col-md-6 mb-3">
                        <div class="card bg-light h-100">
                            <div class="card-body">
                                <h6 class="card-title">
                                    <i class="fas fa-sticky-note me-2"></i>Keterangan Tambahan
                                </h6>
                                <p class="card-text">{{ $dcu->keterangan }}</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
                @endif

                {{-- Kesimpulan dan Rekomendasi Medis --}}
                <div class="card border-{{ $dcu->status_color }}">
                    <div class="card-header bg-{{ $dcu->status_color }} text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-clipboard-check me-2"></i>Kesimpulan dan Rekomendasi Medis
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h6>Kesimpulan:</h6>
                                <p>{{ $dcu->getStatusKeteranganAttribute() }}</p>
                            </div>
                            <div class="col-md-4">
                                <h6>Status Kelayakan Kerja:</h6>
                                @if(in_array($dcu->status_hasil, ['normal', 'waspada']))
                                    <div class="alert alert-success">
                                        <i class="fas fa-check-circle me-2"></i>
                                        <strong>LAYAK KERJA</strong>
                                        @if($dcu->status_hasil == 'waspada')
                                            <small class="d-block">*Dengan pengawasan</small>
                                        @endif
                                    </div>
                                @else
                                    <div class="alert alert-danger">
                                        <i class="fas fa-times-circle me-2"></i>
                                        <strong>TIDAK LAYAK KERJA</strong>
                                        <small class="d-block">*Memerlukan penanganan medis</small>
                                        @if($dcu->status_hasil == 'kritis')
                                            <hr>
                                            <div class="text-center">
                                                <i class="fas fa-exclamation-triangle fa-2x text-danger"></i>
                                                <div class="fw-bold text-danger mt-2">DARURAT MEDIS</div>
                                                <small>Segera cari bantuan medis!</small>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Rekomendasi Tindakan --}}
                        <div class="mt-4">
                            <h6>Rekomendasi Tindakan Spesifik:</h6>
                            <div class="alert alert-{{ $dcu->status_color }}">
                                <ul class="mb-0">
                                    @foreach($dcu->getRekomendasiTindakan() as $rekomendasi)
                                        <li>{{ $rekomendasi }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection