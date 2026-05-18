<table>
    <thead>
        {{-- BARIS 1: JUDUL UTAMA --}}
        <tr>
            <th colspan="10" style="font-weight: bold; font-size: 16pt; text-align: center; vertical-align: middle; height: 40px;">
                FORMULIR DAILY CHECKUP
            </th>
        </tr>
        
        {{-- BARIS 2: SPACING --}}
        <tr>
            <th colspan="10" style="height: 5px;"></th>
        </tr>
        
        {{-- BARIS 3-5: INFO HEADER --}}
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: left; vertical-align: middle;">Lokasi DCU</th>
            <th colspan="8" style="text-align: left; vertical-align: middle;">: PT. PPL Port Tanjung Wangi</th>
        </tr>
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: left; vertical-align: middle;">Pelaksanaan</th>
            <th colspan="8" style="text-align: left; vertical-align: middle;">: MANDIRI / PPL</th>
        </tr>
        
        {{-- BARIS 6: SPACING --}}
        <tr>
            <th colspan="10" style="height: 10px;"></th>
        </tr>
        
        {{-- BARIS 7-11: INFO PEGAWAI (KOTAK) --}}
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: left; vertical-align: middle; border: 2px solid #000000; background-color: #E7E7E7; padding: 5px;">
                Nama Pegawai
            </th>
            <th colspan="8" style="text-align: left; vertical-align: middle; border: 2px solid #000000; padding: 5px;">
                : {{ $pegawai->nama_pegawai }}
            </th>
        </tr>
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: left; vertical-align: middle; border: 2px solid #000000; background-color: #E7E7E7; padding: 5px;">
                No ID Card
            </th>
            <th colspan="8" style="text-align: left; vertical-align: middle; border: 2px solid #000000; padding: 5px;">
                : {{ $pegawai->no_id_card }}
            </th>
        </tr>
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: left; vertical-align: middle; border: 2px solid #000000; background-color: #E7E7E7; padding: 5px;">
                Jabatan
            </th>
            <th colspan="8" style="text-align: left; vertical-align: middle; border: 2px solid #000000; padding: 5px;">
                : {{ $pegawai->jabatan->nama_jabatan ?? '-' }}
            </th>
        </tr>
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: left; vertical-align: middle; border: 2px solid #000000; background-color: #E7E7E7; padding: 5px;">
                Periode Laporan
            </th>
            <th colspan="8" style="text-align: left; vertical-align: middle; border: 2px solid #000000; padding: 5px;">
                : {{ $namaBulan[$bulan] }} {{ $tahun }}
            </th>
        </tr>
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: left; vertical-align: middle; border: 2px solid #000000; background-color: #E7E7E7; padding: 5px;">
                Total Pemeriksaan
            </th>
            <th colspan="8" style="text-align: left; vertical-align: middle; border: 2px solid #000000; padding: 5px;">
                : {{ $statistik['total_pemeriksaan'] }} kali pemeriksaan
            </th>
        </tr>
        
        {{-- BARIS 12: SPACING --}}
        <tr>
            <th colspan="10" style="height: 10px;"></th>
        </tr>
        
        {{-- BARIS 13: HEADER TABEL DATA --}}
        <tr>
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 30px;">
                No
            </th>
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 80px;">
                Tanggal
            </th>
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 50px;">
                Jam
            </th>
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 80px;">
                Suhu (°C)
            </th>
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 80px;">
                TD Sistolik (mmHg)
            </th>
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 80px;">
                TD Diastolik (mmHg)
            </th>
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 80px;">
                SpO₂ (%)
            </th>
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 80px;">
                Status
            </th>
            <th colspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 200px;">
                Tindak Lanjut
            </th>
        </tr>
    </thead>
    
    <tbody>
        @foreach($tanggalBulan as $i => $tgl)
            @php 
                $key = $tgl->format('Y-m-d'); 
                $dcu = $dcus->get($key); 
                $statusInfo = \App\Models\Dcu::getStatusDcuPegawai($pegawai, $tgl);
            @endphp
            <tr>
                {{-- KOLOM 1: Nomor Urut --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    {{ $i + 1 }}
                </td>
                
                {{-- KOLOM 2: Tanggal --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    {{ $tgl->format('d/m/Y') }}
                </td>
                
                {{-- KOLOM 3: Jam --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    {{ $dcu ? \Carbon\Carbon::parse($dcu->jam)->format('H:i') : '-' }}
                </td>
                
                {{-- KOLOM 4: Suhu --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    {{ $dcu ? number_format($dcu->suhu, 1) : '-' }}
                </td>
                
                {{-- KOLOM 5: TD Sistolik --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    {{ $dcu ? $dcu->tekanan_darah_sistolik : '-' }}
                </td>
                
                {{-- KOLOM 6: TD Diastolik --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    {{ $dcu ? $dcu->tekanan_darah_diastolik : '-' }}
                </td>
                
                {{-- KOLOM 7: SpO2 --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    {{ $dcu ? $dcu->spo2 : '-' }}
                </td>
                
                {{-- KOLOM 8: Status dengan color coding --}}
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
                        {{ strtoupper($dcu->status_hasil) }}
                    @else
                        @if($statusInfo['status'] === 'libur')
                            LIBUR
                        @elseif(in_array($statusInfo['status'], ['sakit', 'izin', 'cuti', 'dinas']))
                            {{ strtoupper($statusInfo['label']) }}
                        @else
                            -
                        @endif
                    @endif
                </td>
                
                {{-- KOLOM 9-10: Tindak Lanjut (colspan 2) --}}
                <td colspan="2" style="text-align: left; vertical-align: middle; border: 1px solid #000000; padding-left: 5px;">
                    @if($dcu)
                        {{ $dcu->tindak_lanjut ?? '' }}
                    @else
                        @if($statusInfo['status'] === 'libur')
                            <span style="font-style: italic; color: #666666;">Jadwal Libur</span>
                        @elseif(in_array($statusInfo['status'], ['sakit', 'izin', 'cuti', 'dinas']))
                            <span style="font-style: italic;">{{ $statusInfo['label'] }}</span>
                        @endif
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

{{-- TABEL TERPISAH UNTUK KETERANGAN DAN RINGKASAN --}}
<table>
    <tbody>
        {{-- SPACING --}}
        <tr>
            <td colspan="10" style="height: 15px;"></td>
        </tr>
        
        {{-- KETERANGAN STATUS --}}
        <tr>
            <td colspan="10" style="font-weight: bold; background-color: #F5F5F5; border: 2px solid #000000; text-align: left; padding: 8px; vertical-align: middle;">
                KETERANGAN STATUS:
            </td>
        </tr>
        <tr>
            <td colspan="10" style="background-color: #FFFFFF; border: 2px solid #000000; text-align: left; padding: 8px; vertical-align: middle;">
                FIT = Layak Bekerja (Semua parameter normal)<br>
                UNFIT = Tidak Layak Bekerja (Ada parameter di luar batas normal)<br>
                LIBUR = Jadwal Libur (dari Sistem Jadwal)<br>
                SAKIT/IZIN/CUTI/DINAS = Status dari Input Presensi Manual<br>
                - = Tidak Ada Pemeriksaan
            </td>
        </tr>
        
        {{-- SPACING --}}
        <tr>
            <td colspan="10" style="height: 10px;"></td>
        </tr>
        
        {{-- RINGKASAN --}}
        <tr>
            <td colspan="10" style="font-weight: bold; background-color: #E7E7E7; border: 2px solid #000000; text-align: left; padding: 8px; vertical-align: middle;">
                RINGKASAN BULAN {{ strtoupper($namaBulan[$bulan]) }} {{ $tahun }}:
            </td>
        </tr>
        <tr>
            <td colspan="10" style="background-color: #FFFFFF; border: 2px solid #000000; text-align: left; padding: 8px; vertical-align: middle;">
                Total Pemeriksaan: {{ $statistik['total_pemeriksaan'] }} kali<br>
                Status FIT: {{ $statistik['fit'] }} kali<br>
                Status UNFIT: {{ $statistik['unfit'] }} kali
            </td>
        </tr>
        
        {{-- SPACING --}}
        <tr>
            <td colspan="10" style="height: 30px;"></td>
        </tr>
        
        {{-- TANDA TANGAN --}}
        <tr>
            <td colspan="7"></td>
            <td colspan="3" style="text-align: center; vertical-align: middle; padding: 5px;">
                Petugas DCU
            </td>
        </tr>
        <tr>
            <td colspan="7"></td>
            <td colspan="3" style="height: 60px;"></td>
        </tr>
        <tr>
            <td colspan="7"></td>
            <td colspan="3" style="text-align: center; vertical-align: middle; border-top: 1px solid #000000; padding: 5px;">
                
            </td>
        </tr>
    </tbody>
</table>