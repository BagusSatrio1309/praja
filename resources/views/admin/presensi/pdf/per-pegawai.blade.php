<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Presensi Bulanan - {{ $pegawai->nama_pegawai }}</title>
    <style>
        @page { margin: 10mm; size: A4 portrait; }
        body { font-family: Arial, sans-serif; font-size: 10px; color: #000; }

        .title {
            text-align: center;
            font-weight: bold;
            font-size: 14px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .header-table, .info-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }
        .header-table td { padding: 2px 4px; }
        .separator { border-top: 1px solid #000; margin: 5px 0; }

        .info-box {
            border: 1px solid #000;
            padding: 6px;
            margin-top: 5px;
        }
        .info-table td { padding: 2px 4px; }
        .label { font-weight: bold; width: 140px; }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
            margin-top: 10px;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #000;
            padding: 3px;
            text-align: center;
            vertical-align: middle;
        }
        table.data-table th {
            background: #f0f0f0;
            font-weight: bold;
        }
        .col-no { width: 20px; }
        .col-tanggal { width: 55px; }
        .col-shift { width: 70px; }
        .col-jam { width: 45px; }
        .col-status { width: 60px; }
        .col-keterangan { width: 120px; text-align: left; }
        
        .colspan-header {
            background: #e0e0e0;
        }

        .ringkasan {
            margin-top: 10px;
            font-size: 9px;
            border: 1px solid #000;
            padding: 5px;
        }
        
        .status-libur { 
            font-style: italic; 
            color: #666; 
        }
        
        .signature {
            margin-top: 25px;
            display: flex;
            justify-content: flex-end;
            font-size: 9px;
        }
        .signature div {
            text-align: center;
            width: 30%;
        }
        .signature .line {
            margin-top: 40px;
            border-top: 1px solid #000;
        }
    </style>
</head>
<body>

    <div class="title">LAPORAN PRESENSI BULANAN</div>

    <table class="header-table">
        <tr>
            <td class="label">PERUSAHAAN</td>
            <td>: PT. PPL Port Tanjung Wangi</td>
        </tr>
        <tr>
            <td class="label">TANGGAL CETAK</td>
            <td>: {{ now()->isoFormat('DD MMMM YYYY, HH:mm') }} WIB</td>
        </tr>
    </table>

    <div class="separator"></div>

    <div class="info-box">
        <table class="info-table">
            <tr>
                <td class="label">Nama Pegawai</td>
                <td>: {{ $pegawai->nama_pegawai }}</td>
            </tr>
            <tr>
                <td class="label">No ID Card</td>
                <td>: {{ $pegawai->no_id_card }}</td>
            </tr>
            <tr>
                <td class="label">Jabatan</td>
                <td>: {{ $pegawai->jabatan->nama_jabatan ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Periode Laporan</td>
                <td>: {{ $periodeBulan }}</td>
            </tr>
            <tr>
                <td class="label">Total Hari Jadwal</td>
                <td>: {{ $stats['total_jadwal'] }} hari (Libur: {{ $stats['libur'] }} hari)</td>
            </tr>
        </table>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th rowspan="2" class="col-no">No</th>
                <th rowspan="2" class="col-tanggal">Tanggal</th>
                <th rowspan="2" class="col-shift">Shift</th>
                <th colspan="3" class="colspan-header">Status Kehadiran</th>
                <th rowspan="2" class="col-keterangan">Keterangan</th>
            </tr>
            <tr>
                <th class="col-jam">Jam Masuk</th>
                <th class="col-jam">Jam Pulang</th>
                <th class="col-status">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dataLengkap as $data)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ \Carbon\Carbon::parse($data->tanggal)->format('d/m/Y') }}</td>
                    <td>{{ $data->shift_nama }}</td>
                    
                    {{-- Jam Masuk --}}
                    <td>
                        @if($data->is_libur)
                            -
                        @elseif($data->jam_masuk)
                            {{ \Carbon\Carbon::parse($data->jam_masuk)->format('H:i') }}
                        @else
                            -
                        @endif
                    </td>
                    
                    {{-- Jam Pulang --}}
                    <td>
                        @if($data->is_libur)
                            -
                        @elseif($data->jam_pulang)
                            {{ \Carbon\Carbon::parse($data->jam_pulang)->format('H:i') }}
                        @else
                            -
                        @endif
                    </td>
                    
                    {{-- Status --}}
                    <td>
                        @if($data->is_libur)
                            <span class="status-libur">Libur</span>
                        @elseif($data->status_kehadiran === 'hadir')
                            Hadir
                        @elseif($data->status_kehadiran === 'terlambat')
                            Terlambat
                        @elseif($data->status_kehadiran === 'izin')
                            Izin
                        @elseif($data->status_kehadiran === 'sakit')
                            Sakit
                        @elseif($data->status_kehadiran === 'cuti')
                            Cuti
                        @elseif($data->status_kehadiran === 'dinas')
                            Dinas
                        @elseif($data->status_kehadiran === 'tanpa_keterangan')
                            Tanpa Ket.
                        @else
                            <span class="status-libur">Belum Presensi</span>
                        @endif
                    </td>
                    
                    {{-- Keterangan --}}
                    <td style="text-align:left">
                        @if($data->is_libur)
                            <span class="status-libur">Hari Libur</span>
                        @elseif($data->keterangan)
                            {{ $data->keterangan }}
                        @elseif(!$data->presensi)
                            <span class="status-libur">-</span>
                        @else
                            
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Tidak ada jadwal untuk periode ini</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="ringkasan">
        <b>KETERANGAN STATUS:</b><br>
        <b>Hadir</b> = Masuk sesuai jadwal | 
        <b>Terlambat</b> = Masuk melebihi waktu | 
        <b>Izin/Sakit/Cuti/Dinas</b> = Input Manual | 
        <i>Libur</i> = Jadwal Libur | 
        <i>Belum Presensi</i> = Belum melakukan presensi
    </div>

    <div class="ringkasan">
        <b>RINGKASAN:</b>
        Total Jadwal = {{ $stats['total_jadwal'] }} hari,
        Libur = {{ $stats['libur'] }},
        Sudah Presensi = {{ $stats['total_presensi'] }},
        Belum Presensi = {{ $stats['belum_presensi'] }},
        Hadir = {{ $stats['hadir'] }},
        Terlambat = {{ $stats['terlambat'] }},
        Izin = {{ $stats['izin'] }},
        Sakit = {{ $stats['sakit'] }},
        Cuti = {{ $stats['cuti'] }},
        Dinas = {{ $stats['dinas'] }},
        Tanpa Keterangan = {{ $stats['tanpa_keterangan'] }}
    </div>

    <div class="signature">
        <div>
            <div>Bondowoso, {{ now()->isoFormat('DD MMMM YYYY') }}</div>
            <div style="margin-top: 5px;">Kepala Bagian HRD</div>
            <div class="line"></div>
        </div>
    </div>

</body>
</html>