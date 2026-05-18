{{-- 
    File: resources/views/admin/presensi/excel/per-pegawai.blade.php
    Deskripsi: Template Excel untuk laporan presensi bulanan per pegawai
--}}

<table>
    <thead>
        {{-- BARIS 1: JUDUL UTAMA --}}
        <tr>
            <th colspan="7" style="font-weight: bold; font-size: 16pt; text-align: center; vertical-align: middle; height: 40px;">
                LAPORAN PRESENSI BULANAN
            </th>
        </tr>
        
        {{-- BARIS 2: SPACING --}}
        <tr>
            <th colspan="7" style="height: 5px;"></th>
        </tr>
        
        {{-- BARIS 3-6: INFO HEADER --}}
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: left; vertical-align: middle;">PERUSAHAAN</th>
            <th colspan="5" style="text-align: left; vertical-align: middle;">: PT. PPL Port Tanjung Wangi</th>
        </tr>
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: left; vertical-align: middle;">TANGGAL CETAK</th>
            <th colspan="5" style="text-align: left; vertical-align: middle;">: {{ \Carbon\Carbon::now()->locale('id')->isoFormat('DD MMMM YYYY, HH:mm') }} WIB</th>
        </tr>
        
        {{-- BARIS 7: SPACING --}}
        <tr>
            <th colspan="7" style="height: 10px;"></th>
        </tr>
        
        {{-- BARIS 8-12: INFO PEGAWAI (dengan border) --}}
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: left; vertical-align: middle; background-color: #E7E7E7; border: 1px solid #000000; padding: 5px;">
                Nama Pegawai
            </th>
            <th colspan="5" style="text-align: left; vertical-align: middle; border: 1px solid #000000; padding: 5px;">
                {{ $pegawai->nama_pegawai }}
            </th>
        </tr>
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: left; vertical-align: middle; background-color: #E7E7E7; border: 1px solid #000000; padding: 5px;">
                No ID Card
            </th>
            <th colspan="5" style="text-align: left; vertical-align: middle; border: 1px solid #000000; padding: 5px;">
                {{ $pegawai->no_id_card }}
            </th>
        </tr>
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: left; vertical-align: middle; background-color: #E7E7E7; border: 1px solid #000000; padding: 5px;">
                Jabatan
            </th>
            <th colspan="5" style="text-align: left; vertical-align: middle; border: 1px solid #000000; padding: 5px;">
                {{ $pegawai->jabatan->nama_jabatan ?? '-' }}
            </th>
        </tr>
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: left; vertical-align: middle; background-color: #E7E7E7; border: 1px solid #000000; padding: 5px;">
                Periode Laporan
            </th>
            <th colspan="5" style="text-align: left; vertical-align: middle; border: 1px solid #000000; padding: 5px;">
                {{ $periodeBulan }}
            </th>
        </tr>
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: left; vertical-align: middle; background-color: #E7E7E7; border: 1px solid #000000; padding: 5px;">
                Total Hari Jadwal
            </th>
            <th colspan="5" style="text-align: left; vertical-align: middle; border: 1px solid #000000; padding: 5px;">
                {{ $stats['total_jadwal'] }} hari (Libur: {{ $stats['libur'] }} hari)
            </th>
        </tr>
        
        {{-- BARIS 13: SPACING --}}
        <tr>
            <th colspan="7" style="height: 10px;"></th>
        </tr>
        
        {{-- BARIS 14-15: HEADER TABEL DATA (2 BARIS) --}}
        <tr>
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 30px;">
                No
            </th>
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 80px;">
                Tanggal
            </th>
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 120px;">
                Shift
            </th>
            <th colspan="3" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000;">
                Status Kehadiran
            </th>
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 200px;">
                Keterangan
            </th>
        </tr>
        <tr>
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 80px;">
                Jam Masuk
            </th>
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 80px;">
                Jam Pulang
            </th>
            <th style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 100px;">
                Status
            </th>
        </tr>
    </thead>
    
    <tbody>
        @forelse($dataLengkap as $data)
            <tr>
                {{-- KOLOM 1: Nomor Urut --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    {{ $loop->iteration }}
                </td>
                
                {{-- KOLOM 2: Tanggal --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    {{ \Carbon\Carbon::parse($data->tanggal)->format('d/m/Y') }}
                </td>
                
                {{-- KOLOM 3: Shift --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    {{ $data->shift_nama }}
                </td>
                
                {{-- KOLOM 4: Jam Masuk --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    @if($data->is_libur)
                        -
                    @elseif($data->jam_masuk)
                        {{ \Carbon\Carbon::parse($data->jam_masuk)->format('H:i') }}
                    @else
                        -
                    @endif
                </td>
                
                {{-- KOLOM 5: Jam Pulang --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    @if($data->is_libur)
                        -
                    @elseif($data->jam_pulang)
                        {{ \Carbon\Carbon::parse($data->jam_pulang)->format('H:i') }}
                    @else
                        -
                    @endif
                </td>
                
                {{-- KOLOM 6: Status --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;
                    @if($data->is_libur)
                        font-style: italic; color: #666666;
                    @elseif($data->status_kehadiran === 'hadir')
                        background-color: #D4EDDA; font-weight: bold;
                    @elseif($data->status_kehadiran === 'terlambat')
                        background-color: #FFF3CD; font-weight: bold;
                    @elseif($data->status_kehadiran === 'izin')
                        background-color: #D1ECF1;
                    @elseif($data->status_kehadiran === 'sakit')
                        background-color: #F8D7DA;
                    @elseif($data->status_kehadiran === 'cuti')
                        background-color: #E2E3E5;
                    @elseif($data->status_kehadiran === 'dinas')
                        background-color: #CCE5FF;
                    @elseif($data->status_kehadiran === 'tanpa_keterangan')
                        background-color: #F5C6CB; font-weight: bold;
                    @else
                        font-style: italic; color: #999999;
                    @endif
                ">
                    @if($data->is_libur)
                        Libur
                    @elseif($data->status_kehadiran === 'hadir')
                        Hadir
                    @elseif($data->status_kehadiran === 'terlambat')
                        Terlambat
                    @elseif($data->status_kehadiran === 'izin')
                        Izin
                    @elseif($data->status_kehadiran === 'sakit')
                        Sakit
                    @elseif($data->status_kehadiran === 'cuti')
                        Cuti
                    @elseif($data->status_kehadiran === 'dinas')
                        Dinas
                    @elseif($data->status_kehadiran === 'tanpa_keterangan')
                        Tanpa Ket.
                    @else
                        Belum Presensi
                    @endif
                </td>
                
                {{-- KOLOM 7: Keterangan --}}
                <td style="text-align: left; vertical-align: middle; border: 1px solid #000000; padding-left: 5px;">
                    @if($data->is_libur)
                        <span style="font-style: italic; color: #666666;">Hari Libur</span>
                    @elseif($data->keterangan)
                        {{ $data->keterangan }}
                    @elseif(!$data->presensi)
                        <span style="font-style: italic; color: #999999;">-</span>
                    @else
                        
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" style="text-align: center; vertical-align: middle; border: 1px solid #000000; padding: 20px; font-style: italic; color: #666666;">
                    Tidak ada jadwal untuk periode ini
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
            <td colspan="7" style="height: 15px;"></td>
        </tr>
        
        {{-- KETERANGAN STATUS --}}
        <tr>
            <td colspan="7" style="font-weight: bold; background-color: #F5F5F5; border: 2px solid #000000; text-align: left; padding: 8px; vertical-align: middle;">
                KETERANGAN STATUS: Hadir = Masuk sesuai jadwal | Terlambat = Masuk melebihi waktu | Izin/Sakit/Cuti/Dinas = Input Manual | Libur = Jadwal Libur | Belum Presensi = Belum melakukan presensi
            </td>
        </tr>
        
        {{-- RINGKASAN STATISTIK --}}
        <tr>
            <td colspan="7" style="font-weight: bold; background-color: #E7E7E7; border: 2px solid #000000; text-align: left; padding: 8px; vertical-align: middle;">
                RINGKASAN: Total Jadwal = {{ $stats['total_jadwal'] }} hari, Libur = {{ $stats['libur'] }}, Sudah Presensi = {{ $stats['total_presensi'] }}, Belum Presensi = {{ $stats['belum_presensi'] }}, Hadir = {{ $stats['hadir'] }}, Terlambat = {{ $stats['terlambat'] }}, Izin = {{ $stats['izin'] }}, Sakit = {{ $stats['sakit'] }}, Cuti = {{ $stats['cuti'] }}, Dinas = {{ $stats['dinas'] }}, Tanpa Keterangan = {{ $stats['tanpa_keterangan'] }}
            </td>
        </tr>
    </tbody>
</table>