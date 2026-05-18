{{-- 
    File: resources/views/admin/dcus/excel/laporan_harian.blade.php
    Deskripsi: Template Excel untuk laporan DCU harian
--}}

<table>
    <thead>
        {{-- BARIS 1: JUDUL UTAMA --}}
        <tr>
            <th colspan="12" style="font-weight: bold; font-size: 16pt; text-align: center; vertical-align: middle; height: 40px;">
                FORMULIR DAILY CHECKUP
            </th>
        </tr>
        
        {{-- BARIS 2: SPACING --}}
        <tr>
            <th colspan="12" style="height: 5px;"></th>
        </tr>
        
        {{-- BARIS 3-5: INFO HEADER --}}
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: left; vertical-align: middle;">Lokasi DCU</th>
            <th colspan="10" style="text-align: left; vertical-align: middle;">: {{ $company }}</th>
        </tr>
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: left; vertical-align: middle;">Pelaksanaan</th>
            <th colspan="10" style="text-align: left; vertical-align: middle;">: {{ $pelaksanaan }}</th>
        </tr>
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: left; vertical-align: middle;">Tanggal</th>
            <th colspan="10" style="text-align: left; vertical-align: middle;">: {{ $tanggal->locale('id')->isoFormat('dddd, D MMMM Y') }}</th>
        </tr>
        
        {{-- BARIS 6: SPACING --}}
        <tr>
            <th colspan="12" style="height: 10px;"></th>
        </tr>
        
        {{-- BARIS 7-8: HEADER TABEL DATA (2 BARIS) --}}
        <tr>
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 30px;">
                No
            </th>
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 60px;">
                Jam
            </th>
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 180px;">
                Nama Pekerja
            </th>
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 100px;">
                Status Pegawai
            </th>
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 120px;">
                Jabatan
            </th>
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 120px;">
                Kategori Pekerjaan
            </th>
            <th colspan="4" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000;">
                Hasil Pemeriksaan
            </th>
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 80px;">
                Status
            </th>
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 200px;">
                Tindak Lanjut
            </th>
        </tr>
        <tr>
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 80px;">
                TD Sistolik (mmHg)
            </th>
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 80px;">
                TD Diastolik (mmHg)
            </th>
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 80px;">
                Suhu (°C)
            </th>
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 80px;">
                SpO₂ (%)
            </th>
        </tr>
    </thead>
    
    <tbody>
        @forelse($pegawais as $i => $pegawai)
            @php 
                $dcu = $pegawai->dcus->first(); 
                $statusInfo = \App\Models\Dcu::getStatusDcuPegawai($pegawai, $tanggal);
            @endphp
            <tr>
                {{-- KOLOM 1: Nomor Urut --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    {{ $i + 1 }}
                </td>
                
                {{-- KOLOM 2: Jam --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    {{ $dcu ? \Carbon\Carbon::parse($dcu->jam)->format('H:i') : '-' }}
                </td>
                
                {{-- KOLOM 3: Nama Pekerja --}}
                <td style="text-align: left; vertical-align: middle; border: 1px solid #000000; padding-left: 5px;">
                    {{ $pegawai->nama_pegawai }}
                </td>
                
                {{-- KOLOM 4: Status Pegawai --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    {{ ucfirst(str_replace('_', ' ', $pegawai->status_pekerja)) }}
                </td>
                
                {{-- KOLOM 5: Jabatan --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    {{ $pegawai->jabatan->nama_jabatan ?? '-' }}
                </td>
                
                {{-- KOLOM 6: Kategori Pekerjaan --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    {{ $pegawai->kategori_pekerjaan ?? '-' }}
                </td>
                
                {{-- KOLOM 7: TD Sistolik --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    {{ $dcu ? $dcu->tekanan_darah_sistolik : '-' }}
                </td>
                
                {{-- KOLOM 8: TD Diastolik --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    {{ $dcu ? $dcu->tekanan_darah_diastolik : '-' }}
                </td>
                
                {{-- KOLOM 9: Suhu --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    {{ $dcu ? number_format($dcu->suhu, 1) : '-' }}
                </td>
                
                {{-- KOLOM 10: SpO2 --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    {{ $dcu ? $dcu->spo2 : '-' }}
                </td>
                
                {{-- KOLOM 11: Status dengan color coding --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;
                    @if($dcu)
                        @if($dcu->status_hasil === 'fit')
                            background-color: #D4EDDA; font-weight: bold;
                        @else
                            background-color: #F5C6CB; font-weight: bold;
                        @endif
                    @elseif($statusInfo['status'] === 'libur')
                        font-style: italic; color: #666666;
                    @elseif(in_array($statusInfo['status'], ['sakit', 'izin', 'cuti', 'dinas']))
                        background-color: #D1ECF1; font-style: italic;
                    @endif
                ">
                    @if($dcu)
                        @if($dcu->status_hasil === 'fit')
                            FIT
                        @else
                            UNFIT
                        @endif
                    @else
                        @if($statusInfo['status'] === 'libur')
                            LIBUR
                        @elseif(in_array($statusInfo['status'], ['sakit', 'izin', 'cuti', 'dinas']))
                            {{ strtoupper($statusInfo['label']) }}
                        @else
                            BELUM DCU
                        @endif
                    @endif
                </td>
                
                {{-- KOLOM 12: Tindak Lanjut --}}
                <td style="text-align: left; vertical-align: middle; border: 1px solid #000000; padding-left: 5px;">
                    @if($dcu && $dcu->tindak_lanjut)
                        {{ $dcu->tindak_lanjut }}
                    @elseif(!$dcu)
                        @if($statusInfo['status'] === 'libur')
                            <span style="font-style: italic; color: #666666;">Jadwal Libur</span>
                        @elseif(in_array($statusInfo['status'], ['sakit', 'izin', 'cuti', 'dinas']))
                            <span style="font-style: italic;">{{ $statusInfo['label'] }} (dari Presensi)</span>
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
                <td colspan="12" style="text-align: center; vertical-align: middle; border: 1px solid #000000; padding: 20px; font-style: italic; color: #666666;">
                    Tidak ada data pegawai
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

{{-- TABEL TERPISAH UNTUK RINGKASAN --}}
<table>
    <tbody>
        {{-- SPACING --}}
        <tr>
            <td colspan="12" style="height: 15px;"></td>
        </tr>
        
        {{-- RINGKASAN STATISTIK --}}
        <tr>
            <td colspan="12" style="font-weight: bold; background-color: #E7E7E7; border: 2px solid #000000; text-align: left; padding: 8px; vertical-align: middle;">
                RINGKASAN: Total Pegawai: {{ $statistik['total_pegawai'] }} | Sudah DCU: {{ $statistik['total_dcu'] }} | Belum DCU: {{ $statistik['belum_dcu'] }} | FIT TO WORK: {{ $statistik['fit'] }} | UNFIT TO WORK: {{ $statistik['unfit'] }}
            </td>
        </tr>
        
        {{-- KETERANGAN STATUS --}}
        <tr>
            <td colspan="12" style="background-color: #F5F5F5; border: 2px solid #000000; text-align: left; padding: 8px; vertical-align: middle;">
                KETERANGAN: FIT = Layak Bekerja | UNFIT = Tidak Layak Bekerja | LIBUR = Jadwal Libur | SAKIT/IZIN/CUTI/DINAS = Dari Presensi
            </td>
        </tr>
    </tbody>
</table>