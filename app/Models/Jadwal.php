<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    protected $table = 'jadwal';

    protected $fillable = [
        'pegawai_no_id_card',
        'tanggal',
        'jenis_shift_id',
        'kelompok_shift_id'
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    /**
     * Relasi ke tabel pegawais
     */
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_no_id_card', 'no_id_card');
    }

    /**
     * Relasi ke tabel jenis_shift
     */
    public function jenisShift()
    {
        return $this->belongsTo(JenisShift::class, 'jenis_shift_id');
    }

    /**
     * Relasi ke tabel kelompok_shift
     */
    public function kelompokShift()
    {
        return $this->belongsTo(KelompokShift::class, 'kelompok_shift_id');
    }

    public function presensi()
    {
        return $this->hasOne(Presensi::class, 'jadwal_id');
    }

    /**
     * Cek apakah jadwal sudah ada presensi
     */
    public function sudahPresensi(): bool
    {
        return $this->presensi()->exists();
    }
}
