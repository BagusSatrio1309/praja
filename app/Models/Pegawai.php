<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Pegawai extends Model
{
    use HasFactory;

    protected $primaryKey = 'no_id_card';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'no_id_card',
        'nama_pegawai',
        'status_pekerja',
        'jenis_kelamin',
        'jabatan_id',
        'kategori_pekerjaan',
        'hak_akses',
        'photo',
        'user_id',
        'kelompok_shift_id',
    ];

    protected $casts = [
        'jenis_kelamin' => 'string',
        'status_pekerja' => 'string',
        'hak_akses' => 'string',
    ];

    // ====== RELASI ======
    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kelompokShift(): BelongsTo
    {
        return $this->belongsTo(KelompokShift::class, 'kelompok_shift_id');
    }

    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'no_id_card', 'no_id_card');
    }

    public function dcus(): HasMany
    {
        return $this->hasMany(Dcu::class, 'pegawai_no_id_card', 'no_id_card');
    }
    
    public function presensi(): HasMany
    {
        return $this->hasMany(Presensi::class, 'pegawai_no_id_card', 'no_id_card');
    }

    // ====== SCOPE ======
    
    /**
     * Scope untuk pegawai shift
     */
    public function scopeShift($query)
    {
        return $query->where('status_pekerja', 'shift');
    }

    /**
     * Scope untuk pegawai non-shift
     */
    public function scopeNonShift($query)
    {
        return $query->where('status_pekerja', 'non_shift');
    }

    /**
     * Scope untuk pegawai aktif (shift & non_shift)
     */
    public function scopeAktif($query)
    {
        return $query->whereIn('status_pekerja', ['shift', 'non_shift']);
    }

    /**
     * Scope untuk pegawai non-aktif
     */
    public function scopeNonAktif($query)
    {
        return $query->where('status_pekerja', 'non_aktif');
    }

    /**
     * Scope untuk pegawai yang belum masuk kelompok
     */
    public function scopeBelumDikelompokkan($query)
    {
        return $query->shift()->whereNull('kelompok_shift_id');
    }

    /**
     * Scope untuk pegawai berdasarkan jabatan
     */
    public function scopeByJabatan($query, $jabatanId)
    {
        return $query->where('jabatan_id', $jabatanId);
    }

    // ====== HELPER METHODS ======
    
    /**
     * Cek apakah pegawai sudah dikelompokkan
     */
    public function sudahDikelompokkan(): bool
    {
        return $this->status_pekerja === 'shift' && !is_null($this->kelompok_shift_id);
    }

    /**
     * Cek apakah pegawai perlu jadwal shift
     */
    public function perluJadwalShift(): bool
    {
        return $this->status_pekerja === 'shift' && $this->sudahDikelompokkan();
    }

    /**
     * Cek apakah pegawai aktif
     */
    public function isAktif(): bool
    {
        return in_array($this->status_pekerja, ['shift', 'non_shift']);
    }

    /**
     * Cek apakah pegawai non-aktif
     */
    public function isNonAktif(): bool
    {
        return $this->status_pekerja === 'non_aktif';
    }

    // ====== ATRIBUT TAMBAHAN ======
    
    public function getJenisKelaminTextAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    public function getStatusPekerjaTextAttribute(): string
    {
        return match($this->status_pekerja) {
            'shift' => 'Shift',
            'non_shift' => 'Non Shift',
            'non_aktif' => 'Non Aktif',
            default => 'Tidak Diketahui'
        };
    }

    public function getHakAksesTextAttribute(): string
    {
        return $this->hak_akses === '1' ? 'Admin' : 'Pegawai';
    }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo && Storage::disk('public')->exists('photos/' . $this->photo)) {
            return asset('storage/photos/' . $this->photo);
        }
        return asset('images/default-avatar.png');
    }

    public function getKelompokNamaAttribute(): string
    {
        if ($this->status_pekerja === 'non_shift') {
            return 'Non-Shift';
        }
        if ($this->status_pekerja === 'non_aktif') {
            return 'Non-Aktif';
        }
        return $this->kelompokShift ? $this->kelompokShift->nama_kelompok : 'Belum Dikelompokkan';
    }

    // ====== DCU RELATED ======
    
    public function sudahDcuHariIni(): bool
    {
        return $this->dcus()->whereDate('tanggal', now())->exists();
    }

    public function dcuTerbaru()
    {
        return $this->dcus()->latest('tanggal')->latest('jam')->first();
    }

    public function sudahPresensiHariIni(): bool
    {
        return $this->presensies()->whereDate('tanggal', now())->exists();
    }

    /**
     * Get presensi hari ini
     */
    public function presensiHariIni()
    {
        return $this->presensies()->whereDate('tanggal', now())->first();
    }

    /**
     * Get presensi terbaru
     */
    public function presensiTerbaru()
    {
        return $this->presensies()->latest('tanggal')->latest('created_at')->first();
    }

    /**
     * Cek apakah sudah presensi masuk hari ini
     */
    public function sudahPresensiMasukHariIni(): bool
    {
        $presensi = $this->presensiHariIni();
        return $presensi && $presensi->sudahPresensiMasuk();
    }

    /**
     * Cek apakah sudah presensi pulang hari ini
     */
    public function sudahPresensiPulangHariIni(): bool
    {
        $presensi = $this->presensiHariIni();
        return $presensi && $presensi->sudahPresensiPulang();
    }
}