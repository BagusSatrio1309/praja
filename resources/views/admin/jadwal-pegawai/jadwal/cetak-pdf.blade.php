{{-- File: resources/views/admin/jadwal-pegawai/jadwal/cetak-pdf.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Jadwal Shift {{ $jabatan->nama_jabatan }}</title>
    <style>
        @page {
            margin: 20mm;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9px;
            line-height: 1.2;
            transform: scale(0.9);
        }
        
        .header { 
            text-align: center;
            margin-bottom: 15px;
            /* background: #28a745; */
            color: black;
            padding: 12px 10px;
        }
        
        .header h2 {
            margin: 0 0 3px 0;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .header p {
            margin: 0;
            font-size: 11px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        
        th, td {
            border: 1px solid #333;
            padding: 4px 3px;
            text-align: center;
            vertical-align: middle;
        }
        
        thead th {
            background: white;
            color: black;
            font-weight: bold;
            font-size: 10px;
            padding: 5px 2px;
        }
        
        thead th.header-nama {
            min-width: 70px;
            width: 70px;
            text-align: center;
        }
        
        thead th.header-tanggal {
            font-size: 7px;
            padding: 3px 1px;
            width: 22px;
            background: white;
            color: black;
        }
        
        .kelompok-row {
            background: #e9ecef;
            font-weight: bold;
            text-align: left;
            padding: 5px 8px !important;
            font-size: 9px;
            color: #2c3e50;
        }
        
        .kelompok-row i {
            font-style: normal;
            margin-right: 3px;
        }
        
        td.nama-cell {
            text-align: left;
            padding-left: 8px !important;
            font-weight: bold;
            font-size: 9px;
            color: #000;
            width: 70px;
            white-space: normal;
        }
        
        td.shift-cell {
            font-weight: bold;
            font-size: 8px;
            padding: 4px 2px;
        }
        
        /* Warna untuk setiap shift - disesuaikan dengan jenis_shift */
        .shift-P, .shift-PS {
            background: #28a745 !important;
            color: white !important;
        }
        
        .shift-S, .shift-SM {
            background: #ffc107 !important;
            color: #000 !important;
        }
        
        .shift-M {
            background: #6c757d !important;
            color: white !important;
        }
        
        .shift-L {
            background: #e74c3c !important;
            color: white !important;
        }
        
        .shift-H {
            background: #17a2b8 !important;
            color: white !important;
        }
        
        .shift-none {
            background: #f8f9fa !important;
            color: #adb5bd !important;
        }
        
        .legend {
            margin-top: 12px;
            padding: 10px;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            page-break-inside: avoid;
        }
        
        .legend h4 {
            font-size: 10px;
            margin: 0 0 8px 0;
            color: #2c3e50;
            font-weight: bold;
        }
        
        .legend-items {
            display: table;
            width: 100%;
        }
        
        .legend-item {
            display: table-cell;
            padding: 3px 8px;
            font-size: 8px;
            vertical-align: middle;
        }
        
        .legend-box {
            display: inline-block;
            width: 20px;
            height: 14px;
            border: 1px solid #333;
            margin-right: 4px;
            vertical-align: middle;
        }
        
        .legend-text {
            vertical-align: middle;
            font-weight: bold;
        }
    </style>
</head>
<body>
    {{-- HEADER --}}
    <div class="header">
        <h2>JADWAL SHIFT PERSONIL {{ strtoupper($jabatan->nama_jabatan) }}</h2>
        <p>PERIODE BULAN {{ strtoupper($namaBulan) }} {{ $tahun }}</p>
    </div>

    {{-- TABEL JADWAL --}}
    <table>
        <thead>
            <tr>
                <th rowspan="2" class="header-nama">Nama</th>
                <th colspan="{{ $jumlahHari }}">Tanggal</th>
            </tr>
            <tr>
                @for($hari = 1; $hari <= $jumlahHari; $hari++)
                <th class="header-tanggal">{{ $hari }}</th>
                @endfor
            </tr>
        </thead>
        <tbody>
            @foreach($jadwalByKelompok as $kelompokId => $jadwalKelompok)
                @php
                    if ($kelompokId) {
                        $kelompokNama = $jadwalKelompok->first()->kelompokShift->nama_kelompok ?? 'Tanpa Kelompok';
                    } else {
                        $kelompokNama = '(NON-SHIFT)';
                    }
                    
                    $jadwalByPegawai = $jadwalKelompok->groupBy('pegawai_no_id_card');
                @endphp

                {{-- Header Kelompok --}}
                <tr>
                    <td colspan="{{ $jumlahHari + 1 }}" class="kelompok-row">
                        {{ $kelompokNama }}
                    </td>
                </tr>

                {{-- Data Pegawai --}}
                @foreach($jadwalByPegawai as $pegawaiId => $jadwalPegawai)
                    @php
                        $pegawai = $jadwalPegawai->first()->pegawai;
                        
                        // Buat array jadwal per tanggal
                        $jadwalPerTanggal = [];
                        foreach($jadwalPegawai as $j) {
                            $jadwalPerTanggal[$j->tanggal->day] = $j;
                        }
                    @endphp
                    <tr>
                        <td class="nama-cell">{{ $pegawai->nama_pegawai }}</td>
                        
                        @for($hari = 1; $hari <= $jumlahHari; $hari++)
                            @php
                                $jadwalHariIni = $jadwalPerTanggal[$hari] ?? null;
                                $kodeShift = $jadwalHariIni ? $jadwalHariIni->jenisShift->kode_shift : '-';
                            @endphp
                            <td class="shift-cell shift-{{ $kodeShift }}">{{ $kodeShift }}</td>
                        @endfor
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>

    {{-- LEGENDA - Ambil dari jenis shift yang ada di jabatan ini --}}
    <div class="legend">
        <h4>Keterangan:</h4>
        <div class="legend-items">
            @php
                // Ambil semua jenis shift untuk jabatan ini
                $jenisShifts = \App\Models\JenisShift::where('jabatan_id', $jabatan->id)
                    ->orderBy('kode_shift')
                    ->get();
                
                // Mapping warna untuk setiap kode shift
                $colorMap = [
                    'P' => '#28a745',
                    'PS' => '#28a745',
                    'S' => '#ffc107',
                    'SM' => '#ffc107',
                    'M' => '#6c757d',
                    'L' => '#e74c3c',
                    'H' => '#17a2b8',
                ];
            @endphp
            
            @foreach($jenisShifts as $shift)
                <div class="legend-item">
                    <span class="legend-box" style="background: {{ $colorMap[$shift->kode_shift] ?? '#dee2e6' }};"></span>
                    <span class="legend-text">{{ $shift->kode_shift }}: {{ $shift->nama_shift }}</span>
                    @if($shift->jam_mulai && $shift->jam_selesai)
                        <span style="font-size: 7px; color: #6c757d;">
                            ({{ \Carbon\Carbon::parse($shift->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($shift->jam_selesai)->format('H:i') }})
                        </span>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>