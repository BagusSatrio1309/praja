{{-- 
    File: resources/views/admin/dcus/excel/laporan_bulanan.blade.php
    Deskripsi: Template Excel untuk laporan DCU bulanan
--}}

@php
    // Hitung jumlah hari dalam bulan
    $jumlahHari = \Carbon\Carbon::create($tahun, $bulan, 1)->daysInMonth;
    
    // Ambil semua pegawai yang pernah DCU di bulan ini
    $pegawaiList = $dcus->groupBy('pegawai_no_id_card');
@endphp

<table>
    <thead>
        {{-- BARIS 1: JUDUL UTAMA --}}
        <tr>
            <th colspan="{{ 4 + $jumlahHari }}" style="font-weight: bold; font-size: 16pt; text-align: center; vertical-align: middle; height: 40px;">
                FORMULIR DAILY CHECKUP
            </th>
        </tr>
        
        {{-- BARIS 2: SUB JUDUL --}}
        <tr>
            <th colspan="{{ 4 + $jumlahHari }}" style="font-weight: bold; font-size: 14pt; text-align: center; vertical-align: middle;">
                LAPORAN BULANAN - {{ strtoupper($namaBulan[$bulan]) }} {{ $tahun }}
            </th>
        </tr>
        
        {{-- BARIS 3: SPACING --}}
        <tr>
            <th colspan="{{ 4 + $jumlahHari }}" style="height: 5px;"></th>
        </tr>
        
        {{-- BARIS 4-5: INFO HEADER --}}
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: left; vertical-align: middle;">LOKASI DCU</th>
            <th colspan="{{ 2 + $jumlahHari }}" style="text-align: left; vertical-align: middle;">: PT. PPL Port Tanjung Wangi</th>
        </tr>
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: left; vertical-align: middle;">PELAKSANAAN</th>
            <th colspan="{{ 2 + $jumlahHari }}" style="text-align: left; vertical-align: middle;">: MANDIRI / PPL</th>
        </tr>
        
        {{-- BARIS 6: SPACING --}}
        <tr>
            <th colspan="{{ 4 + $jumlahHari }}" style="height: 10px;"></th>
        </tr>
        
        {{-- BARIS 7-8: HEADER TABEL DATA (2 BARIS) --}}
        <tr>
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 30px;">
                No
            </th>
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 200px;">
                Nama Pegawai
            </th>
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 150px;">
                Jabatan
            </th>
            <th colspan="{{ $jumlahHari }}" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000;">
                TANGGAL
            </th>
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 150px;">
                Keterangan
            </th>
        </tr>
        <tr>
            @for($day = 1; $day <= $jumlahHari; $day++)
                <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 25px;">
                    {{ $day }}
                </th>
            @endfor
        </tr>
    </thead>
    
    <tbody>
        @php $no = 1; @endphp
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
                
                // Tentukan status keseluruhan
                if($totalUnfit > 0 && $totalFit > 0) {
                    $statusKeseluruhan = 'Mixed';
                } elseif($totalUnfit > 0) {
                    $statusKeseluruhan = 'Unfit';
                } else {
                    $statusKeseluruhan = 'Fit';
                }
            @endphp
            
            <tr>
                {{-- KOLOM 1: Nomor Urut --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000; font-weight: bold;">
                    {{ $no++ }}
                </td>
                
                {{-- KOLOM 2: Nama Pegawai + No ID Card --}}
                <td style="text-align: left; vertical-align: middle; border: 1px solid #000000; padding-left: 5px;">
                    {{ $pegawai->nama_pegawai }}
                    ({{ $pegawai->no_id_card }})
                </td>
                
                {{-- KOLOM 3: Jabatan --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    {{ $pegawai->jabatan->nama_jabatan ?? '-' }}
                </td>
                
                {{-- KOLOM 4-XX: Status per Tanggal --}}
                @for($day = 1; $day <= $jumlahHari; $day++)
                    <td style="text-align: center; vertical-align: middle; border: 1px solid #000000; font-weight: bold;
                        @if(isset($statusPerTanggal[$day]))
                            @if($statusPerTanggal[$day]['status'] === 'fit')
                                background-color: #D4EDDA; color: #155724;
                            @elseif($statusPerTanggal[$day]['status'] === 'unfit')
                                background-color: #F8D7DA; color: #721C24;
                            @else
                                background-color: #FFF3CD; color: #856404;
                            @endif
                        @else
                            background-color: #F5F5F5; color: #999999;
                        @endif
                    ">
                        @if(isset($statusPerTanggal[$day]))
                            @if($statusPerTanggal[$day]['status'] === 'fit')
                                F
                            @elseif($statusPerTanggal[$day]['status'] === 'unfit')
                                X
                            @else
                                ?
                            @endif
                        @else
                            -
                        @endif
                    </td>
                @endfor
                
                {{-- KOLOM TERAKHIR: Keterangan --}}
                <td style="text-align: left; vertical-align: middle; border: 1px solid #000000; padding-left: 5px;">
                    {{ $statusKeseluruhan }}
                    Hadir: {{ $totalHadir }}x
                    @if(!empty($keterangan))
                        {{ implode(', ', $keterangan) }}
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="{{ 4 + $jumlahHari }}" style="text-align: center; vertical-align: middle; border: 1px solid #000000; padding: 20px; font-style: italic; color: #666666;">
                    Tidak ada data DCU untuk bulan {{ $namaBulan[$bulan] }} {{ $tahun }}
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

{{-- TABEL TERPISAH UNTUK KETERANGAN DAN STATISTIK --}}
<table>
    <tbody>
        {{-- SPACING --}}
        <tr>
            <td colspan="{{ 4 + $jumlahHari }}" style="height: 15px;"></td>
        </tr>
        
        {{-- KETERANGAN SIMBOL --}}
        <tr>
            <td colspan="{{ 4 + $jumlahHari }}" style="font-weight: bold; background-color: #F5F5F5; border: 2px solid #000000; text-align: left; padding: 8px; vertical-align: middle;">
                KETERANGAN SIMBOL: F = FIT (Fit To Work) | X = UNFIT (Unfit To Work) | - = Tidak Ada Pemeriksaan
            </td>
        </tr>
        
        {{-- KRITERIA --}}
        <tr>
            <td colspan="{{ 4 + $jumlahHari }}" style="background-color: #FFFACD; border: 2px solid #000000; text-align: left; padding: 8px; vertical-align: middle;">
                KRITERIA FIT: TD Sistolik 100-139 mmHg | TD Diastolik 65-89 mmHg | Suhu 35.7-37.5°C | SpO2 ≥95% || KRITERIA UNFIT: Jika salah satu parameter di luar range FIT
            </td>
        </tr>
        
        {{-- SPACING --}}
        <tr>
            <td colspan="{{ 4 + $jumlahHari }}" style="height: 10px;"></td>
        </tr>
        
        {{-- STATISTIK --}}
        <tr>
            <td colspan="{{ 4 + $jumlahHari }}" style="font-weight: bold; background-color: #E7E7E7; border: 2px solid #000000; text-align: left; padding: 8px; vertical-align: middle;">
                STATISTIK BULAN {{ strtoupper($namaBulan[$bulan]) }} {{ $tahun }}
            </td>
        </tr>
        
        <tr>
            <td colspan="2" style="font-weight: bold; text-align: left; border: 1px solid #000000; padding: 5px;">
                Total Pegawai
            </td>
            <td colspan="{{ 2 + $jumlahHari }}" style="text-align: left; border: 1px solid #000000; padding: 5px;">
                {{ $statistik['total_pegawai'] ?? 0 }} pegawai
            </td>
        </tr>
        
        <tr>
            <td colspan="2" style="font-weight: bold; text-align: left; border: 1px solid #000000; padding: 5px;">
                Total Pemeriksaan
            </td>
            <td colspan="{{ 2 + $jumlahHari }}" style="text-align: left; border: 1px solid #000000; padding: 5px;">
                {{ $statistik['total_pemeriksaan'] ?? 0 }} pemeriksaan
            </td>
        </tr>
        
        <tr>
            <td colspan="2" style="font-weight: bold; text-align: left; border: 1px solid #000000; padding: 5px; background-color: #D4EDDA;">
                FIT TO WORK
            </td>
            <td colspan="{{ 2 + $jumlahHari }}" style="text-align: left; border: 1px solid #000000; padding: 5px; background-color: #D4EDDA;">
                {{ $statistik['fit'] ?? 0 }} pemeriksaan
            </td>
        </tr>
        
        <tr>
            <td colspan="2" style="font-weight: bold; text-align: left; border: 1px solid #000000; padding: 5px; background-color: #F8D7DA;">
                UNFIT TO WORK
            </td>
            <td colspan="{{ 2 + $jumlahHari }}" style="text-align: left; border: 1px solid #000000; padding: 5px; background-color: #F8D7DA;">
                {{ $statistik['unfit'] ?? 0 }} pemeriksaan
            </td>
        </tr>
        
        <tr>
            <td colspan="2" style="font-weight: bold; text-align: left; border: 1px solid #000000; padding: 5px;">
                Jumlah Hari Kerja
            </td>
            <td colspan="{{ 2 + $jumlahHari }}" style="text-align: left; border: 1px solid #000000; padding: 5px;">
                {{ $jumlahHari }} hari
            </td>
        </tr>
        
        {{-- SPACING --}}
        <tr>
            <td colspan="{{ 4 + $jumlahHari }}" style="height: 15px;"></td>
        </tr>
        
        {{-- FOOTER --}}
        <tr>
            <td colspan="{{ 4 + $jumlahHari }}" style="text-align: center; font-style: italic; border: 1px solid #000000; padding: 8px; background-color: #F9F9F9;">
                Pertamina Trans Kontinental - Dokumen ini berisi informasi kesehatan pegawai yang bersifat rahasia
            </td>
        </tr>
    </tbody>
</table>