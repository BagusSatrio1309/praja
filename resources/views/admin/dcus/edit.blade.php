@extends('layouts.app')

@section('title', 'Edit DCU')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-edit me-2"></i>Edit Data Daily Check Up (DCU)
                    </h3>
                </div>

                <form action="{{ route('admin.dcus.update', $dcu) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        {{-- Error Handling --}}
                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong><i class="fas fa-exclamation-circle me-2"></i>Terdapat kesalahan:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        {{-- Info Kriteria --}}
                        {{-- <div class="alert alert-info mb-4">
                            <h6><i class="fas fa-info-circle me-2"></i>Kriteria Status DCU:</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <strong><span class="badge bg-success">FIT</span></strong>
                                    <ul class="small mt-1 mb-0">
                                        <li><strong>Tekanan Darah Sistolik:</strong> 100-139 mmHg</li>
                                        <li><strong>Tekanan Darah Diastolik:</strong> 65-89 mmHg</li>
                                        <li><strong>Suhu:</strong> 35.7 - 37.5°C</li>
                                        <li><strong>SpO2:</strong> ≥95%</li>
                                    </ul>
                                    <p class="small text-success mb-0 mt-1"><strong>→ Status: FIT TO WORK (Layak Bekerja)</strong></p>
                                </div>
                                <div class="col-md-6">
                                    <strong><span class="badge bg-danger">UNFIT</span></strong>
                                    <ul class="small mt-1 mb-0">
                                        <li>Jika salah satu parameter di luar range FIT</li>
                                        <li>Pegawai tidak layak bekerja</li>
                                        <li>Perlu evaluasi medis</li>
                                    </ul>
                                    <p class="small text-danger mb-0 mt-1"><strong>→ Status: UNFIT TO WORK (Tidak Layak Bekerja)</strong></p>
                                </div>
                            </div>
                        </div> --}}

                        {{-- Data Pegawai (Readonly) --}}
                        <div class="card border mb-4" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-user-check me-2"></i>Data Pegawai (Tidak dapat diubah)
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-2 text-center">
                                        <img src="{{ $dcu->pegawai->photo ? asset('storage/photos/' . $dcu->pegawai->photo) : asset('images/default-avatar.png') }}" 
                                             alt="Photo" class="rounded-circle img-fluid border" width="80" height="80"
                                             style="object-fit: cover;"
                                             onerror="this.src='{{ asset('images/default-avatar.png') }}'">
                                    </div>
                                    <div class="col-md-10">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <label class="form-label small">No ID Card</label>
                                                <input type="text" class="form-control form-control-sm" value="{{ $dcu->pegawai_no_id_card }}" readonly>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label small">Nama Pegawai</label>
                                                <input type="text" class="form-control form-control-sm" value="{{ $dcu->pegawai->nama_pegawai }}" readonly>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label small">Jabatan</label>
                                                <input type="text" class="form-control form-control-sm" value="{{ $dcu->pegawai->jabatan->nama_jabatan ?? '-' }}" readonly>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label small">Jenis Kelamin</label>
                                                <input type="text" class="form-control form-control-sm" value="{{ $dcu->pegawai->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Info DCU (Readonly) --}}
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <label class="form-label">
                                    <i class="fas fa-calendar me-1"></i>Tanggal Pemeriksaan
                                </label>
                                <input type="text" class="form-control" value="{{ $dcu->tanggal->format('d/m/Y') }}" readonly>
                                <small class="text-muted">Otomatis terisi tanggal hari ini</small>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">
                                    <i class="fas fa-clock me-1"></i>Jam Pemeriksaan
                                </label>
                                <input type="text" class="form-control" value="{{ $dcu->jam->format('H:i') }} WIB" readonly>
                                <small class="text-muted">Otomatis terisi jam saat menyimpan data</small>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">
                                    <i class="fas fa-history me-1"></i>Terakhir Update
                                </label>
                                <input type="text" class="form-control" value="{{ $dcu->updated_at->format('d/m/Y H:i') }}" readonly>
                            </div>
                        </div>

                        {{-- Status Saat Ini --}}
                        <div class="border border-{{ $dcu->status_color }} rounded p-3 mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0">
                                    <i class="fas fa-info-circle me-2"></i>Status Saat Ini
                                </h6>
                                <span class="badge fs-6 {{ $dcu->status_hasil === 'fit' ? 'bg-success' : 'bg-danger' }}">
                                    {{ strtoupper($dcu->status_hasil) }}
                                </span>
                            </div>
                            <div class="row small">
                                <div class="col-md-3">
                                    <strong>TD:</strong> {{ $dcu->tekanan_darah }} mmHg
                                    <span class="{{ ($dcu->tekanan_darah_sistolik >= 100 && $dcu->tekanan_darah_sistolik < 140 && $dcu->tekanan_darah_diastolik >= 65 && $dcu->tekanan_darah_diastolik < 90) ? 'text-success' : 'text-danger' }}">
                                        {{ ($dcu->tekanan_darah_sistolik >= 100 && $dcu->tekanan_darah_sistolik < 140 && $dcu->tekanan_darah_diastolik >= 65 && $dcu->tekanan_darah_diastolik < 90) ? '✓' : '✗' }}
                                    </span>
                                </div>
                                <div class="col-md-3">
                                    <strong>Suhu:</strong> {{ $dcu->suhu }}°C
                                    <span class="{{ ($dcu->suhu >= 35.7 && $dcu->suhu <= 37.5) ? 'text-success' : 'text-danger' }}">
                                        {{ ($dcu->suhu >= 35.7 && $dcu->suhu <= 37.5) ? '✓' : '✗' }}
                                    </span>
                                </div>
                                <div class="col-md-3">
                                    <strong>SpO2:</strong> {{ $dcu->spo2 }}%
                                    <span class="{{ ($dcu->spo2 >= 95) ? 'text-success' : 'text-danger' }}">
                                        {{ ($dcu->spo2 >= 95) ? '✓' : '✗' }}
                                    </span>
                                </div>
                                <div class="col-md-3">
                                    <strong>Kelayakan:</strong>
                                    @if($dcu->status_hasil === 'fit')
                                        <span class="text-success">✓ Fit to Work</span>
                                    @else
                                        <span class="text-danger">✗ Unfit to Work</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Hasil Pemeriksaan --}}
                        <hr>
                        <div class="card mb-4" style="border-left: 4px solid #ffc107;">
                            <div class="card-body">
                                <h5 class="mb-3 text-warning">
                                    <i class="fas fa-stethoscope me-2"></i>Edit Hasil Pemeriksaan Vital Signs
                                    @if(!$dcu->tanggal->isToday())
                                        <span class="badge bg-danger ms-2">TIDAK DAPAT DIEDIT</span>
                                    @endif
                                </h5>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="tekanan_darah_sistolik" class="form-label">
                                            <i class="fas fa-tint me-1 text-danger"></i>Tekanan Darah Sistolik (mmHg) <span class="text-danger">*</span>
                                        </label>
                                        <input type="number" name="tekanan_darah_sistolik" id="tekanan_darah_sistolik" 
                                               class="form-control @error('tekanan_darah_sistolik') is-invalid @enderror" 
                                               value="{{ old('tekanan_darah_sistolik', $dcu->tekanan_darah_sistolik) }}" 
                                               min="50" max="300" 
                                               {{ !$dcu->tanggal->isToday() ? 'readonly' : 'required' }}
                                               placeholder="Contoh: 120">
                                        @error('tekanan_darah_sistolik')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Range FIT: 100-139 mmHg</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="tekanan_darah_diastolik" class="form-label">
                                            <i class="fas fa-tint me-1 text-danger"></i>Tekanan Darah Diastolik (mmHg) <span class="text-danger">*</span>
                                        </label>
                                        <input type="number" name="tekanan_darah_diastolik" id="tekanan_darah_diastolik" 
                                               class="form-control @error('tekanan_darah_diastolik') is-invalid @enderror" 
                                               value="{{ old('tekanan_darah_diastolik', $dcu->tekanan_darah_diastolik) }}" 
                                               min="30" max="200" 
                                               {{ !$dcu->tanggal->isToday() ? 'readonly' : 'required' }}
                                               placeholder="Contoh: 80">
                                        @error('tekanan_darah_diastolik')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Range FIT: 65-89 mmHg</small>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="suhu" class="form-label">
                                            <i class="fas fa-thermometer-half me-1 text-warning"></i>Suhu Tubuh (°C) <span class="text-danger">*</span>
                                        </label>
                                        <input type="number" name="suhu" id="suhu" 
                                               step="0.1" 
                                               class="form-control @error('suhu') is-invalid @enderror" 
                                               value="{{ old('suhu', $dcu->suhu) }}" 
                                               min="30" max="45" 
                                               {{ !$dcu->tanggal->isToday() ? 'readonly' : 'required' }}
                                               placeholder="Contoh: 36.5">
                                        @error('suhu')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Range FIT: 35.7-37.5°C</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="spo2" class="form-label">
                                            <i class="fas fa-lungs me-1 text-info"></i>SpO2 (%) <span class="text-danger">*</span>
                                        </label>
                                        <input type="number" name="spo2" id="spo2" 
                                               class="form-control @error('spo2') is-invalid @enderror" 
                                               value="{{ old('spo2', $dcu->spo2) }}" 
                                               min="50" max="100" 
                                               {{ !$dcu->tanggal->isToday() ? 'readonly' : 'required' }}
                                               placeholder="Contoh: 98">
                                        @error('spo2')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Range FIT: ≥95%</small>
                                    </div>
                                </div>

                                @if($dcu->tanggal->isToday())
                                <div class="alert alert-warning">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Catatan:</strong> Status FIT/UNFIT akan ditentukan ulang otomatis oleh sistem berdasarkan nilai baru yang diinput.
                                </div>
                                @endif
                            </div>
                        </div>

                        {{-- Tindak Lanjut --}}
                        <div class="form-group mb-3">
                            <label for="tindak_lanjut" class="form-label">
                                <i class="fas fa-tasks me-1"></i>Tindak Lanjut
                                @if(!$dcu->tanggal->isToday())
                                    <span class="badge bg-secondary ms-2">READ ONLY</span>
                                @endif
                            </label>
                            <textarea name="tindak_lanjut" id="tindak_lanjut" 
                                      rows="3" 
                                      class="form-control @error('tindak_lanjut') is-invalid @enderror"
                                      placeholder="Masukkan tindak lanjut jika diperlukan..."
                                      maxlength="1000"
                                      {{ !$dcu->tanggal->isToday() ? 'readonly' : '' }}>{{ old('tindak_lanjut', $dcu->tindak_lanjut) }}</textarea>
                            @error('tindak_lanjut')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Opsional, maksimal 1000 karakter</small>
                        </div>

                        {{-- Keterangan --}}
                        {{-- <div class="form-group mb-3">
                            <label for="keterangan" class="form-label">
                                <i class="fas fa-sticky-note me-1"></i>Keterangan Tambahan
                                @if(!$dcu->tanggal->isToday())
                                    <span class="badge bg-secondary ms-2">READ ONLY</span>
                                @endif
                            </label>
                            <textarea name="keterangan" id="keterangan" 
                                      rows="3" 
                                      class="form-control @error('keterangan') is-invalid @enderror"
                                      placeholder="Masukkan keterangan tambahan..."
                                      maxlength="1000"
                                      {{ !$dcu->tanggal->isToday() ? 'readonly' : '' }}>{{ old('keterangan', $dcu->keterangan) }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Opsional, maksimal 1000 karakter</small>
                        </div> --}}
                    </div>

                    <div class="card-footer">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.dcus.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i> Batal
                            </a>
                            <div>
                                <a href="{{ route('admin.dcus.show', $dcu) }}" class="btn btn-info me-2">
                                    <i class="fas fa-eye me-1"></i> Lihat Detail
                                </a>
                                
                                @if($dcu->tanggal->isToday())
                                    <button type="submit" class="btn btn-warning">
                                        <i class="fas fa-save me-1"></i> Update Data DCU
                                    </button>
                                @else
                                    <button type="button" class="btn btn-secondary" disabled title="Edit tidak tersedia untuk DCU hari sebelumnya">
                                        <i class="fas fa-lock me-1"></i> Update Tidak Tersedia
                                    </button>
                                @endif
                            </div>
                        </div>
                        
                        @if(!$dcu->tanggal->isToday())
                            <div class="mt-3">
                                <div class="alert alert-warning mb-0">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Informasi:</strong> DCU ini dibuat pada {{ $dcu->tanggal->format('d F Y') }}, 
                                    sehingga tidak dapat diedit. Edit hanya diperbolehkan pada hari yang sama saat DCU dibuat 
                                    untuk menjaga integritas dan akurasi data kesehatan.
                                </div>
                            </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection