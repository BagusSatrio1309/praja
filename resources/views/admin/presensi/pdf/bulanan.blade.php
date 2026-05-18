<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekap Presensi Bulanan - {{ $periodeBulan }}</title>
    <style>
        @page { margin: 10mm; size: A4 landscape; }
        body { font-family: Arial, sans-serif; font-size: 10px; color: #000; }

        /* Judul */
        .title {
            text-align: center;
            font-weight: bold;
            font-size: 14px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        /* Header */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }
        .header-table td { padding: 2px 4px; }
        .separator { border-top: 1px solid #000; margin: 5px 0; }
        .label { font-weight: bold; width: 140px; }

        /* Tabel Rekap */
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
        .col-no { width: 25px; }
        .col-id { width: 70px; }
        .col-nama { width: 120px; text-align: left; }
        .col-jabatan { width: 90px; text-align: left; }
        .col-status { width: 40px; }
        
        /* Header colspan */
        .colspan-header {
            background: #e0e0e0;
        }

        /* Ringkasan & tanda tangan */
        .ringkasan {
            margin-top: 10px;
            font-size: 9px;
            border: 1px solid #000;
            padding: 5px;
        }
        .signature {
            margin-top: 25px;
            display: flex;
            justify-content: flex-end;
            font-size: 9px;
        }
        .signature div {
            text-align: center;
            width: 25%;
        }
        .signature .line {
            margin-top: 40px;
            border-top: 1px solid #000;
        }
        
        /* Highlight untuk tanpa keterangan */
        .highlight-tanpa-ket {
            background-color: #ffcccc;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <!-- Judul -->
    <div class="title">LAPORAN REKAP PRESENSI BULANAN</div>

    <!-- Bagian Header -->
    <table class="header-table">
        <tr>
            <td class="label">PERUSAHAAN</td>
            <td>: {{ config('app.name') }}</td>
        </tr>
        <tr>
            <td class="label">PERIODE</td>
            <td>: {{ $periodeBulan }}</td>
        </tr>
        @if($jabatan)
        <tr>
            <td class="label">JABATAN</td>
            <td>: {{ $jabatan->nama_jabatan }}</td>
        </tr>
        @endif
        <tr>
            <td class="label">TANGGAL CETAK</td>
            <td>: {{ now()->isoFormat('DD MMMM YYYY, HH:mm') }} WIB</td>
        </tr>
        <tr>
            <td class="label">TOTAL PEGAWAI</td>
            <td>: {{ $rekapPerPegawai->count() }} Orang</td>
        </tr>
    </table>

    <div class="separator"></div>

    <!-- Tabel Rekap Per Pegawai -->
    <table class="data-table">
        <thead>
            <tr>
                <th rowspan="2" class="col-no">No</th>
                <th rowspan="2" class="col-id">No ID Card</th>
                <th rowspan="2" class="col-nama">Nama Pegawai</th>
                <th rowspan="2" class="col-jabatan">Jabatan</th>
                <th colspan="7" class="colspan-header">Status Kehadiran</th>
            </tr>
            <tr>
                <th class="col-status">Hadir</th>
                <th class="col-status">Terlambat</th>
                <th class="col-status">Izin</th>
                <th class="col-status">Sakit</th>
                <th class="col-status">Cuti</th>
                <th class="col-status">Dinas</th>
                <th class="col-status">Tanpa Ket.</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rekapPerPegawai as $rekap)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $rekap['pegawai']->no_id_card }}</td>
                    <td style="text-align:left">{{ $rekap['pegawai']->nama_pegawai }}</td>
                    <td style="text-align:left">{{ $rekap['pegawai']->jabatan->nama_jabatan ?? '-' }}</td>
                    <td>{{ $rekap['hadir'] }}</td>
                    <td>{{ $rekap['terlambat'] }}</td>
                    <td>{{ $rekap['izin'] }}</td>
                    <td>{{ $rekap['sakit'] }}</td>
                    <td>{{ $rekap['cuti'] }}</td>
                    <td>{{ $rekap['dinas'] }}</td>
                    <td class="{{ $rekap['tanpa_keterangan'] > 0 ? 'highlight-tanpa-ket' : '' }}">
                        {{ $rekap['tanpa_keterangan'] }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="11">Tidak ada data pegawai untuk periode ini</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Ringkasan Statistik Keseluruhan -->
    <div class="ringkasan">
        <b>STATISTIK KEHADIRAN KESELURUHAN:</b><br>
        Total Presensi = {{ $stats['total_presensi'] }},
        Hadir = {{ $stats['hadir'] }},
        Terlambat = {{ $stats['terlambat'] }},
        Izin = {{ $stats['izin'] }},
        Sakit = {{ $stats['sakit'] }},
        Cuti = {{ $stats['cuti'] }},
        Dinas = {{ $stats['dinas'] }},
        Tanpa Keterangan = {{ $stats['tanpa_keterangan'] }}
    </div>

    <!-- Keterangan -->
    <div class="ringkasan">
        <b>KETERANGAN:</b><br>
        • Hadir = Masuk sesuai jadwal<br>
        • Terlambat = Masuk melebihi waktu yang ditentukan<br>
        • Izin = Tidak masuk dengan izin resmi<br>
        • Sakit = Tidak masuk karena sakit<br>
        • Cuti = Cuti resmi<br>
        • Dinas = Tugas dinas luar<br>
        • Tanpa Ket. = Tidak masuk tanpa pemberitahuan / Belum presensi (Alpha)
    </div>

    <!-- Tanda tangan -->
    <div class="signature">
        <div>
            <div>Bondowoso, {{ now()->isoFormat('DD MMMM YYYY') }}</div>
            <div style="margin-top: 5px;">Kepala Bagian HRD</div>
            <div class="line"></div>
        </div>
    </div>

</body>
</html>