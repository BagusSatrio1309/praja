{{-- 
    File: resources/views/admin/presensi/excel/bulanan.blade.php
    Deskripsi: Template Excel untuk laporan rekap presensi bulanan semua pegawai
--}}

<table>
    <thead>
        {{-- BARIS 1: JUDUL UTAMA --}}
        <tr>
            <th colspan="11" style="font-weight: bold; font-size: 16pt; text-align: center; vertical-align: middle; height: 40px;">
                LAPORAN REKAP PRESENSI BULANAN
            </th>
        </tr>
        
        {{-- BARIS 2: SPACING --}}
        <tr>
            <th colspan="11" style="height: 5px;"></th>
        </tr>
        
        {{-- BARIS 3-7: INFO HEADER --}}
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: left; vertical-align: middle;">PERUSAHAAN</th>
            <th colspan="9" style="text-align: left; vertical-align: middle;">: PT. PPL Port Tanjung Wangi</th>
        </tr>
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: left; vertical-align: middle;">PERIODE</th>
            <th colspan="9" style="text-align: left; vertical-align: middle;">: {{ $periodeBulan }}</th>
        </tr>
        @if($jabatan)
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: left; vertical-align: middle;">JABATAN</th>
            <th colspan="9" style="text-align: left; vertical-align: middle;">: {{ $jabatan->nama_jabatan }}</th>
        </tr>
        @endif
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: left; vertical-align: middle;">TANGGAL CETAK</th>
            <th colspan="9" style="text-align: left; vertical-align: middle;">: {{ \Carbon\Carbon::now()->locale('id')->isoFormat('DD MMMM YYYY, HH:mm') }} WIB</th>
        </tr>
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: left; vertical-align: middle;">TOTAL PEGAWAI</th>
            <th colspan="9" style="text-align: left; vertical-align: middle;">: {{ $rekapPerPegawai->count() }} Orang</th>
        </tr>
        
        {{-- BARIS 8: SPACING --}}
        <tr>
            <th colspan="11" style="height: 10px;"></th>
        </tr>
        
        {{-- BARIS 9-10: HEADER TABEL DATA (2 BARIS) --}}
        <tr>
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 30px;">
                No
            </th>
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 100px;">
                No ID Card
            </th>
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 200px;">
                Nama Pegawai
            </th>
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 150px;">
                Jabatan
            </th>
            <th colspan="7" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000;">
                Status Kehadiran
            </th>
        </tr>
        <tr>
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 60px;">
                Hadir
            </th>
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 60px;">
                Terlambat
            </th>
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 60px;">
                Izin
            </th>
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 60px;">
                Sakit
            </th>
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 60px;">
                Cuti
            </th>
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 60px;">
                Dinas
            </th>
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 80px;">
                Tanpa Ket.
            </th>
        </tr>
    </thead>
    
    <tbody>
        @forelse($rekapPerPegawai as $rekap)
            <tr>
                {{-- KOLOM 1: Nomor Urut --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    {{ $loop->iteration }}
                </td>
                
                {{-- KOLOM 2: No ID Card --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    {{ $rekap['pegawai']->no_id_card }}
                </td>
                
                {{-- KOLOM 3: Nama Pegawai --}}
                <td style="text-align: left; vertical-align: middle; border: 1px solid #000000; padding-left: 5px;">
                    {{ $rekap['pegawai']->nama_pegawai }}
                </td>
                
                {{-- KOLOM 4: Jabatan --}}
                <td style="text-align: left; vertical-align: middle; border: 1px solid #000000; padding-left: 5px;">
                    {{ $rekap['pegawai']->jabatan->nama_jabatan ?? '-' }}
                </td>
                
                {{-- KOLOM 5: Hadir --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000; background-color: #D4EDDA;">
                    {{ $rekap['hadir'] }}
                </td>
                
                {{-- KOLOM 6: Terlambat --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000; background-color: #FFF3CD;">
                    {{ $rekap['terlambat'] }}
                </td>
                
                {{-- KOLOM 7: Izin --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000; background-color: #D1ECF1;">
                    {{ $rekap['izin'] }}
                </td>
                
                {{-- KOLOM 8: Sakit --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000; background-color: #F8D7DA;">
                    {{ $rekap['sakit'] }}
                </td>
                
                {{-- KOLOM 9: Cuti --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000; background-color: #E2E3E5;">
                    {{ $rekap['cuti'] }}
                </td>
                
                {{-- KOLOM 10: Dinas --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000; background-color: #CCE5FF;">
                    {{ $rekap['dinas'] }}
                </td>
                
                {{-- KOLOM 11: Tanpa Keterangan (termasuk belum presensi) --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000; font-weight: bold;
                    {{ $rekap['tanpa_keterangan'] > 0 ? 'background-color: #FFB6C1; color: #DC143C;' : 'background-color: #E7E7E7;' }}">
                    {{ $rekap['tanpa_keterangan'] }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="11" style="text-align: center; vertical-align: middle; border: 1px solid #000000; padding: 20px; font-style: italic; color: #666666;">
                    Tidak ada data pegawai untuk periode ini
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

{{-- TABEL TERPISAH UNTUK RINGKASAN (TANPA KETERANGAN) --}}
<table>
    <tbody>
        {{-- SPACING --}}
        <tr>
            <td colspan="11" style="height: 15px;"></td>
        </tr>
        
        {{-- STATISTIK KEHADIRAN KESELURUHAN --}}
        <tr>
            <td colspan="11" style="font-weight: bold; background-color: #E7E7E7; border: 2px solid #000000; text-align: left; padding: 8px; vertical-align: middle;">
                STATISTIK KEHADIRAN KESELURUHAN
            </td>
        </tr>
        <tr>
            <td colspan="11" style="border: 1px solid #000000; text-align: left; padding: 5px; vertical-align: middle;">
                Total Presensi: {{ $stats['total_presensi'] }}
            </td>
        </tr>
        <tr>
            <td colspan="11" style="border: 1px solid #000000; text-align: left; padding: 5px; vertical-align: middle;">
                Hadir: {{ $stats['hadir'] }}
            </td>
        </tr>
        <tr>
            <td colspan="11" style="border: 1px solid #000000; text-align: left; padding: 5px; vertical-align: middle;">
                Terlambat: {{ $stats['terlambat'] }}
            </td>
        </tr>
        <tr>
            <td colspan="11" style="border: 1px solid #000000; text-align: left; padding: 5px; vertical-align: middle;">
                Izin: {{ $stats['izin'] }}
            </td>
        </tr>
        <tr>
            <td colspan="11" style="border: 1px solid #000000; text-align: left; padding: 5px; vertical-align: middle;">
                Sakit: {{ $stats['sakit'] }}
            </td>
        </tr>
        <tr>
            <td colspan="11" style="border: 1px solid #000000; text-align: left; padding: 5px; vertical-align: middle;">
                Cuti: {{ $stats['cuti'] }}
            </td>
        </tr>
        <tr>
            <td colspan="11" style="border: 1px solid #000000; text-align: left; padding: 5px; vertical-align: middle;">
                Dinas: {{ $stats['dinas'] }}
            </td>
        </tr>
        <tr>
            <td colspan="11" style="border: 1px solid #000000; text-align: left; padding: 5px; vertical-align: middle;">
                Tanpa Keterangan (termasuk belum presensi): {{ $stats['tanpa_keterangan'] }}
            </td>
        </tr>
    </tbody>
</table>