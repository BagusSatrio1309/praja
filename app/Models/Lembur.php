<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Lembur extends Model
{
    use HasFactory;

    protected $table = 'lemburs';

    protected $fillable = [
        'pegawai_no_id_card',
        'tanggal',
        'mulai_lembur',
        'selesai_lembur',
        'status',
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
     * Hitung durasi lembur dalam menit
     */
    public function getDurasiLemburAttribute()
    {
        // Jika belum ada jam mulai atau selesai, return 0
        if (!$this->mulai_lembur || !$this->selesai_lembur) {
            return 0;
        }

        $mulai = Carbon::parse($this->mulai_lembur);
        $selesai = Carbon::parse($this->selesai_lembur);

        // Jika selesai lebih kecil dari mulai, berarti melewati tengah malam
        if ($selesai->lessThan($mulai)) {
            $selesai->addDay();
        }

        return $mulai->diffInMinutes($selesai);
    }

    /**
     * Get durasi lembur dalam format jam:menit
     */
    public function getDurasiLemburFormatAttribute()
    {
        $durasi = $this->durasi_lembur;
        
        // Jika durasi 0, return "-"
        if ($durasi == 0) {
            return '-';
        }

        $jam = floor($durasi / 60);
        $menit = $durasi % 60;

        return sprintf('%d jam %d menit', $jam, $menit);
    }

    /**
     * Get badge status untuk tampilan
     */
    public function getStatusBadgeAttribute()
    {
        switch ($this->status) {
            case 'pending':
                return '<span class="badge bg-warning">Menunggu</span>';
            case 'sedang_lembur':
                return '<span class="badge bg-primary">Sedang Lembur</span>';
            case 'selesai':
                return '<span class="badge bg-success">Selesai</span>';
            default:
                return '<span class="badge bg-secondary">-</span>';
        }
    }

    /**
     * Cek apakah lembur bisa dimulai
     */
    public function bisaDimulai()
    {
        // Hanya bisa dimulai jika status pending dan tanggal = hari ini
        return $this->status === 'pending' && 
               Carbon::parse($this->tanggal)->isToday();
    }

    /**
     * Cek apakah lembur bisa diselesaikan
     */
    public function bisaDiselesaikan()
    {
        // Hanya bisa diselesaikan jika status sedang_lembur
        return $this->status === 'sedang_lembur';
    }
}