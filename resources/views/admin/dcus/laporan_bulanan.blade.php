<!DOCTYPE html>
<html>
<head>
    <title>Laporan DCU Bulanan - {{ $namaBulan[$bulan] }} {{ $tahun }}</title>
    <meta charset="utf-8">
    <style>
        @page {
            margin: 1cm;
            size: A4 landscape;
        }
        
        * {
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            font-size: 8px;
            line-height: 1.1;
            margin: 0;
            padding: 0;
            color: #000;
        }
        
        .header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 2px solid #000;
            padding-bottom: 2px;
        }
        
        .header h1 {
            margin: 0 0 3px 0;
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .header h2 {
            margin: 0 0 5px 0;
            font-size: 14px;
            font-weight: bold;
        }
        
        .header .company-info {
            font-size: 9px;
            margin-top: 3px;
            color: #000;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            border: 2px solid #000;
            background: #fff;
        }
        
        th, td {
            border: 1px solid #000;
            text-align: center;
            vertical-align: middle;
            padding: 3px 2px;
        }
        
        th {
            background-color: #fff;
            font-weight: bold;
            font-size: 9px;
        }
        
        .col-no {
            width: 3%;
            background-color: #fff;
            font-size: 9px;
        }
        
        .col-nama {
            width: 15%;
        }
        
        /* Isi kolom nama rata kiri */
        .col-nama td, 
        tbody .col-nama {
            text-align: left !important;
            padding-left: 4px !important;
        }
        
        .col-status {
            width: 6%;
        }
        
        .col-jabatan {
            width: 16%;
            font-size: 8px;
        }
        
        .col-day {
            width: 1.8%;
            padding: 2px 1px !important;
        }
        
        .col-keterangan {
            width: 12%;
            font-size: 8px;
        }
        
        /* Isi kolom keterangan rata kiri */
        .col-keterangan td,
        tbody .col-keterangan {
            text-align: left !important;
            padding: 2px !important;
        }
        
        .employee-name {
            font-weight: normal;
            font-size: 8px;
            display: block;
            margin-bottom: 1px;
        }
        
        .employee-id {
            font-size: 6px;
            color: #000;
            font-style: italic;
        }
        
        .status-badge {
            font-size: 6px;
            padding: 1px 3px;
            border-radius: 2px;
            color: #000;
            background: #fff;
        }
        
        .badge-active {
            background-color: #fff;
            color: #000;
        }
        
        .badge-inactive {
            background-color: #fff;
            color: #000;
        }
        
        .status-icon {
            font-weight: bold;
            font-size: 10px;
            color: #000;
        }
        
        .icon-fit {
            color: #28a745;
        }
        
        .icon-unfit {
            color: #dc3545;
        }
        
        .icon-absent {
            color: #999;
        }
        
        .row-fit {
            background-color: #fff;
        }
        
        .row-unfit {
            background-color: #fff;
        }
        
        .row-mixed {
            background-color: #fff;
        }
        
        .inactive-day {
            background-color: #f5f5f5;
            color: #999;
        }
        
        .keterangan-text {
            line-height: 1.2;
        }
        
        .status-summary {
            font-weight: bold;
            font-size: 8px;
            margin-bottom: 2px;
        }
        
        .legend {
            font-size: 7px;
            margin: 8px 0;
            padding: 6px;
            background: #fff;
            border: 1px solid #000;
            border-radius: 3px;
        }
        
        .legend-title {
            font-weight: bold;
            margin-bottom: 3px;
        }
        
        .legend-items {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            gap: 2px;
        }
        
        .footer {
            margin-top: 10px;
            text-align: center;
            font-size: 7px;
            color: #000;
            border-top: 1px solid #000;
            padding-top: 5px;
        }
        
        .info-section {
            background: #fff;
            padding: 6px;
            margin: 8px 0;
            border: 1px solid #000;
            border-radius: 3px;
            font-size: 7px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
        }
        
        /* Print optimizations */
        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            table {
                page-break-inside: auto;
            }
            
            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
            
            thead {
                display: table-header-group;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>FORMULIR DAILY CHECKUP</h1>
        <h2>LAPORAN BULANAN - {{ strtoupper($namaBulan[$bulan]) }} {{ $tahun }}</h2>
        <div style="margin-top: 5px; margin-bottom: 8px; text-align: left;">
            <table style="border: none; border-collapse: collapse; width: 100%;">
                <tr>
                    <td style="border: none; padding: 1px 0; font-size: 8px; width: 120px; text-align: left;">LOKASI DCU</td>
                    <td style="border: none; padding: 1px 0; font-size: 8px; text-align: left;">: PT. PPL Port Tanjung Wangi</td>
                </tr>
                <tr>
                    <td style="border: none; padding: 1px 0; font-size: 8px; text-align: left;">PELAKSANAAN</td>
                    <td style="border: none; padding: 1px 0; font-size: 8px; text-align: left;">: MANDIRI / PPL</td>
                </tr>
            </table>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th rowspan="2" class="col-no">No</th>
                <th rowspan="2" class="col-nama">Nama Pegawai</th>
                <th rowspan="2" class="col-jabatan">Jabatan</th>
                <th colspan="31" style="border: 1px solid #000; text-align: center; font-size: 8px; font-weight: bold;">TANGGAL</th>
                <th rowspan="2" class="col-keterangan">Keterangan</th>
            </tr>
            <tr>
                @for($day = 1; $day <= 31; $day++)
                    <th class="col-day">{{ $day }}</th>
                @endfor
            </tr>
        </thead>
        <tbody>
            @php
                // Ambil semua pegawai yang pernah DCU di bulan ini
                $pegawaiList = $dcus->groupBy('pegawai_no_id_card');
                $no = 1;
                
                // Hitung jumlah hari dalam bulan
                $jumlahHari = \Carbon\Carbon::create($tahun, $bulan, 1)->daysInMonth;
            @endphp
            
            @forelse($pegawaiList as $noIdCard => $dcuPegawai)
                @php
                    $pegawai = $dcuPegawai->first()->pegawai;
                    
                    // Buat array untuk menyimpan status per tanggal
                    $statusPerTanggal = [];
                    foreach($dcuPegawai as $dcu) {
                        $tanggal = $dcu->tanggal->day;
                        $statusPerTanggal[$tanggal] = [
                            'status' => $dcu->status_hasil,
                            'dcu' => $dcu
                        ];
                    }
                    
                    // Hitung statistik pegawai ini
                    $totalHadir = count($statusPerTanggal);
                    $totalFit = $dcuPegawai->where('status_hasil', 'fit')->count();
                    $totalUnfit = $dcuPegawai->where('status_hasil', 'unfit')->count();
                    
                    $keterangan = [];
                    if($totalFit > 0) $keterangan[] = "FIT:{$totalFit}";
                    if($totalUnfit > 0) $keterangan[] = "UNFIT:{$totalUnfit}";
                    
                    // Tentukan status keseluruhan dan class row
                    $rowClass = 'row-fit';
                    if($totalUnfit > 0 && $totalFit > 0) {
                        $statusKeseluruhan = 'Mixed';
                        $rowClass = 'row-mixed';
                    } elseif($totalUnfit > 0) {
                        $statusKeseluruhan = 'Unfit';
                        $rowClass = 'row-unfit';
                    } else {
                        $statusKeseluruhan = 'Fit';
                    }
                @endphp
                
                <tr class="{{ $rowClass }}">
                    <td class="col-no" style="font-weight: bold; background-color: #fff;">{{ $no++ }}</td>
                    <td class="col-nama">
                        <span class="employee-name">{{ $pegawai->nama_pegawai }}</span>
                        <span class="employee-id">{{ $pegawai->no_id_card }}</span>
                    </td>
                    <td class="col-jabatan">
                        {{ $pegawai->jabatan->nama_jabatan ?? '-' }}
                    </td>
                    
                    {{-- Kolom tanggal 1-31 --}}
                    @for($day = 1; $day <= 31; $day++)
                        <td class="col-day @if($day > $jumlahHari) inactive-day @endif">
                            @if($day <= $jumlahHari)
                                @if(isset($statusPerTanggal[$day]))
                                    @php $status = $statusPerTanggal[$day]['status']; @endphp
                                    @if($status === 'fit')
                                        <span class="status-icon icon-fit">F</span>
                                    @elseif($status === 'unfit')
                                        <span class="status-icon icon-unfit">X</span>
                                    @else
                                        <span class="status-icon icon-absent">?</span>
                                    @endif
                                @else
                                    <span class="icon-absent">-</span>
                                @endif
                            @else
                                <span class="icon-absent">-</span>
                            @endif
                        </td>
                    @endfor
                    
                    <td class="col-keterangan">
                        <div class="keterangan-text">
                            <div class="status-summary">{{ $statusKeseluruhan }}</div>
                            <div>Hadir: {{ $totalHadir }}x</div>
                            @if(!empty($keterangan))
                                <div>{{ implode(', ', $keterangan) }}</div>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="35" style="text-align: center; padding: 20px; font-size: 9px;">
                        Tidak ada data DCU untuk bulan {{ $namaBulan[$bulan] }} {{ $tahun }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="legend">
        <div class="legend-title">KETERANGAN SIMBOL:</div>
        <div class="legend-items">
            <div class="legend-item">
                <span class="status-icon icon-fit">F</span> = FIT (Fit To Work)
            </div>
            <div class="legend-item">
                <span class="status-icon icon-unfit">X</span> = UNFIT (Unfit To Work)
            </div>
            <div class="legend-item">
                <span class="status-icon icon-absent">-</span> = Tidak Ada Pemeriksaan
            </div>
        </div>
        <div style="margin-top: 5px; font-size: 7px;">
            <strong>Kriteria FIT:</strong> TD Sistolik 100-139 mmHg | TD Diastolik 65-89 mmHg | Suhu 35.7-37.5°C | SpO2 ≥95%<br>
            <strong>Kriteria UNFIT:</strong> Jika salah satu parameter di luar range FIT
        </div>
    </div>

    <div class="info-section">
        <div class="info-row">
            <span><strong>Total Pegawai:</strong></span>
            <span>{{ $statistik['total_pegawai'] ?? 0 }} pegawai</span>
        </div>
        <div class="info-row">
            <span><strong>Total Pemeriksaan:</strong></span>
            <span>{{ $statistik['total_pemeriksaan'] ?? 0 }} pemeriksaan</span>
        </div>
        <div class="info-row">
            <span><strong>FIT TO WORK:</strong></span>
            <span>{{ $statistik['fit'] ?? 0 }} pemeriksaan</span>
        </div>
        <div class="info-row">
            <span><strong>UNFIT TO WORK:</strong></span>
            <span>{{ $statistik['unfit'] ?? 0 }} pemeriksaan</span>
        </div>
        <div class="info-row">
            <span><strong>Jumlah Hari Kerja:</strong></span>
            <span>{{ $jumlahHari }} hari</span>
        </div>
    </div>

    <div class="footer">
        <p><strong>Pertamina Trans Kontinental</strong> - Dokumen ini berisi informasi kesehatan pegawai yang bersifat rahasia</p>
    </div>
</body>
</html> 