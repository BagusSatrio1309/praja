{{-- 
    File: resources/views/admin/presensi/excel/laporan_harian.blade.php
    Deskripsi: Template Excel untuk laporan presensi harian
--}}

<table>
    <thead>
        {{-- BARIS 1: JUDUL UTAMA --}}
        <tr>
            <th colspan="10" style="font-weight: bold; font-size: 16pt; text-align: center; vertical-align: middle; height: 40px;">
                FORMULIR PRESENSI HARIAN
            </th>
        </tr>
        
        {{-- BARIS 2: SPACING --}}
        <tr>
            <th colspan="10" style="height: 5px;"></th>
        </tr>
        
        {{-- BARIS 3: INFO LOKASI --}}
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: left; vertical-align: middle;">Lokasi</th>
            <th colspan="8" style="text-align: left; vertical-align: middle;">: {{ $company }}</th>
        </tr>
        
        {{-- BARIS 4: INFO TANGGAL --}}
        <tr>
            <th colspan="2" style="font-weight: bold; text-align: left; vertical-align: middle;">Tanggal</th>
            <th colspan="8" style="text-align: left; vertical-align: middle;">: {{ $tanggal->locale('id')->isoFormat('DD/MM/YYYY - dddd') }}</th>
        </tr>
        
        {{-- BARIS 5: SPACING SEBELUM TABEL --}}
        <tr>
            <th colspan="10" style="height: 10px;"></th>
        </tr>
        
        {{-- BARIS 6-7: HEADER TABEL (2 BARIS) --}}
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
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 100px;">
                Jenis Shift
            </th>
            <th colspan="3" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000;">
                Waktu Kehadiran
            </th>
            <th rowspan="2" style="font-weight: bold; text-align: center; vertical-align: middle; background-color: #D3D3D3; border: 1px solid #000000; width: 120px;">
                Status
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
                Durasi Kerja
            </th>
        </tr>
    </thead>
    
    <tbody>
        @forelse($dataPresensi as $i => $data)
            <tr>
                {{-- KOLOM 1: Nomor Urut --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    {{ $i + 1 }}
                </td>
                
                {{-- KOLOM 2: No ID Card --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    {{ $data->pegawai->no_id_card }}
                </td>
                
                {{-- KOLOM 3: Nama Pegawai --}}
                <td style="text-align: left; vertical-align: middle; border: 1px solid #000000; padding-left: 5px;">
                    {{ $data->pegawai->nama_pegawai }}
                </td>
                
                {{-- KOLOM 4: Jabatan --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    {{ $data->pegawai->jabatan->nama_jabatan ?? '-' }}
                </td>
                
                {{-- KOLOM 5: Jenis Shift --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    @if($data->status_pekerja == 'shift')
                        {{ $data->jadwal->jenisShift->nama_shift ?? 'Shift' }}
                    @else
                        Non Shift
                    @endif
                </td>
                
                {{-- KOLOM 6: Jam Masuk --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    @if($data->is_libur)
                        -
                    @elseif($data->presensi && $data->presensi->jam_masuk)
                        {{ \Carbon\Carbon::parse($data->presensi->jam_masuk)->format('H:i') }}
                    @else
                        -
                    @endif
                </td>

                {{-- KOLOM 7: Jam Pulang --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    @if($data->is_libur)
                        -
                    @elseif($data->presensi && $data->presensi->jam_pulang)
                        {{ \Carbon\Carbon::parse($data->presensi->jam_pulang)->format('H:i') }}
                    @else
                        -
                    @endif
                </td>

                {{-- KOLOM 8: Durasi Kerja --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000;">
                    @if($data->is_libur)
                        -
                    @elseif($data->presensi && $data->presensi->jam_masuk && $data->presensi->jam_pulang)
                        @php
                            $jamMasuk = \Carbon\Carbon::parse($data->presensi->jam_masuk);
                            $jamPulang = \Carbon\Carbon::parse($data->presensi->jam_pulang);
                            
                            // Jika jam pulang lebih kecil dari jam masuk, berarti shift melewati malam
                            if ($jamPulang->lessThan($jamMasuk)) {
                                $jamPulang->addDay();
                            }
                            
                            $durasiMenit = $jamMasuk->diffInMinutes($jamPulang);
                            $jam = floor($durasiMenit / 60);
                            $menit = $durasiMenit % 60;
                        @endphp
                        {{ $jam }}j {{ $menit }}m
                    @else
                        -
                    @endif
                </td>

                {{-- KOLOM 9: Status Kehadiran --}}
                <td style="text-align: center; vertical-align: middle; border: 1px solid #000000; 
                    @if($data->is_libur)
                        font-style: italic; color: #666666;
                    @elseif($data->presensi)
                        @if($data->presensi->status_kehadiran == 'hadir')
                            background-color: #D4EDDA; font-weight: bold;
                        @elseif($data->presensi->status_kehadiran == 'terlambat')
                            background-color: #FFF3CD; font-weight: bold;
                        @elseif($data->presensi->status_kehadiran == 'izin')
                            background-color: #D1ECF1;
                        @elseif($data->presensi->status_kehadiran == 'sakit')
                            background-color: #F8D7DA;
                        @elseif($data->presensi->status_kehadiran == 'cuti')
                            background-color: #E2E3E5;
                        @elseif($data->presensi->status_kehadiran == 'dinas')
                            background-color: #CCE5FF;
                        @elseif($data->presensi->status_kehadiran == 'tanpa_keterangan')
                            background-color: #F5C6CB; font-weight: bold;
                        @endif
                    @else
                        background-color: #FFFFFF;
                    @endif
                ">
                    @if($data->is_libur)
                        LIBUR
                    @elseif($data->presensi)
                        @if($data->presensi->status_kehadiran == 'hadir')
                            HADIR
                        @elseif($data->presensi->status_kehadiran == 'terlambat')
                            TERLAMBAT
                        @elseif($data->presensi->status_kehadiran == 'izin')
                            IZIN
                        @elseif($data->presensi->status_kehadiran == 'sakit')
                            SAKIT
                        @elseif($data->presensi->status_kehadiran == 'cuti')
                            CUTI
                        @elseif($data->presensi->status_kehadiran == 'dinas')
                            DINAS
                        @elseif($data->presensi->status_kehadiran == 'tanpa_keterangan')
                            TANPA KET
                        @endif
                    @else
                        BELUM PRESENSI
                    @endif
                </td>

                {{-- KOLOM 10: Keterangan --}}
                <td style="text-align: left; vertical-align: middle; border: 1px solid #000000; padding-left: 5px;">
                    @if($data->is_libur)
                        <span style="font-style: italic; color: #666666;">Hari Libur</span>
                    @elseif($data->presensi)
                        @if($data->presensi->keterangan)
                            {{ $data->presensi->keterangan }}
                        @elseif($data->presensi->status_kehadiran == 'terlambat' && $data->presensi->jam_masuk)
                            @php
                                $jamMulai = \Carbon\Carbon::parse($data->jadwal->jenisShift->jam_mulai);
                                $jamMasuk = \Carbon\Carbon::parse($data->presensi->jam_masuk);
                                $menitTerlambat = $jamMulai->diffInMinutes($jamMasuk);
                                
                                if ($menitTerlambat < 60) {
                                    echo "Terlambat {$menitTerlambat} menit";
                                } else {
                                    $jam = floor($menitTerlambat / 60);
                                    $sisaMenit = $menitTerlambat % 60;
                                    if ($sisaMenit > 0) {
                                        echo "Terlambat {$jam} jam {$sisaMenit} menit";
                                    } else {
                                        echo "Terlambat {$jam} jam";
                                    }
                                }
                            @endphp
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
                <td colspan="10" style="text-align: center; vertical-align: middle; border: 1px solid #000000; padding: 20px; font-style: italic; color: #666666;">
                    Tidak ada data pegawai dengan jadwal pada tanggal ini
                </td>
            </tr>
        @endforelse
    </tbody>
    
    {{-- FOOTER: RINGKASAN DAN KETERANGAN --}}
    <tfoot>
        {{-- SPACING --}}
        <tr>
            <td colspan="10" style="height: 15px;"></td>
        </tr>
        
        {{-- RINGKASAN STATISTIK - JUDUL --}}
        <tr>
            <td colspan="10" style="font-weight: bold; background-color: #E7E7E7; border: 1px solid #000000; border-bottom: none; text-align: left; vertical-align: middle;">
                RINGKASAN
            </td>
        </tr>
        
        {{-- RINGKASAN STATISTIK - BARIS 1 --}}
        <tr>
            <td colspan="10" style="background-color: #E7E7E7; border: 1px solid #000000; border-top: none; border-bottom: none; text-align: left; vertical-align: middle;">
                Total Pegawai: {{ $stats['total_pegawai'] }} | Sudah Presensi: {{ $stats['sudah_presensi'] }} | Belum Presensi: {{ $stats['belum_presensi'] }} | Libur: {{ $stats['libur'] }}
            </td>
        </tr>
        
        {{-- RINGKASAN STATISTIK - BARIS 2 --}}
        <tr>
            <td colspan="10" style="background-color: #E7E7E7; border: 1px solid #000000; border-top: none; text-align: left; vertical-align: middle;">
                Hadir: {{ $stats['hadir'] }} | Terlambat: {{ $stats['terlambat'] }} | Izin: {{ $stats['izin'] }} | Sakit: {{ $stats['sakit'] }} | Cuti: {{ $stats['cuti'] }} | Dinas: {{ $stats['dinas'] }} | Tanpa Keterangan: {{ $stats['tanpa_keterangan'] }}
            </td>
        </tr>
        
        {{-- KETERANGAN STATUS - JUDUL --}}
        <tr>
            <td colspan="10" style="font-weight: bold; background-color: #F5F5F5; border: 1px solid #000000; border-bottom: none; text-align: left; vertical-align: middle;">
                KETERANGAN
            </td>
        </tr>
        
        {{-- KETERANGAN STATUS - ISI --}}
        <tr>
            <td colspan="10" style="background-color: #F5F5F5; border: 1px solid #000000; border-top: none; text-align: left; vertical-align: middle;">
                HADIR = Masuk tepat waktu
            </td>
        </tr>
        <tr>
            <td colspan="10" style="background-color: #F5F5F5; border: 1px solid #000000; border-top: none; text-align: left; vertical-align: middle;">
                TERLAMBAT = Masuk melewati jam shift
            </td>
        </tr>
        <tr>
            <td colspan="10" style="background-color: #F5F5F5; border: 1px solid #000000; border-top: none; text-align: left; vertical-align: middle;">
                LIBUR = Jadwal Libur
            </td>
        </tr>
        <tr>
            <td colspan="10" style="background-color: #F5F5F5; border: 1px solid #000000; border-top: none; text-align: left; vertical-align: middle;">
                IZIN/SAKIT/CUTI/DINAS = Input Manual
            </td>
        </tr>
        <tr>
            <td colspan="10" style="background-color: #F5F5F5; border: 1px solid #000000; border-top: none; text-align: left; vertical-align: middle;">
                TANPA KET = Tidak hadir tanpa keterangan
            </td>
        </tr>
        
    </tfoot>
</table>