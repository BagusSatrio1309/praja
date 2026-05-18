@extends('layouts.app')

@section('title', 'Input Manual Presensi')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-keyboard me-2"></i>Absensi</h4>
            </div>
            <div class="card-body">
                @if(session('success'))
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
                @endif

                @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    {!! session('warning') !!}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                {{-- ALERT KONFIRMASI PERUBAHAN --}}
                @if(session('warning_konfirmasi'))
                <div class="alert alert-danger border-danger shadow-lg" role="alert">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-exclamation-triangle fa-3x me-3 text-danger"></i>
                        <div class="flex-grow-1">
                            <h4 class="alert-heading mb-3">
                                <i class="fas fa-question-circle me-2"></i>⚠️ KONFIRMASI PERUBAHAN DATA PRESENSI
                            </h4>
                            <hr class="border-danger">
                            <div class="mb-3">
                                {!! session('pesan_konfirmasi') !!}
                            </div>
                            
                            @if(session('detail_presensi'))
                            <div class="card bg-light border-warning shadow-sm mt-3 mb-3">
                                <div class="card-header bg-warning text-dark">
                                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i><strong>Detail Presensi yang Akan Diubah:</strong></h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm table-bordered mb-0">
                                        <tr class="table-light">
                                            <td width="180" class="fw-bold text-dark"><i class="fas fa-user me-2"></i>Pegawai</td>
                                            <td><strong class="text-primary">{{ session('detail_presensi.pegawai') }}</strong></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold text-dark"><i class="fas fa-calendar me-2"></i>Tanggal</td>
                                            <td><strong>{{ session('detail_presensi.tanggal') }}</strong></td>
                                        </tr>
                                        <tr class="table-light">
                                            <td class="fw-bold text-dark"><i class="fas fa-clock me-2"></i>Jam Masuk</td>
                                            <td><span class="badge bg-success fs-6">{{ session('detail_presensi.jam_masuk') }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold text-dark"><i class="fas fa-clock me-2"></i>Jam Pulang</td>
                                            <td><span class="badge bg-info fs-6">{{ session('detail_presensi.jam_pulang') }}</span></td>
                                        </tr>
                                        <tr class="table-light">
                                            <td class="fw-bold text-dark"><i class="fas fa-flag me-2"></i>Status Absensi</td>
                                            <td>
                                                <span class="badge bg-primary fs-6">{{ session('detail_presensi.status_lama') }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold text-dark"><i class="fas fa-comment me-2"></i>Keterangan</td>
                                            <td>{{ session('detail_presensi.keterangan_lama') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            @endif

                            <div class="alert alert-danger mb-4 shadow-sm">
                                <h6 class="text-danger mb-2">
                                    <i class="fas fa-exclamation-circle me-2"></i><strong>⚠️ PERINGATAN PENTING:</strong>
                                </h6>
                                <div class="ms-3">
                                    Jika Anda melanjutkan perubahan ini:
                                    <ul class="mb-0 mt-2">
                                        <li><strong class="text-danger">Jam masuk ({{ session('detail_presensi.jam_masuk') }}) akan DIHAPUS</strong></li>
                                        <li><strong class="text-danger">Jam pulang ({{ session('detail_presensi.jam_pulang') }}) akan DIHAPUS</strong></li>
                                        <li>Status kehadiran akan diubah dari <strong>"{{ session('detail_presensi.status_lama') }}"</strong> menjadi <strong>"{{ strtoupper(str_replace('_', ' ', old('status_kehadiran', ''))) }}"</strong></li>
                                        <li>Perubahan ini akan <strong class="text-danger">TERCATAT DALAM SISTEM</strong></li>
                                        <li>Data jam presensi yang sudah dihapus <strong class="text-danger">TIDAK BISA dikembalikan secara otomatis</strong></li>
                                    </ul>
                                </div>
                            </div>

                            <div class="bg-light p-3 rounded border border-danger mb-4">
                                <h6 class="text-dark mb-3">
                                    <i class="fas fa-question-circle me-2"></i><strong>Apakah Anda yakin ingin melakukan perubahan ini?</strong>
                                </h6>
                                
                                <form action="{{ route('admin.presensi.storeInputManual') }}" method="POST" id="formKonfirmasi">
                                    @csrf
                                    <input type="hidden" name="pegawai_no_id_card" value="{{ old('pegawai_no_id_card') }}">
                                    <input type="hidden" name="tanggal" value="{{ old('tanggal') }}">
                                    <input type="hidden" name="status_kehadiran" value="{{ old('status_kehadiran') }}">
                                    <input type="hidden" name="keterangan" value="{{ old('keterangan') }}">
                                    <input type="hidden" name="konfirmasi_ubah" value="1">
                                    
                                    <div class="d-flex gap-3 justify-content-center">
                                        <button type="submit" class="btn btn-danger btn-lg px-5 shadow">
                                            <i class="fas fa-check-circle me-2"></i>Ya, Saya Yakin - Ubah Data Presensi
                                        </button>
                                        <a href="{{ route('admin.presensi.formInputManual') }}" class="btn btn-secondary btn-lg px-5 shadow">
                                            <i class="fas fa-times-circle me-2"></i>Tidak, Batalkan
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="alert alert-info">
                    <i class="fas fa-lightbulb me-2"></i>
                    <strong>Tips:</strong> Jika Anda tidak yakin, klik tombol <strong>"Tidak, Batalkan"</strong> untuk kembali ke form absensi tanpa melakukan perubahan.
                </div>
                @endif

                @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Terjadi Kesalahan:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if(!session('warning_konfirmasi'))
                <div class="alert alert-info mb-3">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Kapan Menggunakan Absensi?</strong>
                    <p class="mb-0 mt-2">
                       Absensi digunakan untuk mencatat ketidakhadiran pegawai seperti <strong>Izin</strong>, 
                        <strong>Sakit</strong>, <strong>Cuti</strong>, <strong>Dinas</strong>, 
                        atau <strong>Tanpa Keterangan (Alpha)</strong>. 
                        Data ini penting untuk rekap absensi bulanan.
                    </p>
                </div>

                <form action="{{ route('admin.presensi.storeInputManual') }}" method="POST" id="formInputManual">
                    @csrf

                    <div class="mb-3">
                        <label for="pegawai_no_id_card" class="form-label">
                            Pilih Pegawai <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('pegawai_no_id_card') is-invalid @enderror" 
                                id="pegawai_no_id_card"
                                name="pegawai_no_id_card" 
                                required>
                            <option value="">-- Pilih Pegawai --</option>
                            @foreach($pegawais as $pegawai)
                            <option value="{{ $pegawai->no_id_card }}" 
                                    {{ old('pegawai_no_id_card') == $pegawai->no_id_card ? 'selected' : '' }}>
                                {{ $pegawai->no_id_card }} - {{ $pegawai->nama_pegawai }} 
                                ({{ $pegawai->jabatan->nama_jabatan ?? '-' }})
                            </option>
                            @endforeach
                        </select>
                        @error('pegawai_no_id_card')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tanggal" class="form-label">
                            Tanggal <span class="text-danger">*</span>
                        </label>
                        <input type="date" 
                            class="form-control @error('tanggal') is-invalid @enderror" 
                            id="tanggal"
                            name="tanggal" 
                            value="{{ old('tanggal', now()->format('Y-m-d')) }}"
                            min="{{ now()->subDays(7)->format('Y-m-d') }}"
                            max="{{ now()->format('Y-m-d') }}"
                            required>
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Bisa memilih tanggal 3 bulan ke belakang, hari ini, atau maksimal 7 hari ke depan
                        </small>
                        @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status_kehadiran" class="form-label">
                            Status Absensi <span class="text-danger">*</span>
                        </label>
                        <select class="form-select @error('status_kehadiran') is-invalid @enderror" 
                                id="status_kehadiran"
                                name="status_kehadiran" 
                                required>
                            <option value="">-- Pilih Status Absensi --</option>
                            <option value="izin" {{ old('status_kehadiran') == 'izin' ? 'selected' : '' }}>
                                <i class="fas fa-file-alt"></i> Izin - Tidak hadir dengan izin resmi
                            </option>
                            <option value="sakit" {{ old('status_kehadiran') == 'sakit' ? 'selected' : '' }}>
                                <i class="fas fa-heartbeat"></i> Sakit - Tidak hadir karena sakit
                            </option>
                            <option value="cuti" {{ old('status_kehadiran') == 'cuti' ? 'selected' : '' }}>
                                <i class="fas fa-plane"></i> Cuti - Tidak hadir karena cuti
                            </option>
                            <option value="dinas" {{ old('status_kehadiran') == 'dinas' ? 'selected' : '' }}>
                                <i class="fas fa-briefcase"></i> Dinas - Tugas dinas luar
                            </option>
                            <option value="tanpa_keterangan" {{ old('status_kehadiran') == 'tanpa_keterangan' ? 'selected' : '' }}>
                                <i class="fas fa-times-circle"></i> Alpha - Tidak hadir tanpa keterangan
                            </option>
                        </select>
                        @error('status_kehadiran')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="keterangan" class="form-label">
                            Keterangan <span class="text-muted">(Opsional)</span>
                        </label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                  id="keterangan"
                                  name="keterangan" 
                                  rows="3"
                                  placeholder="Contoh: Sakit demam, surat dokter terlampir"
                                  maxlength="500">{{ old('keterangan') }}</textarea>
                        <small class="text-muted">Maksimal 500 karakter</small>
                        @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Perhatian</strong>
                        <ul class="mb-0 mt-2">
                            <li>Pastikan pegawai memiliki <strong>jadwal</strong> pada tanggal yang dipilih</li>
                            <li>Jika sudah ada data <strong>presensi scan</strong> (Hadir/Terlambat), sistem akan meminta <strong>konfirmasi</strong></li>
                            <li>Jika dikonfirmasi, absensi akan <strong>menghapus</strong> data jam masuk dan jam pulang</li>
                            <li>Jika sudah ada absensi sebelumnya, data akan <strong>diupdate</strong></li>
                            <li>Absensi yang bisa diinput: <strong>Izin</strong>, <strong>Sakit</strong>, <strong>Cuti</strong>, <strong>Dinas</strong>, atau <strong>Tanpa Keterangan</strong></li>
                            <li>Gunakan fitur ini dengan bijak dan sesuai dengan kebijakan perusahaan</li>
                        </ul>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.presensi.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan Absensi
                        </button>
                    </div>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection