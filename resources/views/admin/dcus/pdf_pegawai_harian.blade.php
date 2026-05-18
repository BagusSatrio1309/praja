<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan DCU Harian - {{ $pegawai->nama_pegawai }} - {{ $tanggal->format('d-m-Y') }}</title>
    <style>
        @page { margin: 10mm; size: A4 portrait; }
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
        .header-table, .info-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }
        .header-table td { padding: 2px 4px; }
        .separator { border-top: 1px solid #000; margin: 5px 0; }

        /* Kotak Informasi Pegawai */
        .info-box {
            border: 1px solid #000;
            padding: 6px;
            margin-top: 5px;
        }
        .info-table td { padding: 2px 4px; }
        .label { font-weight: bold; width: 140px; }

        /* Tabel Pemeriksaan */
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
        .col-tanggal { width: 60px; }
        .col-jam { width: 40px; }
        .col-hasil { width: 50px; }
        .col-status { width: 55px; }
        .col-tindak { width: 150px; text-align: left; }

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
            width: 30%;
        }
        .signature .line {
            margin-top: 40px;
            border-top: 1px solid #000;
        }
    </style>
</head>
<body>

    <!-- Judul -->
    <div class="title">FORMULIR DAILY CHECKUP</div>

    <!-- Bagian Lokasi & Pelaksanaan -->
    <table class="header-table">
        <tr>
            <td class="label">LOKASI DCU</td>
            <td>: {{ $company }}</td>
        </tr>
        <tr>
            <td class="label">PELAKSANAAN</td>
            <td>: {{ $pelaksanaan }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal</td>
            <td>: {{ $tanggal->format('d/m/Y') }}</td>
        </tr>
    </table>

    <div class="separator"></div>

    <!-- Kotak Informasi Pegawai -->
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
                <td class="label">Total Pemeriksaan</td>
                <td>: {{ $statistik['total_pemeriksaan'] }} kali</td>
            </tr>
        </table>
    </div>

    <!-- Tabel Pemeriksaan Harian -->
    <table class="data-table">
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th class="col-tanggal">Tanggal</th>
                <th class="col-jam">Jam</th>
                <th class="col-hasil">Suhu (°C)</th>
                <th class="col-hasil">Sistolik</th>
                <th class="col-hasil">Diastolik</th>
                <th class="col-hasil">SpO₂ (%)</th>
                <th class="col-status">Status</th>
                <th class="col-tindak">Tindak Lanjut</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>{{ $tanggal->format('d/m/Y') }}</td>
                <td>{{ $dcu ? \Carbon\Carbon::parse($dcu->jam)->format('H.i') : '-' }}</td>
                <td>{{ $dcu->suhu ?? '-' }}</td>
                <td>{{ $dcu->tekanan_darah_sistolik ?? '-' }}</td>
                <td>{{ $dcu->tekanan_darah_diastolik ?? '-' }}</td>
                <td>{{ $dcu->spo2 ?? '-' }}</td>
                <td>{{ $dcu ? strtoupper(substr($dcu->status_hasil,0,1)) : '-' }}</td>
                <td style="text-align:left">{{ $dcu->tindak_lanjut ?? '' }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Keterangan Simbol -->
    <div class="ringkasan">
        <b>KETERANGAN SIMBOL:</b><br>
        N = Normal/Aman<br>
        W = Waspada/Perhatian<br>
        P = Peringatan<br>
        K = Kritis<br>
        - = Tidak Ada Pemeriksaan
    </div>

    <!-- Ringkasan -->
    <div class="ringkasan">
        <b>Ringkasan:</b>
        Status = {{ strtoupper($statistik['status']) }}
    </div>

    <!-- Tanda tangan -->
    <div class="signature">
        <div>
            <div>Petugas DCU</div>
            <div class="line"></div>
        </div>
    </div>

</body>
</html>
