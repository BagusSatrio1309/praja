@extends('layouts.app')

@section('title', 'Konfirmasi Presensi Diluar Jadwal')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            {{-- Header --}}
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Konfirmasi Presensi Diluar Jadwal
                </h4>
            </div>

            <div class="card-body">
                {{-- Alert Peringatan Utama --}}
                <div class="alert alert-warning">
                    <h5 class="alert-heading">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <strong>PERINGATAN: PRESENSI DILUAR JAM JADWAL</strong>
                    </h5>
                    <hr>
                    <p class="mb-2">
                        Anda melakukan presensi <strong class="text-uppercase">{{ $jenis_presensi }}</strong> 
                        pada jam <strong>{{ $jam_sekarang }}</strong>
                    </p>
                    <p class="mb-0">
                        Sedangkan jadwal shift adalah 
                        <strong>{{ $jadwal->jenisShift->jam_mulai }} - {{ $jadwal->jenisShift->jam_selesai }}</strong>
                        <br>
                        <strong>Selisih waktu:</strong> {{ $selisih_waktu }}
                    </p>
                </div>

                {{-- Form Alasan --}}
                <form action="{{ route('admin.presensi.store') }}" method="POST">
                    @csrf
                    
                    <input type="hidden" name="jenis_presensi" value="{{ $jenis_presensi }}">
                    <input type="hidden" name="no_id_card" value="{{ $no_id_card }}">
                    
                    <div class="mb-3">
                        <label for="pegawai_info" class="form-label">Nama Pegawai</label>
                        <input type="text" class="form-control" value="{{ $pegawai->nama_pegawai }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="no_id_card_display" class="form-label">No ID Card</label>
                        <input type="text" class="form-control" value="{{ $pegawai->no_id_card }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="jadwal_shift" class="form-label">Jadwal Shift</label>
                        <input type="text" class="form-control" 
                               value="{{ $jadwal->jenisShift->nama_shift }} ({{ $jadwal->jenisShift->jam_mulai }} - {{ $jadwal->jenisShift->jam_selesai }})" 
                               disabled>
                    </div>

                    <div class="mb-3">
                        <label for="waktu_sekarang" class="form-label">Waktu Presensi Sekarang</label>
                        <input type="text" class="form-control text-danger fw-bold" 
                               value="{{ $jam_sekarang }} ({{ $tanggal_sekarang }})" 
                               disabled>
                    </div>

                    @if($jenis_presensi == 'pulang')
                        <div class="mb-3">
                            <label for="presensi_masuk" class="form-label">Presensi Masuk</label>
                            <input type="text" class="form-control" 
                                   value="{{ $tanggal_masuk ?? '-' }} {{ $jam_masuk ?? '' }}" 
                                   disabled>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="alasan_luar_jadwal" class="form-label">
                            Alasan Presensi Diluar Jadwal <span class="text-danger">*</span>
                        </label>
                        <textarea 
                            class="form-control @error('alasan_luar_jadwal') is-invalid @enderror" 
                            id="alasan_luar_jadwal" 
                            name="alasan_luar_jadwal" 
                            rows="5" 
                            required
                            minlength="20"
                            maxlength="500"
                            placeholder="Contoh: Shift malam kekurangan 2 orang pegawai, diminta supervisor produksi untuk menggantikan pegawai yang izin..."
                            autofocus>{{ old('alasan_luar_jadwal') }}</textarea>
                        
                        @error('alasan_luar_jadwal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        
                        <div class="form-text">
                            Minimal 20 karakter, maksimal 500 karakter. Alasan ini akan tercatat di sistem untuk keperluan audit dan laporan.
                        </div>
                    </div>

                    {{-- Info Catatan --}}
                    <div class="alert alert-info">
                        <h6 class="alert-heading">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Catatan Penting:</strong>
                        </h6>
                        <ul class="mb-0 small">
                            <li>Presensi diluar jam jadwal akan dicatat khusus di sistem dengan tanda ⚠️</li>
                            <li>Alasan yang diberikan akan tersimpan di laporan presensi</li>
                            <li>Sistem akan mencatat log otomatis untuk keperluan audit</li>
                            <li>Pastikan alasan yang diberikan akurat dan dapat dipertanggungjawabkan</li>
                            @if($jenis_presensi == 'masuk')
                                <li>Presensi masuk diluar jadwal biasanya karena: <em>diminta pindah shift, penggantian pegawai lain, atau kebutuhan operasional mendesak</em></li>
                            @else
                                <li>Presensi pulang diluar jadwal biasanya karena: <em>lembur, melanjutkan shift lain, atau izin pulang cepat</em></li>
                            @endif
                        </ul>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.presensi.formPresensi') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-check me-2"></i>Lanjutkan Presensi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection