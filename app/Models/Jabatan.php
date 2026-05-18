<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jabatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_jabatan',
        'deskripsi',
    ];

    // =============================
    // 🔹 RELASI LAMA (tetap dipertahankan)
    // =============================

    // Relasi ke Pegawai
    public function pegawais(): HasMany
    {
        return $this->hasMany(Pegawai::class);
    }

    // Relasi ke DCU
    public function dcus()
    {
        return $this->hasManyThrough(Dcu::class, Pegawai::class);
    }

    // =============================
    // 🔹 RELASI BARU UNTUK FITUR JADWAL
    // =============================

    // 1. Jabatan punya banyak jenis shift (misal Japom: PS, SM, L, dst)
    public function jenisShifts(): HasMany
    {
        return $this->hasMany(JenisShift::class, 'jabatan_id');
    }

    // 2. Jabatan punya banyak kelompok shift
    public function kelompokShifts(): HasMany
    {
        return $this->hasMany(KelompokShift::class, 'jabatan_id');
    }

    // 3. (Opsional) Jabatan bisa punya banyak jadwal lewat pegawai
    public function jadwals()
    {
        return $this->hasManyThrough(Jadwal::class, Pegawai::class, 'jabatan_id', 'no_id_card', 'id', 'no_id_card');
    }
}
