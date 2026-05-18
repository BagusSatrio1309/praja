@extends('layouts.app')

@section('title', 'Detail DCU')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-stethoscope me-2"></i>Detail DCU - {{ $dcu->pegawai->nama_pegawai }}
                </h5>
                <div class="d-flex gap-2">
                    @if($dcu->tanggal->isToday())
                        <a href="{{ route('admin.dcus.edit', $dcu) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit me-1"></i>Edit
                        </a>
                    @endif
                    <a href="{{ route('admin.dcus.index') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                {{-- Status Badge dengan Info - DIPERBAIKI DI SINI --}}
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            {{-- Tampilkan Status Hasil --}}
                            <h4 class="mb-2">
                                <span class="badge fs-5 {{ $dcu->status_hasil === 'fit' ? 'bg-success' : 'bg-danger' }}">
                                    STATUS HASIL: {{ strtoupper($dcu->status_hasil) }}
                                </span>
                            </h4>
                            
                            {{-- Tampilkan Status Kelayakan Kerja --}}
                            <h5 class="mb-2">
                                @if($dcu->status_hasil === 'fit')
                                    <span class="badge bg-success fs-6">
                                        <i class="fas fa-check-circle me-1"></i>
                                        FIT TO WORK (LAYAK KERJA)
                                    </span>
                                @else
                                    <span class="badge bg-danger fs-6">
                                        <i class="fas fa-times-circle me-1"></i>
                                        UNFIT TO WORK (TIDAK LAYAK KERJA)
                                    </span>
                                @endif
                            </h5>
                            
                            <p class="text-muted mb-0">
                                @if($dcu->status_hasil == 'fit')
                                    ✅ Pegawai layak untuk bekerja
                                @else
                                    ❌ Pegawai tidak layak untuk bekerja hari ini
                                @endif
                            </p>
                        </div>
                        <div class="text-end">
                            <div class="badge bg-secondary mb-2">
                                Dicatat: {{ $dcu->created_at->format('d/m/Y H:i') }} WIB
                            </div>
                            @if($dcu->updated_at->ne($dcu->created_at))
                            <div class="badge bg-warning text-dark">
                                Diupdate: {{ $dcu->updated_at->format('d/m/Y H:i') }} WIB
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Info DCU dan Data Pegawai --}}
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card bg-light h-100">
                            <div class="card-body">
                                <h6 class="card-title">
                                    <i class="fas fa-clipboard-list me-2"></i>Informasi DCU
                                </h6>
                                <table class="table table-borderless table-sm">
                                    <tr>
                                        <td width="40%"><strong>No. ID Card</strong></td>
                                        <td>: {{ $dcu->pegawai_no_id_card }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tanggal</strong></td>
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
                                    @if($dcu->updated_at->ne($dcu->created_at))
                                    <tr>
                                        <td><strong>Terakhir diupdate</strong></td>
                                        <td>: {{ $dcu->updated_at->format('d F Y H:i') }} WIB</td>
                                    </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-light h-100">
                            <div class="card-body">
                                <h6 class="card-title">
                                    <i class="fas fa-user me-2"></i>Data Pegawai
                                </h6>
                                <div class="d-flex align-items-start">
                                    <img src="{{ $dcu->pegawai->photo ? asset('storage/photos/' . $dcu->pegawai->photo) : asset('images/default-avatar.png') }}" 
                                         alt="Foto" class="rounded-circle me-3" width="60" height="60"
                                         style="object-fit: cover;"
                                         onerror="this.src='{{ asset('images/default-avatar.png') }}'">
                                    <div class="flex-grow-1">
                                        <table class="table table-borderless table-sm">
                                            <tr>
                                                <td width="40%"><strong>No. ID Card</strong></td>
                                                <td>: {{ $dcu->pegawai->no_id_card }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Nama</strong></td>
                                                <td>: {{ $dcu->pegawai->nama_pegawai }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Jenis Kelamin</strong></td>
                                                <td>: {{ $dcu->pegawai->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Jabatan</strong></td>
                                                <td>: {{ $dcu->pegawai->jabatan->nama_jabatan ?? '-' }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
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
                            {{-- Tekanan Darah Sistolik --}}
                            <div class="col-md-6 col-lg-3 mb-3">
                                <div class="text-center p-3 border rounded bg-white h-100">
                                    <i class="fas fa-tint text-danger fa-2x mb-2"></i>
                                    <h5 class="mb-1 {{ $dcu->tekanan_darah_sistolik < 100 || $dcu->tekanan_darah_sistolik >= 140 ? 'text-danger' : 'text-success' }}">
                                        {{ $dcu->tekanan_darah_sistolik }}
                                    </h5>
                                    <p class="text-muted mb-1">mmHg</p>
                                    <small class="text-muted d-block">Sistolik</small>
                                    <div class="badge {{ $dcu->tekanan_darah_sistolik < 100 || $dcu->tekanan_darah_sistolik >= 140 ? 'bg-danger' : 'bg-success' }} mt-2">
                                        @if($dcu->tekanan_darah_sistolik < 100)
                                            Rendah
                                        @elseif($dcu->tekanan_darah_sistolik >= 140)
                                            Tinggi
                                        @else
                                            Normal
                                        @endif
                                    </div>
                                    <div class="mt-2">
                                        <small class="text-muted">Normal: 100-139 mmHg</small>
                                    </div>
                                </div>
                            </div>
                            
                            {{-- Tekanan Darah Diastolik --}}
                            <div class="col-md-6 col-lg-3 mb-3">
                                <div class="text-center p-3 border rounded bg-white h-100">
                                    <i class="fas fa-tint text-primary fa-2x mb-2"></i>
                                    <h5 class="mb-1 {{ $dcu->tekanan_darah_diastolik < 65 || $dcu->tekanan_darah_diastolik >= 90 ? 'text-danger' : 'text-success' }}">
                                        {{ $dcu->tekanan_darah_diastolik }}
                                    </h5>
                                    <p class="text-muted mb-1">mmHg</p>
                                    <small class="text-muted d-block">Diastolik</small>
                                    <div class="badge {{ $dcu->tekanan_darah_diastolik < 65 || $dcu->tekanan_darah_diastolik >= 90 ? 'bg-danger' : 'bg-success' }} mt-2">
                                        @if($dcu->tekanan_darah_diastolik < 65)
                                            Rendah
                                        @elseif($dcu->tekanan_darah_diastolik >= 90)
                                            Tinggi
                                        @else
                                            Normal
                                        @endif
                                    </div>
                                    <div class="mt-2">
                                        <small class="text-muted">Normal: 65-89 mmHg</small>
                                    </div>
                                </div>
                            </div>
                            
                            {{-- Suhu Tubuh --}}
                            <div class="col-md-6 col-lg-3 mb-3">
                                <div class="text-center p-3 border rounded bg-white h-100">
                                    <i class="fas fa-thermometer-half text-warning fa-2x mb-2"></i>
                                    <h5 class="mb-1 {{ $dcu->suhu < 35.7 || $dcu->suhu > 37.5 ? 'text-danger' : 'text-success' }}">
                                        {{ $dcu->suhu }}°C
                                    </h5>
                                    <p class="text-muted mb-1">Celsius</p>
                                    <small class="text-muted d-block">Suhu Tubuh</small>
                                    <div class="badge {{ $dcu->suhu < 35.7 || $dcu->suhu > 37.5 ? 'bg-danger' : 'bg-success' }} mt-2">
                                        @if($dcu->suhu < 35.7)
                                            Rendah
                                        @elseif($dcu->suhu > 37.5)
                                            Tinggi
                                        @else
                                            Normal
                                        @endif
                                    </div>
                                    <div class="mt-2">
                                        <small class="text-muted">Normal: 35.7 - 37.5°C</small>
                                    </div>
                                </div>
                            </div>
                            
                            {{-- Saturasi Oksigen --}}
                            <div class="col-md-6 col-lg-3 mb-3">
                                <div class="text-center p-3 border rounded bg-white h-100">
                                    <i class="fas fa-lungs text-info fa-2x mb-2"></i>
                                    <h5 class="mb-1 {{ $dcu->spo2 < 95 ? 'text-danger' : 'text-success' }}">
                                        {{ $dcu->spo2 }}%
                                    </h5>
                                    <p class="text-muted mb-1">Persentase</p>
                                    <small class="text-muted d-block">Saturasi Oksigen (SpO2)</small>
                                    <div class="badge {{ $dcu->spo2 < 95 ? 'bg-danger' : 'bg-success' }} mt-2">
                                        {{ $dcu->spo2 < 95 ? 'Rendah' : 'Normal' }}
                                    </div>
                                    <div class="mt-2">
                                        <small class="text-muted">Normal: ≥ 95%</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tindak Lanjut & Keterangan --}}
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
                    <div class="col-md-{{ $dcu->tindak_lanjut ? '6' : '12' }} mb-3">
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
                    
                    @if(!$dcu->tindak_lanjut && !$dcu->keterangan)
                    <div class="col-12 mb-3">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Tidak ada tindak lanjut atau keterangan khusus untuk pemeriksaan ini.
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Kesimpulan dan Rekomendasi dari Model - DIPERBAIKI DI SINI --}}
                <div class="card border-{{ $dcu->status_color }}">
                    <div class="card-header bg-{{ $dcu->status_color }} text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-clipboard-check me-2"></i>Kesimpulan dan Rekomendasi Medis
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                {{-- Kesimpulan Status Hasil --}}
                                <h6>Status Hasil Pemeriksaan:</h6>
                                <div class="alert alert-{{ $dcu->status_hasil === 'fit' ? 'success' : 'danger' }}">
                                    <strong>{{ strtoupper($dcu->status_hasil) }}</strong>
                                    <p class="mb-0 mt-2">
                                        {{ $dcu->getSummary() }}
                                    </p>
                                </div>
                                
                                @if($dcu->status_hasil === 'unfit')
                                    <h6 class="mt-3">Parameter Tidak Normal:</h6>
                                    <div class="alert alert-warning">
                                        <ul class="mb-0">
                                            @foreach($dcu->getAbnormalParameters() as $param)
                                                <li>
                                                    <strong>{{ $param['parameter'] }}:</strong> 
                                                    {{ $param['nilai'] }} {{ $param['satuan'] }} - 
                                                    <span class="text-danger">{{ $param['status'] }}</span>
                                                    <br><small class="text-muted">Range normal: {{ $param['normal_range'] }}</small>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-4">
                                <h6>Status Kelayakan Kerja:</h6>
                                @if($dcu->status_hasil === 'fit')
                                    <div class="alert alert-success">
                                        <div class="text-center">
                                            <i class="fas fa-check-circle fa-3x mb-2"></i>
                                            <h5 class="mb-2"><strong>FIT TO WORK</strong></h5>
                                            <h6 class="mb-2">LAYAK KERJA</h6>
                                            <small class="d-block">Semua parameter dalam batas normal</small>
                                        </div>
                                    </div>
                                @else
                                    <div class="alert alert-danger">
                                        <div class="text-center">
                                            <i class="fas fa-times-circle fa-3x mb-2"></i>
                                            <h5 class="mb-2"><strong>UNFIT TO WORK</strong></h5>
                                            <h6 class="mb-2">TIDAK LAYAK KERJA</h6>
                                            <small class="d-block">Ada parameter di luar batas normal</small>
                                        </div>
                                    </div>
                                    
                                    {{-- Tombol Cetak Surat untuk Status Tidak Layak Kerja --}}
                                    <div class="mt-3">
                                        <a href="{{ route('admin.dcus.suratIzin.pdf', [
                                            'pegawai' => $dcu->pegawai_no_id_card,
                                            'tanggal' => $dcu->tanggal->format('Y-m-d')
                                        ]) }}" 
                                        class="btn btn-danger btn-sm w-100" target="_blank">
                                            <i class="fas fa-file-medical me-1"></i>
                                            Cetak Surat Izin Tidak Kerja
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Rekomendasi Tindakan dari Model --}}
                        <div class="mt-4">
                            <h6>Rekomendasi Tindakan:</h6>
                            <div class="alert alert-{{ $dcu->status_color }}">
                                <ul class="mb-0">
                                    @foreach($dcu->getRekomendasiTindakan() as $rekomendasi)
                                        <li>{{ $rekomendasi }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        {{-- Penjelasan Perbedaan Status --}}
                        <div class="mt-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6><i class="fas fa-lightbulb me-2"></i>Penjelasan Status:</h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <strong>Status Hasil:</strong>
                                            <p class="small mb-0">Hasil pemeriksaan vital signs berdasarkan parameter medis. Menunjukkan apakah kondisi pegawai <strong>FIT</strong> atau <strong>UNFIT</strong>.</p>
                                        </div>
                                        <div class="col-md-6">
                                            <strong>Status Kelayakan Kerja:</strong>
                                            <p class="small mb-0">Interpretasi dari status hasil untuk menentukan apakah pegawai <strong>FIT TO WORK (Layak Kerja)</strong> atau <strong>UNFIT TO WORK (Tidak Layak Kerja)</strong>.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection