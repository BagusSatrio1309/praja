{{-- File: resources/views/admin/dcus/surat_izin_tidak_layakkerja.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Unfit to Work</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            margin: 40px 60px;
            line-height: 1.5;
        }
        .header {
            text-align: right;
            margin-bottom: 20px;
        }
        .header img {
            height: 45px;
        }
        .title {
            text-align: center;
            font-weight: bold;
            margin-top: 10px;
            margin-bottom: 20px;
        }
        .content {
            text-align: justify;
            margin-top: 20px;
        }
        table {
            margin-top: 10px;
            margin-bottom: 15px;
            width: 100%;
        }
        td {
            padding: 3px 0;
            vertical-align: top;
        }
        ol {
            margin-left: 20px;
            margin-top: 8px;
        }
        .footer {
            margin-top: 70px;
        }
        .ttd {
            width: 45%;
            text-align: center;
            vertical-align: top;
            font-size: 12pt;
        }
        .space {
            height: 80px; /* jarak tanda tangan */
        }
    </style>
</head>
<body>
    {{-- Header --}}
    <div class="header">
        <img src="{{ public_path('img/logo.pertamina.png') }}" alt="Logo Pertamina">
    </div>

    {{-- Judul --}}
    <div class="title">
        Surat Keterangan <i>Unfit to Work</i>
    </div>

    {{-- Isi Surat --}}
    <div class="content">
        Berdasarkan hasil Pemeriksaan <i>Daily Check Up</i> Pekerja High Risk Pertamina Trans Kontinental,
        dengan ini menjelaskan bahwa pekerja sebagai berikut:

        <table>
            <tr>
                <td width="28%">Nama</td>
                <td width="5%">:</td>
                <td>{{ $dcu->pegawai->nama_pegawai ?? '-' }}</td>
            </tr>
            <tr>
                <td>No Pegawai</td>
                <td>:</td>
                <td>{{ $dcu->pegawai->no_id_card ?? '-' }}</td>
            </tr>
            <tr>
                <td>Fungsi</td>
                <td>:</td>
                <td>{{ $dcu->pegawai->jabatan->fungsi ?? '-' }}</td>
            </tr>
            <tr>
                <td>Jabatan</td>
                <td>:</td>
                <td>{{ $dcu->pegawai->jabatan->nama_jabatan ?? '-' }}</td>
            </tr>
            <tr>
                <td>Lokasi Kerja</td>
                <td>:</td>
                <td>PT. PPL Port Tanjung Wangi</td>
            </tr>
            <tr>
                <td>Tanggal Pemeriksaan</td>
                <td>:</td>
                <td>{{ \Carbon\Carbon::parse($dcu->tanggal)->translatedFormat('d F Y') }}</td>
            </tr>
        </table>

        <p> Dinyatakan <i>Unfit to Work</i> (tidak layak untuk bekerja) pada hari ini, kemudian yang bersangkutan disarankan untuk: </P>
        <ol>
            <li>Melakukan pemeriksaan lanjutan atau tindak lanjut pada Fasilitas Kesehatan.</li>
            <li>Melaporkan hasil pemeriksaan Kesehatan kepada fungsi Health Perusahaan.</li>
        </ol>

        <p> Demikian surat keterangan ini dibuat agar dapat dipergunakan sebagaimana mestinya. </p>
    </div>

    {{-- Tanda Tangan --}}
    <div class="footer">
        <table width="100%">
            <tr>
                <td class="ttd">
                    TTD Pekerja<br><div class="space"></div>
                    ({{ $dcu->pegawai->nama_pegawai ?? '............................' }})
                </td>
                <td class="ttd">
                <td class="ttd">
                    Mengetahui,<br>PIC DCU<br><div class="space"></div>
                    (....................................)
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
