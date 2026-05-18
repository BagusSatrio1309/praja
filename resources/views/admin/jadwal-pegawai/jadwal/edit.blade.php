{{-- File: resources/views/admin/jadwal-pegawai/jadwal/edit.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    {{-- HEADER --}}
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="font-weight-bold">✏️ Edit Jadwal Shift</h2>
            <p class="text-muted">Ubah jadwal shift pegawai secara manual</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">📝 Form Edit Jadwal</h5>
                </div>
                <div class="card-body">
                    {{-- INFO PEGAWAI --}}
                    <div class="alert alert-info">
                        <h6 class="font-weight-bold">👤 Informasi Pegawai</h6>
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td width="30%">Nama Pegawai:</td>
                                <td><strong>{{ $jadwalShift->pegawai->nama_pegawai ?? '-' }}</strong></td>
                            </tr>
                            <tr>
                                <td>No ID:</td>
                                <td><code>{{ $jadwalShift->pegawai_no_id_card }}</code></td>
                            </tr>
                            <tr>
                                <td>Jabatan:</td>
                                <td>
                                    <span class="badge badge-secondary">
                                        {{ $jadwalShift->pegawai->jabatan->nama_jabatan ?? '-' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>Tanggal:</td>
                                <td>
                                    <i class="fa fa-calendar"></i>
                                    {{ $jadwalShift->tanggal->isoFormat('dddd, D MMMM YYYY') }}
                                </td>
                            </tr>
                        </table>
                    </div>

                    {{-- FORM EDIT --}}
                    <form action="{{ route('admin.jadwal.update', $jadwalShift->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Pilih Jenis Shift --}}
                        <div class="form-group">
                            <label for="jenis_shift_id">Jenis Shift <span class="text-danger">*</span></label>
                            <select class="form-control @error('jenis_shift_id') is-invalid @enderror" 
                                    id="jenis_shift_id" 
                                    name="jenis_shift_id" 
                                    required>
                                <option value="">-- Pilih Jenis Shift --</option>
                                @foreach($jenisShift as $shift)
                                <option value="{{ $shift->id }}" 
                                        {{ old('jenis_shift_id', $jadwalShift->jenis_shift_id) == $shift->id ? 'selected' : '' }}>
                                    {{ $shift->nama_shift }} 
                                    @if($shift->jam_mulai && $shift->jam_selesai)
                                        ({{ \Carbon\Carbon::parse($shift->jam_mulai)->format('H:i') }} - 
                                         {{ \Carbon\Carbon::parse($shift->jam_selesai)->format('H:i') }})
                                    @endif
                                    - {{ $shift->durasi_jam }} Jam
                                </option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">
                                Pilih shift baru untuk pegawai ini
                            </small>
                            @error('jenis_shift_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Catatan --}}
                        <div class="form-group">
                            <label for="catatan">Catatan</label>
                            <textarea class="form-control @error('catatan') is-invalid @enderror" 
                                      id="catatan" 
                                      name="catatan" 
                                      rows="3" 
                                      placeholder="Tambahkan catatan jika diperlukan (opsional)">{{ old('catatan', $jadwalShift->catatan) }}</textarea>
                            <small class="form-text text-muted">
                                Catatan perubahan jadwal (opsional)
                            </small>
                            @error('catatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Alert Warning --}}
                        <div class="alert alert-warning">
                            <i class="fa fa-exclamation-triangle"></i>
                            <strong>Perhatian!</strong>
                            <ul class="mb-0 mt-2">
                                <li>Perubahan jadwal akan ditandai sebagai "Edit Manual"</li>
                                <li>Jadwal yang diubah tidak akan ter-generate ulang secara otomatis</li>
                                <li>Pastikan perubahan sudah sesuai kebutuhan</li>
                            </ul>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fa fa-save"></i> Simpan Perubahan
                            </button>
                            <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary btn-lg">
                                <i class="fa fa-arrow-left"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- PANEL INFO --}}
        <div class="col-md-4">
            {{-- Info Jadwal Saat Ini --}}
            <div class="card shadow-sm bg-light mb-3">
                <div class="card-body">
                    <h6 class="font-weight-bold mb-3">📋 Jadwal Saat Ini</h6>
                    
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td class="text-muted">Shift:</td>
                            <td>
                                <span class="badge badge-info">
                                    {{ $jadwalShift->jenisShift->nama_shift ?? '-' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Jam Kerja:</td>
                            <td>
                                @if($jadwalShift->jenisShift->jam_mulai && $jadwalShift->jenisShift->jam_selesai)
                                    {{ \Carbon\Carbon::parse($jadwalShift->jenisShift->jam_mulai)->format('H:i') }} - 
                                    {{ \Carbon\Carbon::parse($jadwalShift->jenisShift->jam_selesai)->format('H:i') }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Durasi:</td>
                            <td>{{ $jadwalShift->jenisShift->durasi_jam ?? 0 }} Jam</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Kelompok:</td>
                            <td>{{ $jadwalShift->kelompokShift->nama_kelompok ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Status:</td>
                            <td>
                                @if($jadwalShift->dibuat_manual)
                                    <span class="badge badge-warning">Manual</span>
                                @else
                                    <span class="badge badge-success">Otomatis</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            {{-- Daftar Shift --}}
            <div class="card shadow-sm bg-info text-white">
                <div class="card-body">
                    <h6 class="font-weight-bold mb-3">📌 Daftar Jenis Shift</h6>
                    <div class="small">
                        @foreach($jenisShift as $shift)
                        <div class="mb-2">
                            <strong>{{ $shift->kode_shift }}</strong> - {{ $shift->nama_shift }}
                            @if($shift->jam_mulai && $shift->jam_selesai)
                            <br><small>({{ \Carbon\Carbon::parse($shift->jam_mulai)->format('H:i') }} - 
                                {{ \Carbon\Carbon::parse($shift->jam_selesai)->format('H:i') }})</small>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection