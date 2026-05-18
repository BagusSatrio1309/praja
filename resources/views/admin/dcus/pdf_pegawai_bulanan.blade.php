<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan DCU Bulanan</title>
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
        
        /* TAMBAHAN: Style untuk status khusus */
        .status-special { 
            font-style: italic; 
            color: #666; 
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
                <td class="label">Periode Laporan</td>
                <td>: {{ $namaBulan[$bulan] }} {{ $tahun }}</td>
            </tr>
            <tr>
                <td class="label">Total Pemeriksaan</td>
                <td>: {{ $statistik['total_pemeriksaan'] }} kali pemeriksaan</td>
            </tr>
        </table>
    </div>

    <!-- Tabel Pemeriksaan Bulanan -->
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
            @foreach($tanggalBulan as $i => $tgl)
                @php 
                    $key = $tgl->format('Y-m-d'); 
                    $dcu = $dcus->get($key); 
                    
                    // TAMBAHAN: Dapatkan status terintegrasi untuk setiap tanggal
                    $statusInfo = \App\Models\Dcu::getStatusDcuPegawai($pegawai, $tgl);
                @endphp
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $tgl->format('d/m/Y') }}</td>
                    
                    {{-- KODE ASLI --}}
                    <td>{{ $dcu ? \Carbon\Carbon::parse($dcu->jam)->format('H.i') : '-' }}</td>
                    <td>{{ $dcu ? $dcu->suhu : '-' }}</td>
                    <td>{{ $dcu ? $dcu->tekanan_darah_sistolik : '-' }}</td>
                    <td>{{ $dcu ? $dcu->tekanan_darah_diastolik : '-' }}</td>
                    <td>{{ $dcu ? $dcu->spo2 : '-' }}</td>
                    
                    {{-- MODIFIKASI: Kolom Status dengan logika terintegrasi --}}
                    <td>
                        @if($dcu)
                            {{-- KODE ASLI: Jika ada DCU, tampilkan status hasil --}}
                            {{ strtoupper($dcu->status_hasil) }}
                        @else
                            {{-- TAMBAHAN: Jika tidak ada DCU, cek alasannya --}}
                            @if($statusInfo['status'] === 'libur')
                                <span class="status-special">LIBUR</span>
                            @elseif(in_array($statusInfo['status'], ['sakit', 'izin', 'cuti', 'dinas']))
                                <span class="status-special">{{ strtoupper($statusInfo['label']) }}</span>
                            @else
                                {{-- KODE ASLI: Default - --}}
                                -
                            @endif
                        @endif
                    </td>
                    
                    {{-- MODIFIKASI: Kolom Tindak Lanjut dengan info tambahan --}}
                    <td style="text-align:left">
                        @if($dcu)
                            {{-- KODE ASLI: Tampilkan tindak lanjut jika ada --}}
                            {{ $dcu->tindak_lanjut ?? '' }}
                        @else
                            {{-- TAMBAHAN: Jika tidak ada DCU, tampilkan alasan --}}
                            @if($statusInfo['status'] === 'libur')
                                <span class="status-special">Jadwal Libur</span>
                            @elseif(in_array($statusInfo['status'], ['sakit', 'izin', 'cuti', 'dinas']))
                                <span class="status-special">{{ $statusInfo['label'] }}</span>
                            @else
                                {{-- KODE ASLI: Default kosong --}}
                                
                            @endif
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Keterangan Status -->
    <div class="ringkasan">
        <b>KETERANGAN STATUS:</b><br>
        FIT = Layak Bekerja (Semua parameter normal)<br>
        UNFIT = Tidak Layak Bekerja (Ada parameter di luar batas normal)<br>
        {{-- TAMBAHAN: Keterangan status baru --}}
        <i>LIBUR</i> = Jadwal Libur (dari Sistem Jadwal)<br>
        <i>SAKIT/IZIN/CUTI/DINAS</i> = Status dari Input Presensi Manual<br>
        - = Tidak Ada Pemeriksaan
    </div>

    <!-- Ringkasan -->
    <div class="ringkasan">
        <b>Ringkasan Bulan {{ $namaBulan[$bulan] }} {{ $tahun }}:</b><br>
        Total Pemeriksaan: {{ $statistik['total_pemeriksaan'] }} kali<br>
        Status FIT: {{ $statistik['fit'] }} kali<br>
        Status UNFIT: {{ $statistik['unfit'] }} kali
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