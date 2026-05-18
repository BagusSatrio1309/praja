@extends('layouts.app')

@section('title', 'Tambah DCU')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-plus-circle me-2"></i>Tambah Data Daily Check Up (DCU)
                    </h3>
                </div>

                <form action="{{ route('admin.dcus.store') }}" method="POST">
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

                        {{-- Pilih Pegawai --}}
                        <div class="form-group mb-4">
                            <label for="no_id_card" class="form-label">
                                <i class="fas fa-user me-1"></i>Pilih Pegawai <span class="text-danger">*</span>
                            </label>
                            <select name="no_id_card" id="no_id_card" class="form-select @error('no_id_card') is-invalid @enderror" required>
                                <option value="">-- Pilih Pegawai --</option>
                                @forelse($pegawais as $pegawai)
                                    @php
                                        $statusInfo = $pegawai->status_dcu_info ?? null;
                                        $disabled = '';
                                        $badge = '';
                                        $optionClass = '';
                                        
                                        if ($statusInfo) {
                                            // Disable jika sudah DCU
                                            if ($statusInfo['status'] === 'fit' || $statusInfo['status'] === 'unfit') {
                                                $disabled = 'disabled';
                                                $badge = ' [SUDAH DCU - ' . strtoupper($statusInfo['status']) . ']';
                                                $optionClass = 'text-muted';
                                            }
                                            // Info tambahan untuk status lain
                                            elseif ($statusInfo['status'] === 'libur') {
                                                $badge = ' [LIBUR]';
                                                $optionClass = 'text-info';
                                            }
                                            elseif (in_array($statusInfo['status'], ['sakit', 'izin', 'cuti', 'dinas'])) {
                                                $badge = ' [' . strtoupper($statusInfo['label']) . ']';
                                                $optionClass = 'text-warning';
                                            }
                                        }
                                    @endphp
                                    <option value="{{ $pegawai->no_id_card }}" 
                                            {{ old('no_id_card') == $pegawai->no_id_card ? 'selected' : '' }}
                                            {{ $disabled }}
                                            class="{{ $optionClass }}">
                                        {{ $pegawai->no_id_card }} - {{ $pegawai->nama_pegawai }} ({{ $pegawai->jabatan->nama_jabatan ?? '-' }}){{ $badge }}
                                    </option>
                                @empty
                                    <option value="" disabled>Tidak ada data pegawai</option>
                                @endforelse
                            </select>
                            @error('no_id_card')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">
                                <i class="fas fa-exclamation-circle me-1"></i>
                                Pegawai yang sudah DCU hari ini tidak dapat dipilih. Pegawai dengan badge khusus (Libur/Sakit/dll) dapat dipilih jika diperlukan.
                            </small>
                        </div>

                        {{-- Alert Info Berdasarkan Old Input --}}
                        @if(old('no_id_card'))
                            @php
                                $selectedPegawai = $pegawais->firstWhere('no_id_card', old('no_id_card'));
                                $statusInfo = $selectedPegawai->status_dcu_info ?? null;
                            @endphp
                            
                            @if($statusInfo && $statusInfo['status'] === 'libur')
                                <div class="alert alert-info alert-dismissible fade show mb-4">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Info:</strong> Pegawai ini sedang <strong>LIBUR</strong> hari ini. 
                                    Namun Anda tetap dapat menginput DCU jika diperlukan.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @elseif($statusInfo && in_array($statusInfo['status'], ['sakit', 'izin', 'cuti', 'dinas']))
                                <div class="alert alert-warning alert-dismissible fade show mb-4">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <strong>Peringatan:</strong> Pegawai ini tercatat <strong>{{ strtoupper($statusInfo['label']) }}</strong> pada presensi hari ini. 
                                    Sebaiknya tidak perlu DCU, kecuali ada kebutuhan khusus.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif
                        @endif

                        {{-- Info Otomatis --}}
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

                        {{-- Form Vital Signs --}}
                        <div class="card mb-4" style="border-left: 4px solid #007bff;">
                            <div class="card-body">
                                <h5 class="mb-3 text-primary">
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
                                               required>
                                        @error('spo2')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Range FIT: ≥95%</small>
                                    </div>
                                </div>

                                <div class="alert alert-warning">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Catatan:</strong> Status hasil (FIT/UNFIT) akan ditentukan otomatis oleh sistem berdasarkan hasil pemeriksaan yang diinput.
                                </div>
                            </div>
                        </div>

                        {{-- Tindak Lanjut --}}
                        <div class="form-group mb-3">
                            <label for="tindak_lanjut" class="form-label">
                                <i class="fas fa-tasks me-1"></i>Tindak Lanjut
                            </label>
                            <textarea name="tindak_lanjut" id="tindak_lanjut" 
                                      rows="3" 
                                      class="form-control @error('tindak_lanjut') is-invalid @enderror"
                                      placeholder="Masukkan tindak lanjut jika diperlukan..."
                                      maxlength="1000">{{ old('tindak_lanjut') }}</textarea>
                            @error('tindak_lanjut')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Opsional, maksimal 1000 karakter</small>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.dcus.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Simpan Data DCU
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection