{{-- File: resources/views/admin/jadwal-pegawai/jenis_shift/show.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    {{-- HEADER --}}
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="font-weight-bold">👁️ Detail Jenis Shift</h2>
            <p class="text-muted">Informasi lengkap jenis shift</p>
        </div>
    </div>

    <div class="row">
        {{-- INFO JENIS SHIFT --}}
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <h5 class="mb-0">
                        <span class="badge badge-light text-dark">{{ $jenisShift->kode_shift }}</span>
                        {{ $jenisShift->nama_shift }}
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless table-sm mb-0">
                        <tr>
                            <td width="40%">Kode Shift:</td>
                            <td><strong>{{ $jenisShift->kode_shift }}</strong></td>
                        </tr>
                        <tr>
                            <td>Nama Shift:</td>
                            <td><strong>{{ $jenisShift->nama_shift }}</strong></td>
                        </tr>
                        <tr>
                            <td>Jabatan:</td>
                            <td>
                                <span class="badge badge-secondary">
                                    {{ $jenisShift->jabatan->nama_jabatan ?? 'Semua Jabatan' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td>Jam Mulai:</td>
                            <td>
                                @if($jenisShift->jam_mulai)
                                    <strong>{{ \Carbon\Carbon::parse($jenisShift->jam_mulai)->format('H:i') }}</strong>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>Jam Selesai:</td>
                            <td>
                                @if($jenisShift->jam_selesai)
                                    <strong>{{ \Carbon\Carbon::parse($jenisShift->jam_selesai)->format('H:i') }}</strong>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>Total Jadwal:</td>
                            <td>
                                <span class="badge badge-info badge-lg">
                                    {{ $jenisShift->jadwal_count }} jadwal
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="card-footer bg-light">
                    <div class="btn-group btn-block">
                        <a href="{{ route('admin.jenis-shift.edit', $jenisShift->id) }}" class="btn btn-warning">
                            <i class="fa fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('admin.jenis-shift.index') }}" class="btn btn-secondary">
                            <i class="fa fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- SAMPLE JADWAL --}}
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">📅 Sample Jadwal ({{ $sampleJadwal->count() }} terakhir)</h5>
                </div>
                <div class="card-body">
                    @if($sampleJadwal->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-sm">
                                <thead class="thead-dark">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th width="15%">Tanggal</th>
                                        <th width="12%">Hari</th>
                                        <th width="15%">No ID Card</th>
                                        <th width="30%">Nama Pegawai</th>
                                        <th width="23%">Kelompok</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sampleJadwal as $index => $jadwal)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <small>{{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d/m/Y') }}</small>
                                        </td>
                                        <td>
                                            <small>{{ \Carbon\Carbon::parse($jadwal->tanggal)->locale('id')->dayName }}</small>
                                        </td>
                                        <td>
                                            <code>{{ $jadwal->pegawai_no_id_card }}</code>
                                        </td>
                                        <td>
                                            <strong>{{ $jadwal->pegawai->nama_pegawai ?? '-' }}</strong>
                                        </td>
                                        <td>
                                            @if($jadwal->kelompokShift)
                                                <span class="badge badge-success">
                                                    {{ $jadwal->kelompokShift->nama_kelompok }}
                                                </span>
                                            @else
                                                <span class="badge badge-secondary">Non-Shift</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if($jenisShift->jadwal_count > 50)
                        <div class="alert alert-info mt-3 mb-0">
                            <small>
                                <i class="fa fa-info-circle"></i> 
                                Menampilkan 50 jadwal terakhir dari total <strong>{{ $jenisShift->jadwal_count }}</strong> jadwal
                            </small>
                        </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fa fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Jenis shift ini belum digunakan di jadwal manapun.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection