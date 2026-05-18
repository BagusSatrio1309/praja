@extends('layouts.app_pegawai')

@section('title', 'Input DCU Saya')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-user-check me-2"></i>Input Daily Check Up (DCU) Saya
                    </h3>
                </div>

                <form action="{{ route('pegawai.dcus.store') }}" method="POST">
                    @csrf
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
                        @if(isset($statusInfo))
                            @if($statusInfo['status'] === 'libur')
                                <div class="alert alert-info alert-dismissible fade show" role="alert">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Info:</strong> Anda sedang <strong>LIBUR</strong> hari ini berdasarkan jadwal kerja. 
                                    Namun Anda tetap dapat melakukan DCU jika diperlukan.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @elseif(in_array($statusInfo['status'], ['sakit', 'izin', 'cuti', 'dinas']))
                                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <strong>Perhatian:</strong> Status presensi Anda hari ini tercatat sebagai 
                                    <strong>{{ $statusInfo['label'] }}</strong>. DCU tidak diperlukan untuk status ini, 
                                    namun tetap dapat dilakukan jika ada kebutuhan khusus.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif
                        @endif

                        {{-- Info Waktu --}}
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-calendar me-1"></i>Tanggal Pemeriksaan
                                </label>
                                <input type="text" class="form-control" value="{{ date('d/m/Y') }}" readonly>
                                <small class="text-muted">Otomatis terisi tanggal hari ini</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-clock me-1"></i>Jam Pemeriksaan
                                </label>
                                <input type="text" class="form-control" value="{{ date('H:i') }} WIB" readonly>
                                <small class="text-muted">Otomatis terisi jam saat menyimpan data</small>
                            </div>
                        </div>

                        {{-- Info Penting --}}
                        <div class="alert alert-info mb-4">
                            <h6><i class="fas fa-info-circle me-2"></i>Informasi Penting:</h6>
                            <ul class="mb-0 small">
                                <li>Anda hanya dapat melakukan DCU <strong>1 kali per hari</strong></li>
                                <li>Pastikan data yang diinput adalah <strong>akurat dan benar</strong></li>
                                <li>Data ini akan menentukan <strong>kelayakan kerja</strong> Anda hari ini</li>
                                <li>Status hasil (FIT/UNFIT) akan ditentukan otomatis oleh sistem</li>
                            </ul>
                        </div>

                        {{-- Form Vital Signs --}}
                        <div class="card mb-4" style="border-left: 4px solid #28a745;">
                            <div class="card-body">
                                <h5 class="mb-3 text-success">
                                    <i class="fas fa-stethoscope me-2"></i>Hasil Pemeriksaan Vital Signs
                                </h5>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="tekanan_darah_sistolik" class="form-label">
                                            <i class="fas fa-tint me-1 text-danger"></i>Tekanan Darah Sistolik (mmHg) <span class="text-danger">*</span>
                                        </label>
                                        <input type="number" name="tekanan_darah_sistolik" id="tekanan_darah_sistolik" 
                                               class="form-control @error('tekanan_darah_sistolik') is-invalid @enderror" 
                                               value="{{ old('tekanan_darah_sistolik') }}" 
                                               min="50" max="300" 
                                               {{-- placeholder="Contoh: 120" --}}
                                               required>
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
                                               value="{{ old('tekanan_darah_diastolik') }}" 
                                               min="30" max="200" 
                                               {{-- placeholder="Contoh: 80" --}}
                                               required>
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
                                               value="{{ old('suhu') }}" 
                                               min="30" max="45" 
                                               {{-- placeholder="Contoh: 36.5" --}}
                                               required>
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
                                               value="{{ old('spo2') }}" 
                                               min="50" max="100" 
                                               {{-- placeholder="Contoh: 98" --}}
                                               required>
                                        @error('spo2')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Range FIT: ≥95%</small>
                                    </div>
                                </div>

                                <div class="alert alert-warning">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Catatan:</strong> Status hasil (FIT/UNFIT) akan ditentukan otomatis oleh sistem berdasarkan hasil pemeriksaan yang Anda input.
                                </div>
                            </div>
                        </div>

                        {{-- Pernyataan --}}
                        <div class="alert alert-light border">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="pernyataan" required>
                                <label class="form-check-label" for="pernyataan">
                                    <i class="fas fa-hand-paper me-2 text-warning"></i>
                                    <strong>Pernyataan:</strong> Saya dengan ini menyatakan bahwa data yang saya inputkan adalah <strong>benar dan akurat</strong> 
                                    sesuai dengan kondisi kesehatan saya saat ini. Saya memahami bahwa data ini akan digunakan untuk 
                                    menentukan kelayakan kerja saya hari ini.
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('pegawai.dcus.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-1"></i> Simpan Data DCU Saya
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection