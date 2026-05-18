<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Presensi extends Model
{
    use HasFactory;

    protected $table = 'presensi';

    protected $fillable = [
        'jadwal_id',
        'pegawai_no_id_card',
        'tanggal',
        'jam_masuk',
        'jam_pulang',
        'status_kehadiran',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jam_masuk' => 'datetime:H:i:s',
        'jam_pulang' => 'datetime:H:i:s',
    ];

    // ====== RELASI ======

    /**
     * Relasi ke tabel jadwal
     */
    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class, 'jadwal_id');
    }

    /**
     * Relasi ke tabel pegawais
     */
    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_no_id_card', 'no_id_card');
    }

    // ====== SCOPE ======

    /**
     * Scope untuk presensi hari ini
     */
    public function scopeHariIni($query)
    {
        return $query->whereDate('tanggal', now());
    }

    /**
     * Scope untuk presensi berdasarkan bulan dan tahun
     */
    public function scopeBulanTahun($query, $bulan, $tahun)
    {
        return $query->whereMonth('tanggal', $bulan)
                     ->whereYear('tanggal', $tahun);
    }

    /**
     * Scope untuk presensi pegawai tertentu
     */
    public function scopeByPegawai($query, $noIdCard)
    {
        return $query->where('pegawai_no_id_card', $noIdCard);
    }

    /**
     * Scope untuk status hadir (hadir + terlambat)
     */
    public function scopeHadir($query)
    {
        return $query->whereIn('status_kehadiran', ['hadir', 'terlambat']);
    }

    /**
     * Scope untuk status tidak hadir (izin, sakit, cuti, tanpa keterangan)
     */
    public function scopeTidakHadir($query)
    {
        return $query->whereIn('status_kehadiran', ['izin', 'sakit', 'cuti', 'tanpa_keterangan']);
    }

    /**
     * Scope untuk yang sudah presensi masuk
     */
    public function scopeSudahPresensiMasuk($query)
    {
        return $query->whereNotNull('jam_masuk');
    }

    /**
     * Scope untuk yang belum presensi pulang
     */
    public function scopeBelumPresensiPulang($query)
    {
        return $query->whereNotNull('jam_masuk')
                     ->whereNull('jam_pulang');
    }

    // ====== HELPER METHODS ======

    /**
     * Cek apakah sudah presensi masuk
     */
    public function sudahPresensiMasuk(): bool
    {
        return !is_null($this->jam_masuk);
    }

    /**
     * Cek apakah sudah presensi pulang
     */
    public function sudahPresensiPulang(): bool
    {
        return !is_null($this->jam_pulang);
    }

    /**
     * Cek apakah terlambat
     */
    public function isTerlambat(): bool
    {
        return $this->status_kehadiran === 'terlambat';
    }

    /**
     * Cek apakah hadir (termasuk terlambat)
     */
    public function isHadir(): bool
    {
        return in_array($this->status_kehadiran, ['hadir', 'terlambat']);
    }

    /**
     * Get durasi kerja dalam menit
     */
    public function getDurasiKerjaAttribute(): ?int
    {
        if (!$this->jam_masuk || !$this->jam_pulang) {
            return null;
        }

        $masuk = Carbon::parse($this->jam_masuk);
        $pulang = Carbon::parse($this->jam_pulang);

        return $masuk->diffInMinutes($pulang);
    }

    /**
     * Get durasi kerja dalam format jam:menit
     */
    public function getDurasiKerjaFormatAttribute(): ?string
    {
        $durasi = $this->durasi_kerja;
        
        if (is_null($durasi)) {
            return null;
        }

        $jam = floor($durasi / 60);
        $menit = $durasi % 60;

        return sprintf('%d jam %d menit', $jam, $menit);
    }

    // ====== ATRIBUT TAMBAHAN ======

    /**
     * Get status kehadiran dengan label warna Bootstrap
     */
    public function getStatusBadgeAttribute(): string
    {
        return match($this->status_kehadiran) {
            'hadir' => '<span class="badge bg-success">Hadir</span>',
            'terlambat' => '<span class="badge bg-warning text-dark">Terlambat</span>',
            'izin' => '<span class="badge bg-info">Izin</span>',
            'sakit' => '<span class="badge bg-primary">Sakit</span>',
            'cuti' => '<span class="badge bg-secondary">Cuti</span>',
            'dinas' => '<span class="badge bg-info">Dinas</span>',
            'tanpa_keterangan' => '<span class="badge bg-danger">Tanpa Keterangan</span>',
            default => '<span class="badge bg-secondary">Unknown</span>'
        };
    }

    /**
     * Get status kehadiran text
     */
    public function getStatusKehadiranTextAttribute(): string
    {
        return match($this->status_kehadiran) {
            'hadir' => 'Hadir',
            'terlambat' => 'Terlambat',
            'izin' => 'Izin',
            'sakit' => 'Sakit',
            'cuti' => 'Cuti',
            'dinas' => 'Dinas',
            'tanpa_keterangan' => 'Tanpa Keterangan',
            default => 'Tidak Diketahui'
        };
    }
}