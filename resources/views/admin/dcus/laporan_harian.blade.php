<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Daily Checkup - {{ $tanggal->format('d-m-Y') }}</title>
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
        .col-jam { width: 40px; }
        .col-nama { width: 120px; text-align: left; }
        .col-statuspegawai { width: 60px; }
        .col-jabatan { width: 80px; }
        .col-kategori { width: 80px; }
        .col-hasil { width: 50px; }
        .col-status { width: 55px; }
        .col-tindak { width: 150px; text-align: left; }

        /* bagian info header */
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
        
        /* TAMBAHAN: Style untuk status khusus */
        .status-special { 
            font-style: italic; 
            color: #666; 
        }
    </style>
</head>
<body>
    <div class="title">FORMULIR DAILY CHECKUP</div>

    <!-- Info Header -->
    <table class="info-table">
        <tr>
            <td class="label">Lokasi DCU</td>
            <td class="separator">:</td>
            <td class="value">{{ $company }}</td>
        </tr>
        <tr>
            <td class="label">Pelaksanaan</td>
            <td class="separator">:</td>    
            <td class="value">{{ $pelaksanaan }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal</td>
            <td class="separator">:</td>
            <td class="value">{{ $tanggal->format('d/m/Y') }}</td>
        </tr>
    </table>

    <!-- Tabel Data -->
    <table>
        <thead>
            <tr>
                <th rowspan="2" class="col-no">No</th>
                <th rowspan="2" class="col-jam">Jam</th>
                <th rowspan="2" class="col-nama">Nama Pekerja</th>
                <th rowspan="2" class="col-statuspegawai">Status Pegawai</th>
                <th rowspan="2" class="col-jabatan">Jabatan</th>
                <th rowspan="2" class="col-kategori">Kategori Pekerjaan</th>
                <th colspan="4">Hasil Pemeriksaan</th>
                <th rowspan="2" class="col-status">Status</th>
                <th rowspan="2" class="col-tindak">Tindak Lanjut</th>
            </tr>
            <tr>
                <th class="col-hasil">TD Sistolik<br>(mmHg)</th>
                <th class="col-hasil">TD Diastolik<br>(mmHg)</th>
                <th class="col-hasil">Suhu<br>(°C)</th>
                <th class="col-hasil">SpO₂<br>(%)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pegawais as $i => $pegawai)
                @php 
                    $dcu = $pegawai->dcus->first(); 
                    
                    // TAMBAHAN: Dapatkan status terintegrasi (TIDAK MENGHAPUS KODE ASLI)
                    $statusInfo = \App\Models\Dcu::getStatusDcuPegawai($pegawai, $tanggal);
                @endphp
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $dcu ? \Carbon\Carbon::parse($dcu->jam)->format('H:i') : '-' }}</td>
                    <td style="text-align:left">{{ $pegawai->nama_pegawai }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $pegawai->status_pekerja)) }}</td>
                    <td>{{ $pegawai->jabatan->nama_jabatan ?? '-' }}</td>
                    <td>{{ $pegawai->kategori_pekerjaan ?? '-' }}</td>
                    <td>{{ $dcu ? $dcu->tekanan_darah_sistolik : '-' }}</td>
                    <td>{{ $dcu ? $dcu->tekanan_darah_diastolik : '-' }}</td>
                    <td>{{ $dcu ? number_format($dcu->suhu, 1) : '-' }}</td>
                    <td>{{ $dcu ? $dcu->spo2 : '-' }}</td>
                    
                    {{-- MODIFIKASI: Kolom Status dengan logika terintegrasi --}}
                    <td>
                        @if($dcu)
                            {{-- KODE ASLI: Jika ada DCU, tampilkan FIT/UNFIT --}}
                            @if($dcu->status_hasil === 'fit')
                                FIT
                            @else
                                UNFIT
                            @endif
                        @else
                            {{-- TAMBAHAN: Jika tidak ada DCU, cek alasannya --}}
                            @if($statusInfo['status'] === 'libur')
                                <span class="status-special">LIBUR</span>
                            @elseif(in_array($statusInfo['status'], ['sakit', 'izin', 'cuti', 'dinas']))
                                <span class="status-special">{{ strtoupper($statusInfo['label']) }}</span>
                            @else
                                {{-- KODE ASLI: Default BELUM DCU --}}
                                BELUM DCU
                            @endif
                        @endif
                    </td>
                    
                    {{-- MODIFIKASI: Kolom Tindak Lanjut dengan info tambahan --}}
                    <td style="text-align:left">
                        @if($dcu && $dcu->tindak_lanjut)
                            {{-- KODE ASLI: Tampilkan tindak lanjut jika ada --}}
                            {{ $dcu->tindak_lanjut }}
                        @elseif(!$dcu)
                            {{-- TAMBAHAN: Jika tidak ada DCU, tampilkan alasan --}}
                            @if($statusInfo['status'] === 'libur')
                                <span class="status-special">Jadwal Libur</span>
                            @elseif(in_array($statusInfo['status'], ['sakit', 'izin', 'cuti', 'dinas']))
                                <span class="status-special">{{ $statusInfo['label'] }} (dari Presensi)</span>
                            @else
                                {{-- KODE ASLI: Default - --}}
                                -
                            @endif
                        @else
                            {{-- KODE ASLI: Default - --}}
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="12">Tidak ada data pegawai</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Ringkasan -->
    <div class="ringkasan">
        <b>RINGKASAN:</b> 
        Total Pegawai: {{ $statistik['total_pegawai'] }} | 
        Sudah DCU: {{ $statistik['total_dcu'] }} | 
        Belum DCU: {{ $statistik['belum_dcu'] }} | 
        FIT TO WORK: {{ $statistik['fit'] }} | 
        UNFIT TO WORK: {{ $statistik['unfit'] }}
    </div>

    <!-- TAMBAHAN: Keterangan Status -->
    <div class="ringkasan">
        <b>KETERANGAN:</b> 
        <b>FIT</b> = Layak Bekerja | 
        <b>UNFIT</b> = Tidak Layak Bekerja | 
        <i>LIBUR</i> = Jadwal Libur | 
        <i>SAKIT/IZIN/CUTI/DINAS</i> = Dari Presensi
    </div>

    <!-- Tanda Tangan -->
    <div style="margin-top:5px; display:flex; justify-content:space-between; font-size:9px;">
        <div>
            Total Pegawai FIT   : {{ $statistik['fit'] }} / {{ $statistik['total_dcu'] > 0 ? number_format(($statistik['fit'] / $statistik['total_dcu']) * 100, 1) : 0 }}% <br>
            Total Pegawai UNFIT : {{ $statistik['unfit'] }} / {{ $statistik['total_dcu'] > 0 ? number_format(($statistik['unfit'] / $statistik['total_dcu']) * 100, 1) : 0 }}%
        </div>
        <div style="text-align:center; margin-right:40px;">
            Petugas DCU Jaga : .......................
        </div>
    </div>

</body>
</html>