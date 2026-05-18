<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisShift extends Model
{
    use HasFactory;

    protected $table = 'jenis_shift';

    protected $fillable = [
        'jabatan_id',
        'kode_shift',
        'nama_shift',
        'jam_mulai',
        'jam_selesai'
    ];

    /**
     * Relasi ke tabel jabatans
     */
    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id');
    }

    /**
     * Relasi ke tabel jadwal
     */
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'jenis_shift_id');
    }
}
