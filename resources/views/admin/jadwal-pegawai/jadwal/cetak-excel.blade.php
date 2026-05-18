<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            font-size: 11px;
            text-align: center;
        }
        th, td {
            border: 1px solid #000;
            padding: 3px;
        }
    </style>
</head>
<body>

<table>
    {{-- HEADER --}}
    <thead>
        <tr>
            <th colspan="{{ $jumlahHari + 1 }}" style="font-size: 16px; font-weight: bold; text-align: center; background-color: #28a745; color: #ffffff; padding: 10px; border: 1px solid #000000;">
                JADWAL SHIFT PERSONIL {{ strtoupper($jabatan->nama_jabatan) }}
            </th>
        </tr>
        <tr>
            <th colspan="{{ $jumlahHari + 1 }}" style="font-size: 12px; font-weight: bold; text-align: center; background-color: #28a745; color: #ffffff; padding: 5px; border: 1px solid #000000;">
                PERIODE BULAN {{ strtoupper($namaBulan) }} {{ $tahun }}
            </th>
        </tr>
        
        {{-- Header Tabel --}}
        <tr>
            <th rowspan="2" style="font-weight: bold; text-align: center; background-color: #f8f9fa; color: #000000; border: 1px solid #000000; width: 150px;">
                Nama
            </th>
            <th colspan="{{ $jumlahHari }}" style="font-weight: bold; text-align: center; background-color: #f8f9fa; color: #000000; border: 1px solid #000000;">
                Tanggal
            </th>
        </tr>
        <tr>
            @for($hari = 1; $hari <= $jumlahHari; $hari++)
            <th style="font-weight: bold; text-align: center; background-color: #f8f9fa; color: #000000; border: 1px solid #000000; width: 30px;">
                {{ $hari }}
            </th>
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
                <td colspan="{{ $jumlahHari + 1 }}" style="font-weight: bold; text-align: left; background-color: #e9ecef; color: #2c3e50; padding: 5px; border: 1px solid #000000;">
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
                    <td style="font-weight: bold; text-align: left; padding-left: 8px; border: 1px solid #000000;">
                        {{ $pegawai->nama_pegawai }}
                    </td>
                    
                    @for($hari = 1; $hari <= $jumlahHari; $hari++)
                        @php
                            $jadwalHariIni = $jadwalPerTanggal[$hari] ?? null;
                            $kodeShift = $jadwalHariIni ? $jadwalHariIni->jenisShift->kode_shift : '-';
                            
                            // Mapping warna untuk setiap shift
                            $styleMap = [
                                'P' => 'font-weight: bold; text-align: center; background-color: #28a745; color: #ffffff; border: 1px solid #000000;',
                                'PS' => 'font-weight: bold; text-align: center; background-color: #28a745; color: #ffffff; border: 1px solid #000000;',
                                'S' => 'font-weight: bold; text-align: center; background-color: #ffc107; color: #000000; border: 1px solid #000000;',
                                'SM' => 'font-weight: bold; text-align: center; background-color: #ffc107; color: #000000; border: 1px solid #000000;',
                                'M' => 'font-weight: bold; text-align: center; background-color: #6c757d; color: #ffffff; border: 1px solid #000000;',
                                'L' => 'font-weight: bold; text-align: center; background-color: #e74c3c; color: #ffffff; border: 1px solid #000000;',
                                'H' => 'font-weight: bold; text-align: center; background-color: #17a2b8; color: #ffffff; border: 1px solid #000000;',
                                '-' => 'font-weight: bold; text-align: center; background-color: #f8f9fa; color: #adb5bd; border: 1px solid #000000;',
                            ];
                            
                            $cellStyle = $styleMap[$kodeShift] ?? 'font-weight: bold; text-align: center; border: 1px solid #000000;';
                        @endphp
                        <td style="{{ $cellStyle }}">{{ $kodeShift }}</td>
                    @endfor
                </tr>
            @endforeach
        @endforeach
        
        {{-- LEGENDA --}}
        <tr>
            <td colspan="{{ $jumlahHari + 1 }}" style="height: 10px; border: none;"></td>
        </tr>
        <tr>
            <td colspan="{{ $jumlahHari + 1 }}" style="font-weight: bold; text-align: left; background-color: #f8f9fa; padding: 8px; border: 1px solid #000000;">
                KETERANGAN:
            </td>
        </tr>
        
        @php
            // Ambil semua jenis shift untuk jabatan ini
            $jenisShifts = \App\Models\JenisShift::where('jabatan_id', $jabatan->id)
                ->orderBy('kode_shift')
                ->get();
        @endphp
        
        @foreach($jenisShifts as $shift)
            @php
                $colorMap = [
                    'P' => '#28a745',
                    'PS' => '#28a745',
                    'S' => '#ffc107',
                    'SM' => '#ffc107',
                    'M' => '#6c757d',
                    'L' => '#e74c3c',
                    'H' => '#17a2b8',
                ];
                $bgColor = $colorMap[$shift->kode_shift] ?? '#dee2e6';
                $textColor = in_array($shift->kode_shift, ['S', 'SM']) ? '#000000' : '#ffffff';
                
                $jamKerja = '';
                if ($shift->jam_mulai && $shift->jam_selesai) {
                    $jamKerja = ' (' . \Carbon\Carbon::parse($shift->jam_mulai)->format('H:i') . ' - ' . \Carbon\Carbon::parse($shift->jam_selesai)->format('H:i') . ')';
                }
            @endphp
            <tr>
                <td style="font-weight: bold; text-align: center; background-color: {{ $bgColor }}; color: {{ $textColor }}; border: 1px solid #000000; width: 50px;">
                    {{ $shift->kode_shift }}
                </td>
                <td colspan="{{ $jumlahHari }}" style="text-align: left; padding-left: 8px; border: 1px solid #000000;">
                    {{ $shift->nama_shift }}{{ $jamKerja }}
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>