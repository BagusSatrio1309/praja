// ============================================
// 1. VIEW: resources/views/admin/presensi/laporan_harian.blade.php
// ============================================

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Presensi Harian - {{ $tanggal->format('d-m-Y') }}</title>
    <style>
        @page {
            margin: 10mm;
            size: A4 landscape;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 9px;
            color: #000;
        }
        .title {
            text-align: center;
            font-weight: bold;
            font-size: 14px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8px;
        }
        th, td {
            border: 1px solid #000;
            padding: 3px;
            text-align: center;
            vertical-align: middle;
        }
        th {
            background: #f0f0f0;
            font-weight: bold;
        }
        .col-no { width: 20px; }
        .col-id { width: 60px; }
        .col-nama { width: 120px;}
        .col-jabatan { width: 80px; }
        .col-shift { width: 60px; }
        .col-jam { width: 45px; }
        .col-durasi { width: 50px; }
        .col-status { width: 60px; }
        .col-keterangan { width: 120px;}

        .info-table {
            margin: 0 0 8px 0;
            font-size: 8px;
            border-collapse: collapse;
        }
        .info-table td {
            border: none;
            padding: 1px 2px;
        }
        .info-table td.label {
            width: 80px;
            text-align: left;
            font-weight: bold;
        }
        .info-table td.separator {
            width: 5px;
            text-align: center;
        }
        .info-table td.value {
            text-align: left;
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
    </style>
</head>
<body>
    <div class="title">FORMULIR PRESENSI HARIAN</div>

    <!-- Info Header -->
    <table class="info-table">
        <tr>
            <td class="label">Lokasi</td>
            <td class="separator">:</td>
            <td class="value">{{ $company }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal</td>
            <td class="separator">:</td>
            <td class="value">{{ $tanggal->format('d/m/Y') }} - {{ $tanggal->isoFormat('dddd') }}</td>
        </tr>
    </table>

    <!-- Tabel Data -->
    <table>
        <thead>
            <tr>
                <th rowspan="2" class="col-no">No</th>
                <th rowspan="2" class="col-id">No ID Card</th>
                <th rowspan="2" class="col-nama">Nama Pegawai</th>
                <th rowspan="2" class="col-jabatan">Jabatan</th>
                <th rowspan="2" class="col-shift">Jenis Shift</th>
                <th colspan="3">Waktu Kehadiran</th>
                <th rowspan="2" class="col-status">Status</th>
                <th rowspan="2" class="col-keterangan">Keterangan</th>
            </tr>
            <tr>
                <th class="col-jam">Jam<br>Masuk</th>
                <th class="col-jam">Jam<br>Pulang</th>
                <th class="col-durasi">Durasi<br>Kerja</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dataPresensi as $i => $data)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $data->pegawai->no_id_card }}</td>
                    <td style="text-align:left">{{ $data->pegawai->nama_pegawai }}</td>
                    <td>{{ $data->pegawai->jabatan->nama_jabatan ?? '-' }}</td>
                    <td>
                        @if($data->status_pekerja == 'shift')
                            {{ $data->jadwal->jenisShift->nama_shift ?? 'Shift' }}
                        @else
                            Non Shift
                        @endif
                    </td>
                    
                    {{-- Jam Masuk --}}
                    <td>
                        @if($data->is_libur)
                            -
                        @elseif($data->presensi && $data->presensi->jam_masuk)
                            {{ \Carbon\Carbon::parse($data->presensi->jam_masuk)->format('H:i') }}
                        @else
                            -
                        @endif
                    </td>

                    {{-- Jam Pulang --}}
                    <td>
                        @if($data->is_libur)
                            -
                        @elseif($data->presensi && $data->presensi->jam_pulang)
                            {{ \Carbon\Carbon::parse($data->presensi->jam_pulang)->format('H:i') }}
                        @else
                            -
                        @endif
                    </td>

                    {{-- Durasi Kerja --}}
                    <td>
                        @if($data->is_libur)
                            -
                        @elseif($data->presensi && $data->presensi->jam_masuk && $data->presensi->jam_pulang)
                            @php
                                $jamMasuk = \Carbon\Carbon::parse($data->presensi->jam_masuk);
                                $jamPulang = \Carbon\Carbon::parse($data->presensi->jam_pulang);
                                
                                if ($jamPulang->lessThan($jamMasuk)) {
                                    $jamPulang->addDay();
                                }
                                
                                $durasiMenit = $jamMasuk->diffInMinutes($jamPulang);
                                $jam = floor($durasiMenit / 60);
                                $menit = $durasiMenit % 60;
                            @endphp
                            {{ $jam }}j {{ $menit }}m
                        @else
                            -
                        @endif
                    </td>

                    {{-- Status Kehadiran --}}
                    <td>
                        @if($data->is_libur)
                            <span class="status-libur">LIBUR</span>
                        @elseif($data->presensi)
                            @if($data->presensi->status_kehadiran == 'hadir')
                                HADIR
                            @elseif($data->presensi->status_kehadiran == 'terlambat')
                                TERLAMBAT
                            @elseif($data->presensi->status_kehadiran == 'izin')
                                IZIN
                            @elseif($data->presensi->status_kehadiran == 'sakit')
                                SAKIT
                            @elseif($data->presensi->status_kehadiran == 'cuti')
                                CUTI
                            @elseif($data->presensi->status_kehadiran == 'dinas')
                                DINAS
                            @elseif($data->presensi->status_kehadiran == 'tanpa_keterangan')
                                TANPA KET
                            @endif
                        @else
                            BELUM PRESENSI
                        @endif
                    </td>

                    {{-- Keterangan --}}
                    <td style="text-align:left">
                        @if($data->is_libur)
                            <span class="status-libur">Hari Libur</span>
                        @elseif($data->presensi)
                            @if($data->presensi->keterangan)
                                {{ $data->presensi->keterangan }}
                            @elseif($data->presensi->status_kehadiran == 'terlambat' && $data->presensi->jam_masuk)
                                @php
                                    $jamMulai = \Carbon\Carbon::parse($data->jadwal->jenisShift->jam_mulai);
                                    $jamMasuk = \Carbon\Carbon::parse($data->presensi->jam_masuk);
                                    $menit = $jamMulai->diffInMinutes($jamMasuk);
                                    
                                    if ($menit < 60) {
                                        echo "Terlambat {$menit} menit";
                                    } else {
                                        $jam = floor($menit / 60);
                                        $sisaMenit = $menit % 60;
                                        echo $sisaMenit > 0 ? "Terlambat {$jam} jam {$sisaMenit} menit" : "Terlambat {$jam} jam";
                                    }
                                @endphp
                            @else
                                -
                            @endif
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10">Tidak ada data pegawai dengan jadwal pada tanggal ini</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Ringkasan -->
    <div class="ringkasan">
        <b>RINGKASAN:</b> 
        Total Pegawai: {{ $stats['total_pegawai'] }} | 
        Sudah Presensi: {{ $stats['sudah_presensi'] }} | 
        Belum Presensi: {{ $stats['belum_presensi'] }} | 
        Libur: {{ $stats['libur'] }} | 
        Hadir: {{ $stats['hadir'] }} | 
        Terlambat: {{ $stats['terlambat'] }} | 
        Izin: {{ $stats['izin'] }} | 
        Sakit: {{ $stats['sakit'] }} | 
        Cuti: {{ $stats['cuti'] }} | 
        Dinas: {{ $stats['dinas'] }} | 
        Tanpa Keterangan: {{ $stats['tanpa_keterangan'] }}
    </div>

    <!-- Keterangan Status -->
    <div class="ringkasan">
        <b>KETERANGAN:</b> 
        <b>HADIR</b> = Masuk tepat waktu | 
        <b>TERLAMBAT</b> = Masuk melewati jam shift | 
        <i>LIBUR</i> = Jadwal Libur | 
        <b>IZIN/SAKIT/CUTI/DINAS</b> = Input Manual
    </div>

    <!-- Tanda Tangan -->
    <div style="margin-top:5px; display:flex; justify-content:space-between; font-size:9px;">
        <div>
            Tingkat Kehadiran: {{ $stats['total_pegawai'] > 0 ? number_format(($stats['sudah_presensi'] / $stats['total_pegawai']) * 100, 1) : 0 }}%<br>
            Ketepatan Waktu: {{ $stats['sudah_presensi'] > 0 ? number_format(($stats['hadir'] / $stats['sudah_presensi']) * 100, 1) : 0 }}%
        </div>
        <div style="text-align:center; margin-right:40px;">
            Pengawas: .......................
        </div>
    </div>

</body>
</html>
