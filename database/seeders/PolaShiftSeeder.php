<?php
// database/seeders/PolaShiftSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PolaShiftSeeder extends Seeder
{
    public function run(): void
    {
        $polaShifts = [
            [
                'nama_pola' => 'Senin - Jumat (Non Shift)',
                'kode_pola' => 'SENIN_JUMAT',
                'jumlah_hari_kerja' => 5,
                'jumlah_hari_libur' => 2,
                'adalah_shift' => false,
                'deskripsi' => 'Untuk Port Manager, Supervisor, MTSI, AKK, Crew RBB TK-725'
            ],
            [
                'nama_pola' => '4 Hari Kerja 2 Hari Libur',
                'kode_pola' => '4K2L',
                'jumlah_hari_kerja' => 4,
                'jumlah_hari_libur' => 2,
                'adalah_shift' => true,
                'deskripsi' => 'Untuk Japom (shift) dan Agen (shift)'
            ],
            [
                'nama_pola' => '6 Hari Kerja 2 Hari Libur',
                'kode_pola' => '6K2L',
                'jumlah_hari_kerja' => 6,
                'jumlah_hari_libur' => 2,
                'adalah_shift' => true,
                'deskripsi' => 'Untuk Mooring Marine'
            ],
            [
                'nama_pola' => 'Custom/Campuran',
                'kode_pola' => 'CUSTOM',
                'jumlah_hari_kerja' => 0,
                'jumlah_hari_libur' => 0,
                'adalah_shift' => true,
                'deskripsi' => 'Untuk pola shift khusus yang tidak standar'
            ]
        ];

        foreach ($polaShifts as $pola) {
            DB::table('pola_shifts')->insert([
                'nama_pola' => $pola['nama_pola'],
                'kode_pola' => $pola['kode_pola'],
                'jumlah_hari_kerja' => $pola['jumlah_hari_kerja'],
                'jumlah_hari_libur' => $pola['jumlah_hari_libur'],
                'adalah_shift' => $pola['adalah_shift'],
                'deskripsi' => $pola['deskripsi'],
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}