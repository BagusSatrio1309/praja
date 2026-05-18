<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KelompokShift extends Model
{
    use HasFactory;

    protected $table = 'kelompok_shift';

    protected $fillable = [
        'jabatan_id',
        'nama_kelompok'
    ];

    /**
     * Relasi ke tabel jabatans
     */
    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id');
    }

    /**
     * Relasi ke tabel pegawais
     */
    public function pegawai()
    {
        return $this->hasMany(Pegawai::class, 'kelompok_shift_id');
    }

    /**
     * Relasi ke tabel jadwal
     */
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'kelompok_shift_id');
    }
}
