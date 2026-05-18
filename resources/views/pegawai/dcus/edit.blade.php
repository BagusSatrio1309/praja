@extends('layouts.app_pegawai')

@section('title', 'Edit DCU Saya')

@push('styles')
<style>
    .vital-signs-card {
        border-left: 4px solid #28a745;
    }
    
    .form-control:focus {
        border-color: #28a745;
        box-shadow: 0 0 0 0.2rem rgba(40,167,69,.25);
    }
    
    .current-status {
        border: 2px solid;
        border-radius: 10px;
        padding: 15px;
        margin: 15px 0;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-user-edit me-2"></i>Edit DCU Saya - {{ $dcu->tanggal->format('d F Y') }}
                    </h4>
                    <small>Anda dapat mengedit data DCU hanya pada hari yang sama saat pembuatan</small>
                </div>

                <form action="{{ route('pegawai.dcus.update', $dcu) }}" method="POST" id="dcuEditSelfForm">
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

                        {{-- Info DCU (Readonly) --}}
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <label class="form-label">
                                    <i class="fas fa-calendar me-1"></i>Tanggal Pemeriksaan
                                </label>
                                <input type="text" class="form-control" value="{{ $dcu->tanggal->format('d/m/Y') }}" readonly>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">
                                    <i class="fas fa-clock me-1"></i>Jam Pemeriksaan
                                </label>
                                <input type="text" class="form-control" value="{{ $dcu->jam->format('H:i') }} WIB" readonly>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">
                                    <i class="fas fa-history me-1"></i>Terakhir Update
                                </label>
                                <input type="text" class="form-control" value="{{ $dcu->updated_at->format('d/m/Y H:i') }}" readonly>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">
                                    <i class="fas fa-edit me-1"></i>Status Edit
                                </label>
                                <input type="text" class="form-control text-success fw-bold" 
                                       value="{{ $dcu->tanggal->isToday() ? 'DAPAT DIEDIT' : 'TERKUNCI' }}" readonly>
                            </div>
                        </div>

                        {{-- Status Saat Ini --}}
                        <div class="current-status border-{{ $dcu->status_color }}">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0">
                                    <i class="fas fa-info-circle me-2"></i>Status DCU Saat Ini
                                </h6>
                                <div>
                                    {!! $dcu->status_badge !!}
                                    <span class="badge {{ in_array($dcu->status_hasil, ['normal', 'waspada']) ? 'bg-success' : 'bg-danger' }} ms-2">
                                        {{ in_array($dcu->status_hasil, ['normal', 'waspada']) ? 'LAYAK KERJA' : 'TIDAK LAYAK KERJA' }}
                                    </span>
                                </div>
                            </div>
                            <div class="row small">
                                <div class="col-md-3">
                                    <strong>TD:</strong> {{ $dcu->tekanan_darah }} mmHg
                                    <span class="{{ $dcu->isTekananDarahNormal() ? 'text-success' : 'text-danger' }}">
                                        {{ $dcu->isTekananDarahNormal() ? '✓' : '✗' }}
                                    </span>
                                </div>
                                <div class="col-md-3">
                                    <strong>Suhu:</strong> {{ $dcu->suhu }}°C
                                    <span class="{{ $dcu->isSuhuNormal() ? 'text-success' : 'text-danger' }}">
                                        {{ $dcu->isSuhuNormal() ? '✓' : '✗' }}
                                    </span>
                                </div>
                                <div class="col-md-3">
                                    <strong>SpO2:</strong> {{ $dcu->spo2 }}%
                                    <span class="{{ $dcu->isSpo2Normal() ? 'text-success' : 'text-danger' }}">
                                        {{ $dcu->isSpo2Normal() ? '✓' : '✗' }}
                                    </span>
                                </div>
                                <div class="col-md-3">
                                    <strong>Klasifikasi:</strong> {{ $dcu->getKlasifikasiTekananDarah() }}
                                </div>
                            </div>
                        </div>

                        {{-- Edit Restriction Warning --}}
                        @if(!$dcu->tanggal->isToday())
                            <div class="alert alert-warning">
                                <i class="fas fa-lock me-2"></i>
                                <strong>Tidak Dapat Diedit:</strong> DCU ini dibuat pada {{ $dcu->tanggal->format('d F Y') }}, 
                                sehingga tidak dapat diedit lagi. Edit hanya diperbolehkan pada hari yang sama saat DCU dibuat.
                            </div>
                        @endif

                        {{-- Edit Form --}}
                        <div class="card vital-signs-card mb-4">
                            <div class="card-body">
                                <h5 class="mb-3 text-success">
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
                                               min="50" max="300" required
                                               {{ !$dcu->tanggal->isToday() ? 'disabled' : '' }}
                                               placeholder="Contoh: 110">
                                        @error('tekanan_darah_sistolik')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Normal: 100-119 mmHg</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="tekanan_darah_diastolik" class="form-label">
                                            <i class="fas fa-tint me-1 text-danger"></i>Tekanan Darah Diastolik (mmHg) <span class="text-danger">*</span>
                                        </label>
                                        <input type="number" name="tekanan_darah_diastolik" id="tekanan_darah_diastolik" 
                                               class="form-control @error('tekanan_darah_diastolik') is-invalid @enderror" 
                                               value="{{ old('tekanan_darah_diastolik', $dcu->tekanan_darah_diastolik) }}" 
                                               min="30" max="200" required
                                               {{ !$dcu->tanggal->isToday() ? 'disabled' : '' }}
                                               placeholder="Contoh: 70">
                                        @error('tekanan_darah_diastolik')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Normal: 65-79 mmHg</small>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="suhu" class="form-label">
                                            <i class="fas fa-thermometer-half me-1 text-warning"></i>Suhu Tubuh (°C) <span class="text-danger">*</span>
                                        </label>
                                        <input type="number" name="suhu" id="suhu" step="0.1" 
                                               class="form-control @error('suhu') is-invalid @enderror" 
                                               value="{{ old('suhu', $dcu->suhu) }}" 
                                               min="30" max="45" required
                                               {{ !$dcu->tanggal->isToday() ? 'disabled' : '' }}
                                               placeholder="Contoh: 36.5">
                                        @error('suhu')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Normal: 35.7-37.°5C</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="spo2" class="form-label">
                                            <i class="fas fa-lungs me-1 text-info"></i>SpO2 (%) <span class="text-danger">*</span>
                                        </label>
                                        <input type="number" name="spo2" id="spo2" 
                                               class="form-control @error('spo2') is-invalid @enderror" 
                                               value="{{ old('spo2', $dcu->spo2) }}" 
                                               min="50" max="100" required
                                               {{ !$dcu->tanggal->isToday() ? 'disabled' : '' }}
                                               placeholder="Contoh: 98">
                                        @error('spo2')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Normal: ≥95%</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Status Preview (only if editable) --}}
                        @if($dcu->tanggal->isToday())
                        <div id="status-preview" class="alert alert-info">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <strong><i class="fas fa-chart-line me-2"></i>Prediksi Status Baru:</strong> 
                                    <span id="status-text">{{ $dcu->status_label }}</span>
                                </div>
                                <div>
                                    <span id="status-badge">{!! $dcu->status_badge !!}</span>
                                </div>
                            </div>
                            <div id="status-keterangan" class="mt-3 font-monospace small">
                                Masukkan nilai baru untuk melihat prediksi perubahan status kesehatan Anda
                            </div>
                            <div id="work-eligibility" class="mt-2"></div>
                        </div>

                        {{-- Declaration --}}
                        <div class="alert alert-light border-success">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="update_declaration" required>
                                <label class="form-check-label text-dark" for="update_declaration">
                                    <i class="fas fa-hand-paper me-2 text-warning"></i>
                                    <strong>Pernyataan Update:</strong> Saya menyatakan bahwa perubahan data yang saya lakukan adalah 
                                    <strong>benar dan akurat</strong> sesuai dengan kondisi kesehatan saya saat ini.
                                </label>
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="card-footer">
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('pegawai.dcus.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i> Batal
                            </a>
                            
                            <div>
                                <a href="{{ route('pegawai.dcus.show', $dcu) }}" class="btn btn-info me-2">
                                    <i class="fas fa-eye me-1"></i> Lihat Detail
                                </a>
                                
                                @if($dcu->tanggal->isToday())
                                    <button type="submit" class="btn btn-success btn-lg" id="updateBtn">
                                        <i class="fas fa-save me-2"></i> Update Data DCU Saya
                                    </button>
                                @else
                                    <button type="button" class="btn btn-secondary" disabled>
                                        <i class="fas fa-lock me-1"></i> Update Tidak Tersedia
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const canEdit = {{ $dcu->tanggal->isToday() ? 'true' : 'false' }};

    if (!canEdit) return; // Exit early if not editable

    // Update preview on input change
    $('#tekanan_darah_sistolik, #tekanan_darah_diastolik, #suhu, #spo2').on('input', updateStatusPreview);

    // Form submission
    $('#dcuEditSelfForm').on('submit', function(e) {
        if (!validateForm()) {
            e.preventDefault();
            return false;
        }
        
        $('#updateBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> Mengupdate Data...');
    });

    function validateForm() {
        if (!$('#update_declaration').is(':checked')) {
            alert('Anda harus menyetujui pernyataan update sebelum menyimpan!');
            $('#update_declaration')[0].scrollIntoView();
            return false;
        }

        const values = getInputValues();
        if (!values.sistolik || !values.diastolik || !values.suhu || !values.spo2) {
            alert('Semua field vital signs harus diisi!');
            return false;
        }

        const newStatus = determineStatus(values.sistolik, values.diastolik, values.suhu, values.spo2);
        
        if (newStatus === 'kritis' && 
            !confirm('Status hasil menunjukkan kondisi KRITIS/DARURAT. Yakin data sudah benar?')) {
            return false;
        }
        
        if (newStatus !== '{{ $dcu->status_hasil }}' && ['peringatan', 'kritis'].includes(newStatus) &&
            !confirm('Status kesehatan Anda akan berubah menjadi tidak layak kerja. Yakin ingin melanjutkan?')) {
            return false;
        }
        
        return true;
    }

    function getInputValues() {
        return {
            sistolik: parseInt($('#tekanan_darah_sistolik').val()) || 0,
            diastolik: parseInt($('#tekanan_darah_diastolik').val()) || 0,
            suhu: parseFloat($('#suhu').val()) || 0,
            spo2: parseInt($('#spo2').val()) || 0
        };
    }

    function updateStatusPreview() {
        const values = getInputValues();
        
        if (values.sistolik && values.diastolik && values.suhu && values.spo2) {
            const newStatus = determineStatus(values.sistolik, values.diastolik, values.suhu, values.spo2);
            const statusInfo = getStatusInfo(newStatus);
            
            $('#status-text').text(statusInfo.label);
            $('#status-badge').html(statusInfo.badge);
            $('#status-keterangan').text(statusInfo.keterangan);
            
            const isWorkEligible = ['normal', 'waspada'].includes(newStatus);
            const workEligibilityClass = isWorkEligible ? 'success' : 'danger';
            const workEligibilityIcon = isWorkEligible ? 'check-circle' : 'times-circle';
            const workEligibilityText = isWorkEligible 
                ? 'ANDA LAYAK KERJA' + (newStatus === 'waspada' ? ' (dengan pengawasan)' : '')
                : 'ANDA TIDAK LAYAK KERJA - Segera hubungi supervisor/petugas medis';
                
            $('#work-eligibility').html(`
                <div class="alert alert-${workEligibilityClass} py-2 mb-0">
                    <i class="fas fa-${workEligibilityIcon} me-2"></i><strong>${workEligibilityText}</strong>
                </div>
            `);
            
            $('#status-preview').removeClass('alert-success alert-warning alert-danger alert-info')
                                .addClass('alert-' + statusInfo.color);
        }
    }

    function determineStatus(sistolik, diastolik, suhu, spo2) {
        // KRITIS
        if (sistolik >= 160 || diastolik >= 100 || sistolik < 70 || 
            diastolik < 40 || suhu > 39.0 || suhu < 32.0 || spo2 < 85) {
            return 'kritis';
        }
        
        // PERINGATAN
        if (((sistolik >= 140 && sistolik <= 159) || (diastolik >= 90 && diastolik <= 99)) ||
            ((sistolik >= 70 && sistolik <= 79) || (diastolik >= 40 && diastolik <= 49)) ||
            ((suhu >= 38.1 && suhu <= 39.0) || (suhu >= 32.0 && suhu <= 34.9)) ||
            (spo2 >= 85 && spo2 <= 89)) {
            return 'peringatan';
        }
        
        // WASPADA
        if (((sistolik >= 120 && sistolik <= 139) || (diastolik >= 80 && diastolik <= 89)) ||
            ((sistolik >= 80 && sistolik <= 99) || (diastolik >= 50 && diastolik <= 64)) ||
            ((suhu >= 37.3 && suhu <= 38.0) || (suhu >= 35.0 && suhu <= 35.6)) ||
            (spo2 >= 90 && spo2 <= 94)) {
            return 'waspada';
        }
        
        return 'normal';
    }

    function getStatusInfo(status) {
        const statusMap = {
            'normal': {
                label: 'NORMAL/AMAN',
                badge: '<span class="badge bg-success">NORMAL/AMAN</span>',
                color: 'success',
                keterangan: 'Kondisi vital signs Anda dalam batas normal. Anda dapat melanjutkan aktivitas kerja seperti biasa.'
            },
            'waspada': {
                label: 'WASPADA/PERHATIAN',
                badge: '<span class="badge bg-warning">WASPADA/PERHATIAN</span>',
                color: 'warning',
                keterangan: 'Kondisi vital signs memerlukan perhatian. Anda dapat bekerja namun perlu monitoring dari supervisor.'
            },
            'peringatan': {
                label: 'PERINGATAN',
                badge: '<span class="badge" style="background-color: #fd7e14;">PERINGATAN</span>',
                color: 'warning',
                keterangan: 'Kondisi vital signs memerlukan intervensi medis. Silakan hubungi petugas kesehatan sebelum bekerja.'
            },
            'kritis': {
                label: 'KRITIS/DARURAT',
                badge: '<span class="badge bg-danger">KRITIS/DARURAT</span>',
                color: 'danger',
                keterangan: 'KONDISI MENGANCAM JIWA. Segera hubungi petugas medis dan jangan bekerja hari ini.'
            }
        };
        
        return statusMap[status] || statusMap['normal'];
    }

    // Initialize preview
    updateStatusPreview();
});
</script>
@endpush