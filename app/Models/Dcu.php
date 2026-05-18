<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Dcu extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal',
        'jam',
        'pegawai_no_id_card',
        'tekanan_darah_sistolik',
        'tekanan_darah_diastolik',
        'suhu',
        'spo2',
        'tindak_lanjut',
        'keterangan',
        'status_hasil'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jam' => 'datetime:H:i:s',
        'suhu' => 'decimal:1',
    ];

    /**
     * Relasi ke model Pegawai
     */
    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'pegawai_no_id_card', 'no_id_card');
    }

    /**
     * Accessor untuk format tekanan darah (120/80)
     */
    public function getTekananDarahAttribute(): string
    {
        return $this->tekanan_darah_sistolik . '/' . $this->tekanan_darah_diastolik;
    }

    /**
     * Accessor untuk status label (FIT TO WORK/UNFIT TO WORK)
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status_hasil) {
            'fit' => 'FIT TO WORK',
            'unfit' => 'UNFIT TO WORK',
            default => 'TIDAK DIKETAHUI'
        };
    }

    /**
     * Accessor untuk status badge HTML
     */
    public function getStatusBadgeAttribute(): string
    {
        return match($this->status_hasil) {
            'fit' => '<span class="badge bg-success">FIT TO WORK</span>',
            'unfit' => '<span class="badge bg-danger">UNFIT TO WORK</span>',
            default => '<span class="badge bg-secondary">TIDAK DIKETAHUI</span>'
        };
    }

    /**
     * Accessor untuk status color class Bootstrap
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status_hasil) {
            'fit' => 'success',
            'unfit' => 'danger',
            default => 'secondary'
        };
    }

    /**
     * MENENTUKAN STATUS FIT ATAU UNFIT
     * 
     * Kriteria FIT (semua harus terpenuhi):
     * - Tekanan Darah Sistolik: 100-139 mmHg
     * - Tekanan Darah Diastolik: 65-89 mmHg
     * - Suhu: 35.7-37.5°C
     * - SpO2: ≥95%
     * 
     * Jika salah satu parameter di luar range = UNFIT
     */
    public function determineStatus(): string
    {
        $sistolik = $this->tekanan_darah_sistolik;
        $diastolik = $this->tekanan_darah_diastolik;
        $suhu = $this->suhu;
        $spo2 = $this->spo2;

        // UNFIT - Jika ada parameter di luar batas aman
        if ($sistolik < 100 || $sistolik >= 140 ||
            $diastolik < 65 || $diastolik >= 90 ||
            $suhu < 35.7 || $suhu > 37.5 ||
            $spo2 < 95) {
            return 'unfit';
        }

        // FIT - Semua parameter dalam batas normal
        return 'fit';
    }

    /**
     * Get detail parameter yang tidak normal (untuk UNFIT)
     * Return array parameter yang menyebabkan UNFIT
     */
    public function getAbnormalParameters(): array
    {
        $abnormal = [];
        
        $sistolik = $this->tekanan_darah_sistolik;
        $diastolik = $this->tekanan_darah_diastolik;
        $suhu = $this->suhu;
        $spo2 = $this->spo2;

        // Cek Tekanan Darah
        if ($sistolik < 100 || $sistolik >= 140 || $diastolik < 65 || $diastolik >= 90) {
            $status = '';
            if ($sistolik >= 140 || $diastolik >= 90) {
                $status = 'Tinggi (Hipertensi)';
            } elseif ($sistolik < 100 || $diastolik < 65) {
                $status = 'Rendah (Hipotensi)';
            }
            
            $abnormal[] = [
                'parameter' => 'Tekanan Darah',
                'nilai' => $this->tekanan_darah,
                'satuan' => 'mmHg',
                'status' => $status,
                'normal_range' => '100-139 / 65-89 mmHg'
            ];
        }

        // Cek Suhu
        if ($suhu < 35.7 || $suhu > 37.5) {
            $status = '';
            if ($suhu > 37.5) {
                $status = 'Tinggi (Demam)';
            } elseif ($suhu < 35.7) {
                $status = 'Rendah (Hipotermia)';
            }
            
            $abnormal[] = [
                'parameter' => 'Suhu Tubuh',
                'nilai' => $suhu,
                'satuan' => '°C',
                'status' => $status,
                'normal_range' => '35.7 - 37.5°C'
            ];
        }

        // Cek SpO2
        if ($spo2 < 95) {
            $abnormal[] = [
                'parameter' => 'Saturasi Oksigen (SpO2)',
                'nilai' => $spo2,
                'satuan' => '%',
                'status' => 'Rendah (Hipoksemia)',
                'normal_range' => '≥ 95%'
            ];
        }

        return $abnormal;
    }

    /**
     * Get assessment detail dalam format string
     */
    public function getDetailedAssessment(): string
    {
        if ($this->status_hasil === 'fit') {
            return "<div class='alert alert-success'>
                        <h6 class='mb-2'><strong>✅ STATUS: FIT</strong></h6>
                        <p class='mb-0'>Semua parameter vital sign dalam batas normal:</p>
                        <ul class='mb-0 mt-2'>
                            <li>Tekanan Darah: {$this->tekanan_darah} mmHg ✓</li>
                            <li>Suhu Tubuh: {$this->suhu}°C ✓</li>
                            <li>Saturasi Oksigen: {$this->spo2}% ✓</li>
                        </ul>
                    </div>";
        }

        // Untuk status UNFIT
        $abnormal = $this->getAbnormalParameters();
        $assessment = "<div class='alert alert-danger'>
                        <h6 class='mb-2'><strong>❌ STATUS: UNFIT</strong></h6>
                        <p class='mb-2'>Parameter yang tidak normal:</p>
                        <ul class='mb-0'>";
        
        foreach ($abnormal as $param) {
            $assessment .= "<li><strong>{$param['parameter']}:</strong> {$param['nilai']} {$param['satuan']} - {$param['status']}<br>
                            <small class='text-muted'>Range normal: {$param['normal_range']}</small></li>";
        }
        
        $assessment .= "</ul></div>";
        
        return $assessment;
    }

    /**
     * Get rekomendasi berdasarkan status
     */
    public function getRekomendasi(): string
    {
        if ($this->status_hasil === 'fit') {
            return "Dapat melanjutkan aktivitas kerja. Tetap jaga pola hidup sehat dan istirahat cukup.";
        }

        $abnormal = $this->getAbnormalParameters();
        $rekomendasi = "TIDAK DISARANKAN untuk bekerja. ";
        
        if (count($abnormal) > 0) {
            $rekomendasi .= "Ditemukan " . count($abnormal) . " parameter vital sign di luar batas normal. ";
        }
        
        $rekomendasi .= "Segera konsultasi dengan tenaga medis untuk evaluasi lebih lanjut dan penanganan yang tepat.";
        
        return $rekomendasi;
    }

    /**
     * Get array rekomendasi tindakan
     */
    public function getRekomendasiTindakan(): array
    {
        if ($this->status_hasil === 'fit') {
            return [
                'Lanjutkan aktivitas kerja normal',
                'Jaga pola hidup sehat',
                'Istirahat cukup 7-8 jam per hari',
                'Makan bergizi seimbang',
                'Olahraga teratur',
                'Pemeriksaan rutin berkala'
            ];
        }

        // Rekomendasi untuk UNFIT
        $rekomendasi = [
            'TIDAK LAYAK KERJA hari ini',
            'Istirahat total di rumah',
            'Konsultasi segera dengan dokter',
            'Monitoring vital signs berkala',
        ];

        $abnormal = $this->getAbnormalParameters();
        
        foreach ($abnormal as $param) {
            switch ($param['parameter']) {
                case 'Tekanan Darah':
                    if (strpos($param['status'], 'Tinggi') !== false) {
                        $rekomendasi[] = 'Hindari makanan tinggi garam';
                        $rekomendasi[] = 'Kelola stress dengan baik';
                    } else {
                        $rekomendasi[] = 'Konsumsi cairan yang cukup';
                        $rekomendasi[] = 'Hindari berdiri terlalu lama';
                    }
                    break;
                    
                case 'Suhu Tubuh':
                    if (strpos($param['status'], 'Tinggi') !== false) {
                        $rekomendasi[] = 'Kompres air hangat';
                        $rekomendasi[] = 'Minum banyak air putih';
                        $rekomendasi[] = 'Istirahat di ruangan sejuk';
                    } else {
                        $rekomendasi[] = 'Hangatkan tubuh dengan selimut';
                        $rekomendasi[] = 'Minum minuman hangat';
                    }
                    break;
                    
                case 'Saturasi Oksigen (SpO2)':
                    $rekomendasi[] = 'Posisi duduk atau semi-fowler';
                    $rekomendasi[] = 'Latihan pernapasan dalam';
                    $rekomendasi[] = 'Hindari aktivitas berat';
                    $rekomendasi[] = 'Pertimbangkan terapi oksigen';
                    break;
            }
        }
        
        $rekomendasi[] = 'Re-evaluasi setelah 24 jam atau jika kondisi membaik';
        
        return $rekomendasi;
    }

    /**
     * Check apakah semua parameter normal
     */
    public function isAllParametersNormal(): bool
    {
        return $this->status_hasil === 'fit';
    }

    /**
     * Get summary singkat untuk notifikasi
     */
    public function getSummary(): string
    {
        $status = $this->status_hasil === 'fit' ? '✅ FIT' : '❌ UNFIT';
        return "{$status} - TD: {$this->tekanan_darah} mmHg, Suhu: {$this->suhu}°C, SpO2: {$this->spo2}%";
    }

    public static function getStatusDcuPegawai($pegawai, $tanggal)
{
    $tanggalCarbon = Carbon::parse($tanggal);
    
    // 1. CEK APAKAH ADA DCU TERLEBIH DAHULU (prioritas utama)
    $dcu = static::where('pegawai_no_id_card', $pegawai->no_id_card)
        ->whereDate('tanggal', $tanggalCarbon)
        ->first();
    
    if ($dcu) {
        return [
            'status' => $dcu->status_hasil,
            'label' => strtoupper($dcu->status_hasil),
            'badge_class' => $dcu->status_hasil === 'fit' ? 'success' : 'danger',
            'dcu' => $dcu
        ];
    }
    
    // 2. Cek jadwal pegawai pada tanggal tersebut
    $jadwal = \App\Models\Jadwal::with('jenisShift')
        ->where('pegawai_no_id_card', $pegawai->no_id_card)
        ->whereDate('tanggal', $tanggalCarbon)
        ->first();
    
    // JIKA TIDAK ADA JADWAL, langsung return BELUM DCU
    // (Pegawai tetap bisa DCU meskipun tidak ada jadwal)
    if (!$jadwal) {
        return [
            'status' => 'belum_dcu',
            'label' => 'Belum DCU',
            'badge_class' => 'secondary'
        ];
    }
    
    // 3. Cek apakah sedang libur (shift L)
    if (in_array($jadwal->jenisShift->kode_shift, ['L'])) {
        return [
            'status' => 'libur',
            'label' => 'Libur',
            'badge_class' => 'dark'
        ];
    }
    
    // 4. Cek presensi manual (sakit, izin, cuti, dinas)
    $presensi = \App\Models\Presensi::where('jadwal_id', $jadwal->id)
        ->whereDate('tanggal', $tanggalCarbon)
        ->first();
    
    if ($presensi && in_array($presensi->status_kehadiran, ['sakit', 'izin', 'cuti', 'dinas'])) {
        $statusLabel = strtoupper(str_replace('_', ' ', $presensi->status_kehadiran));
        return [
            'status' => $presensi->status_kehadiran,
            'label' => $statusLabel,
            'badge_class' => 'warning'
        ];
    }
    
    // 5. Default: Belum DCU (ada jadwal kerja tapi belum DCU)
    return [
        'status' => 'belum_dcu',
        'label' => 'Belum DCU',
        'badge_class' => 'secondary'
    ];
}
}