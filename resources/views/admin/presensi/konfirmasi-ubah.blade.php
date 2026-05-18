@extends('layouts.app')

@section('title', 'Konfirmasi Perubahan Presensi')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card border-danger">
            <div class="card-header bg-danger text-white">
                <h4 class="mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    KONFIRMASI PERUBAHAN DATA PRESENSI
                </h4>
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <h5><i class="fas fa-info-circle me-2"></i>Informasi Penting</h5>
                    <p class="mb-0">
                        Pegawai <strong>{{ $pegawai->nama_pegawai }}</strong> sudah melakukan presensi 
                        <strong>{{ $status_lama }}</strong> pada tanggal <strong>{{ $tanggal }}</strong>.
                    </p>
                </div>

                <h5 class="mt-4 mb-3">Detail Presensi yang Sudah Ada:</h5>
                <table class="table table-bordered">
                    <tr>
                        <th width="200">Pegawai</th>
                        <td>{{ $pegawai->nama_pegawai }} ({{ $pegawai->no_id_card }})</td>
                    </tr>
                    <tr>
                        <th>Jabatan</th>
                        <td>{{ $pegawai->jabatan->nama_jabatan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal</th>
                        <td>{{ $tanggal }}</td>
                    </tr>
                    <tr>
                        <th>Jam Masuk</th>
                        <td><strong class="text-success">{{ $jam_masuk }}</strong></td>
                    </tr>
                    <tr>
                        <th>Jam Pulang</th>
                        <td><strong class="text-info">{{ $jam_pulang }}</strong></td>
                    </tr>
                    <tr>
                        <th>Status Kehadiran Saat Ini</th>
                        <td><span class="badge bg-primary">{{ $status_lama }}</span></td>
                    </tr>
                    <tr>
                        <th>Keterangan</th>
                        <td>{{ $keterangan_lama }}</td>
                    </tr>
                </table>

                <div class="alert alert-danger mt-4">
                    <h5><i class="fas fa-exclamation-circle me-2"></i>PERINGATAN</h5>
                    <p>Jika Anda melanjutkan, maka:</p>
                    <ul class="mb-0">
                        <li><strong>Jam Masuk ({{ $jam_masuk }}) akan DIHAPUS</strong></li>
                        <li><strong>Jam Pulang ({{ $jam_pulang }}) akan DIHAPUS</strong></li>
                        <li>Status kehadiran akan diubah dari <strong>"{{ $status_lama }}"</strong> menjadi <strong>"{{ $status_baru }}"</strong></li>
                        <li>Perubahan ini akan tercatat dalam sistem</li>
                        <li><strong class="text-danger">Data jam yang sudah dihapus TIDAK BISA dikembalikan</strong></li>
                    </ul>
                </div>

                <h5 class="mt-4">Apakah Anda yakin ingin melanjutkan?</h5>

                <div class="d-flex gap-3 mt-3">
                    <form action="{{ route('admin.presensi.storeInputManual') }}" method="POST">
                        @csrf
                        <input type="hidden" name="pegawai_no_id_card" value="{{ $data_input['pegawai_no_id_card'] }}">
                        <input type="hidden" name="tanggal" value="{{ $data_input['tanggal'] }}">
                        <input type="hidden" name="status_kehadiran" value="{{ $data_input['status_kehadiran'] }}">
                        <input type="hidden" name="keterangan" value="{{ $data_input['keterangan'] }}">
                        <input type="hidden" name="konfirmasi_ubah" value="yes">
                        
                        <button type="submit" class="btn btn-danger btn-lg">
                            <i class="fas fa-check-circle me-2"></i>
                            Ya, Saya Yakin - Ubah Data Presensi
                        </button>
                    </form>

                    <a href="{{ route('admin.presensi.formInputManual') }}" class="btn btn-secondary btn-lg">
                        <i class="fas fa-times-circle me-2"></i>
                        Tidak, Batalkan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection