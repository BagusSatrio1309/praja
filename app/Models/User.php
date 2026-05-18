<?php
namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'email',
        'password',
        'email_verified_at'
        // HAPUS: 'name', 'no_id_card', 'hak_akses' karena akan ambil dari pegawai
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ========== RELASI YANG BENAR ==========
    
    /**
     * User has one Pegawai
     * Pegawai yang punya user_id (foreign key)
     */
    public function pegawai()
    {
        return $this->hasOne(Pegawai::class);
        return $this->hasOne(Pegawai::class, 'user_id');
    }

    // ========== ACCESSOR UNTUK AMBIL DATA DARI PEGAWAI ==========
    
    /**
     * Get name from pegawai.nama_pegawai
     */
    public function getNameAttribute()
    {
        return $this->pegawai?->nama_pegawai ?? 'Unknown User';
    }

    /**
     * Get hak_akses from pegawai.hak_akses
     */
    public function getHakAksesAttribute()
    {
        return $this->pegawai?->hak_akses ?? '2';
    }

    /**
     * Get no_id_card from pegawai.no_id_card
     */
    public function getNoIdCardAttribute()
    {
        return $this->pegawai?->no_id_card;
    }

    // ========== HELPER METHODS ==========
    
    /**
     * Check if user is admin
     */
    public function isAdmin()
    {
        return $this->hak_akses === '1';
    }

    /**
     * Check if user is pegawai
     */
    public function isPegawai()
    {
        return $this->hak_akses === '2';
    }

    /**
     * Get display name
     */
    public function getDisplayNameAttribute()
    {
        return $this->pegawai?->nama_pegawai ?? 'Unknown User';
    }

    /**
     * Get hak akses text
     */
    public function getHakAksesTextAttribute()
    {
        return $this->hak_akses === '1' ? 'Admin' : 'Pegawai';
    }
}