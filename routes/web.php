<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DcuController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\LemburController;
use App\Http\Controllers\Admin\JabatanController;
use App\Http\Controllers\Admin\PegawaiController;
use App\Http\Controllers\Admin\PresensiController;
use App\Http\Controllers\Admin\DashboardController;
// ===== IMPORT CONTROLLER JADWAL SHIFT =====
use App\Http\Controllers\Admin\JenisShiftController;
use App\Http\Controllers\Admin\AssignPegawaiController;
use App\Http\Controllers\Admin\KelompokShiftController;
use App\Http\Controllers\Pegawai\PegawaiLemburController;
use App\Http\Controllers\Pegawai\DcuController as PegawaiDcuController;
use App\Http\Controllers\Pegawai\JadwalController as PegawaiJadwalController;
use App\Http\Controllers\Pegawai\DashboardController as PegawaiDashboardController;
use Illuminate\Support\Facades\Artisan;

Route::get('/storage-link', function (){
    Artisan::call('storage:link');
    return 'Storage linked successfully';
});


// Login Routes
Route::get('/login', fn() => view('auth.login'))->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Register Routes
// Route::get('/register', function () {
//     $jabatans = \App\Models\Jabatan::all();
//     return view('auth.register', compact('jabatans'));
// })->name('register');
// Route::post('/register', [AuthController::class, 'register'])->name('register.process');

Route::get('/forgot-password', [AuthController::class, 'forgot'])->name('forgot.password');
// // Forgot Password Routes
// Route::get('/forgot-password', fn() => view('auth.forgot-password'))->name('forgot.password');
// Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot.password.process');
// // Reset Password Routes
// Route::get('/reset-password/{token}', fn($token) => view('auth.reset-password', compact('token')))
//     ->name('password.reset');
// Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// Logout Route
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ========================
// REDIRECT KE DASHBOARD SESUAI HAK AKSES
// ========================
Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();
        $pegawai = \App\Models\Pegawai::where('user_id', $user->id)->first();

        if ($pegawai) {
            if ($pegawai->hak_akses == '1') {
                return redirect()->route('admin.dashboard_admin');
            } else {
                return redirect()->route('pegawai.presensi.index');
            }
        }
    }
    return redirect()->route('login');
});

// ========================
// ADMIN ROUTES (Hak Akses 1)
// ========================
Route::prefix('admin')->name('admin.')->middleware(['auth', 'check.admin'])->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard_admin');
    Route::get('/dashboard/chart-data', [DashboardController::class, 'getChartData'])->name('dashboard.chart-data');
    Route::get('/dashboard/all-activities', [DashboardController::class, 'getAllActivities'])->name('dashboard.all-activities');

    // JABATAN
    Route::resource('jabatans', JabatanController::class);

    // PEGAWAI
    Route::prefix('pegawais')->name('pegawais.')->group(function () {
        Route::get('/', [PegawaiController::class, 'index'])->name('index');
        Route::get('/create', [PegawaiController::class, 'create'])->name('create');
        Route::post('/', [PegawaiController::class, 'store'])->name('store');
        
        // Route baru - HARUS di atas /{no_id_card}
        Route::get('/riwayat', [PegawaiController::class, 'riwayat'])->name('riwayat');
        
        Route::get('/{no_id_card}', [PegawaiController::class, 'show'])->name('show');
        Route::get('/{no_id_card}/edit', [PegawaiController::class, 'edit'])->name('edit');
        Route::put('/{no_id_card}', [PegawaiController::class, 'update'])->name('update');
        Route::delete('/{no_id_card}', [PegawaiController::class, 'destroy'])->name('destroy');
        
        // Route baru untuk nonaktifkan dan aktifkan
        Route::patch('/{no_id_card}/nonaktifkan', [PegawaiController::class, 'nonaktifkan'])->name('nonaktifkan');
        Route::patch('/{no_id_card}/aktifkan', [PegawaiController::class, 'aktifkan'])->name('aktifkan');
    });

Route::prefix('dcus')->name('dcus.')->group(function () {
    Route::get('/', [DcuController::class, 'index'])->name('index');
    Route::get('/create', [DcuController::class, 'create'])->name('create');
    Route::post('/', [DcuController::class, 'store'])->name('store');

    // EXPORT & LAPORAN
    Route::get('/export-harian', [DcuController::class, 'exportHarian'])->name('exportHarian');
    Route::get('/export-bulanan', [DcuController::class, 'exportBulanan'])->name('exportBulanan');
    Route::get('/bulanan', [DcuController::class, 'bulanan'])->name('bulanan');
    Route::get('/bulanan/statistik', [DcuController::class, 'getStatistikBulanan'])->name('statistikBulanan');
    Route::get('/export-excel-harian', [DcuController::class, 'exportExcelHarian'])->name('exportExcelHarian');
    Route::get('/export-excel-bulanan', [DcuController::class, 'exportExcelBulanan'])->name('exportExcelBulanan');

    
    // PDF LAPORAN PEGAWAI - PERBAIKAN
    Route::get('/bulanan/pdf-pegawai', [DcuController::class, 'pdfPegawaiBulanan'])->name('pdfPegawaiBulanan');
    Route::get('/harian/pdf/{pegawai}/{tanggal}', [DcuController::class, 'pdfPegawaiHarian'])->name('harian.pdf');
    Route::get('/export-excel-pegawai-bulanan', [DcuController::class, 'exportExcelPegawaiBulanan'])->name('exportExcelPegawaiBulanan');
    
    // PDF SURAT IZIN TIDAK KERJA
    Route::get('/surat-izin/{pegawai}/{tanggal}', [DcuController::class, 'generateSuratIzinPdf'])->name('suratIzin.pdf');
    
    // DETAIL DCU
    Route::get('/{dcu}', [DcuController::class, 'show'])->name('show');
    Route::get('/{dcu}/edit', [DcuController::class, 'edit'])->name('edit');
    Route::put('/{dcu}', [DcuController::class, 'update'])->name('update');
    Route::delete('/{dcu}', [DcuController::class, 'destroy'])->name('destroy');

    // CEK HARI INI
    Route::get('/check/today', [DcuController::class, 'checkDcuToday'])->name('checkToday');
});

    Route::prefix('manajemen-kehadiran')->name('presensi.')->group(function () {
        
        // 1. Index - Daftar Presensi Hari Ini / Presensi Bulanan
        Route::get('/log-presensi-absensi', [PresensiController::class, 'index'])
            ->name('index');
        
        // 2. Form Presensi Gabungan (Masuk & Pulang)
        Route::get('/presensi-harian', [PresensiController::class, 'formPresensi'])
            ->name('formPresensi');
        Route::post('/form', [PresensiController::class, 'storePresensi'])
            ->name('store');
        
        // 3. Input Manual (Izin, Sakit, Tanpa Keterangan)
        Route::get('/absensi', [PresensiController::class, 'formInputManual'])
            ->name('formInputManual');
        Route::post('/input-manual', [PresensiController::class, 'storeInputManual'])
            ->name('storeInputManual');

        // 5. Cetak PDF Bulanan (Semua Pegawai)
        Route::get('/cetak-pdf-bulanan', [PresensiController::class, 'cetakPDFBulanan'])
            ->name('cetakPDFBulanan');
        
        // 6. Cetak PDF Per Pegawai
        Route::get('/cetak-pdf-per-pegawai', [PresensiController::class, 'cetakPDFPerPegawai'])
            ->name('cetakPDFPerPegawai');

        Route::get('/cetak-export-harian', [PresensiController::class, 'exportHarian'])
            ->name('exportHarian');

        Route::get('/export-excel-harian', [PresensiController::class, 'exportExcelHarian'])
            ->name('exportExcelHarian'); 

                // Export Excel Per Pegawai
        Route::get('/export-excel-per-pegawai', [PresensiController::class, 'exportExcelPerPegawai'])
            ->name('exportExcelPerPegawai');

        // Export Excel Bulanan
        Route::get('/export-excel-bulanan', [PresensiController::class, 'exportExcelBulanan'])
        ->name('exportExcelBulanan');
    });
        

    // ========================
    // 🔥 FITUR JADWAL SHIFT - ROUTES BARU (FIXED)
    // ========================
    
    // 1️⃣ JENIS SHIFT (Master Data Shift: PS, SM, L, H, dll)
    Route::prefix('jenis-shift')->name('jenis-shift.')->group(function () {
        Route::get('/', [JenisShiftController::class, 'index'])->name('index');
        Route::get('/create', [JenisShiftController::class, 'create'])->name('create');
        Route::post('/', [JenisShiftController::class, 'store'])->name('store');
        // Route::get('/{id}', [JenisShiftController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [JenisShiftController::class, 'edit'])->name('edit');
        Route::put('/{id}', [JenisShiftController::class, 'update'])->name('update');
        Route::delete('/{id}', [JenisShiftController::class, 'destroy'])->name('destroy');
    });

    // 2️⃣ KELOMPOK SHIFT (Pembagian Kelompok: Japom A, Japom B, Mooring 1, dll)
    Route::prefix('kelompok-shift')->name('kelompok-shift.')->group(function () {
        Route::get('/', [KelompokShiftController::class, 'index'])->name('index');
        Route::get('/create', [KelompokShiftController::class, 'create'])->name('create');
        Route::post('/', [KelompokShiftController::class, 'store'])->name('store');
        Route::get('/{id}', [KelompokShiftController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [KelompokShiftController::class, 'edit'])->name('edit');
        Route::put('/{id}', [KelompokShiftController::class, 'update'])->name('update');
        Route::delete('/{id}', [KelompokShiftController::class, 'destroy'])->name('destroy');
        
        // Swap pegawai
        Route::get('/swap-pegawai/form', [KelompokShiftController::class, 'formSwap'])->name('swap-form');
        Route::post('/swap-pegawai', [KelompokShiftController::class, 'swap'])->name('swap');
        
        // Remove member dari kelompok
        Route::delete('/{id}/remove-member/{pegawai}', [KelompokShiftController::class, 'removeMember'])->name('remove-member');
    });

    // 3️⃣ ASSIGN PEGAWAI KE KELOMPOK
    // Route::prefix('assign-pegawai')->name('assign-pegawai.')->group(function () {
    //     // Halaman utama (daftar pegawai shift dan statusnya)
    //     Route::get('/', [AssignPegawaiController::class, 'index'])->name('index');
        
    //     // Form batch assign (assign multiple pegawai sekaligus)
    //     Route::get('/create', [AssignPegawaiController::class, 'create'])->name('create');
    //     Route::post('/', [AssignPegawaiController::class, 'store'])->name('store');
        
    //     // Form SWAP (tukar kelompok 2 pegawai)
    //     Route::get('/swap', [AssignPegawaiController::class, 'formSwap'])->name('form-swap');
    //     Route::post('/swap', [AssignPegawaiController::class, 'swap'])->name('swap');
        
    //     // Hapus pegawai dari kelompok (set null)
    //     Route::delete('/{no_id_card}', [AssignPegawaiController::class, 'destroy'])->name('destroy');
        
    //     // AJAX: Get kelompok by jabatan
    //     Route::get('/kelompok/by-jabatan', [AssignPegawaiController::class, 'getKelompokByJabatan'])->name('kelompok.by-jabatan');
        
    //     // AJAX: Get pegawai by jabatan
    //     Route::get('/pegawai/by-jabatan', [AssignPegawaiController::class, 'getPegawaiByJabatan'])->name('pegawai.by-jabatan');
    // });

    Route::prefix('jadwal')->name('jadwal.')->group(function () {
        // Daftar jadwal dengan filter
        Route::get('/', [JadwalController::class, 'index'])->name('index');
        
        // Generate Jadwal (1 form untuk Shift & Non-Shift)
        Route::get('/generate', [JadwalController::class, 'formGenerate'])->name('form-generate');
        Route::post('/generate', [JadwalController::class, 'generate'])->name('generate');
        Route::post('/generate-confirm', [JadwalController::class, 'generateConfirm'])->name('generate-confirm');
        
        // Hapus jadwal berdasarkan range tanggal (bulk delete)
        Route::post('/delete-by-range', [JadwalController::class, 'destroyByRange'])->name('destroy-by-range');
        
        // Cetak PDF
        Route::post('/cetak-pdf', [JadwalController::class, 'cetakPdf'])->name('cetak-pdf');
        Route::post('/cetak-excel', [JadwalController::class, 'cetakExcel'])->name('cetak-excel');
    });

    Route::prefix('lembur')->name('lembur.')->group(function () {
        Route::get('/', [LemburController::class, 'index'])->name('index');
        Route::get('/create', [LemburController::class, 'create'])->name('create');
        Route::post('/store', [LemburController::class, 'store'])->name('store');
        Route::delete('/{id}', [LemburController::class, 'destroy'])->name('destroy');
    });

});

// ========================
// PEGAWAI ROUTES (Hak Akses 2)
// ========================
Route::prefix('pegawai')->name('pegawai.')->middleware(['auth', 'check.pegawai'])->group(function () {
    // Route::get('/dashboard', [PegawaiDashboardController::class, 'index'])->name('dashboard_pegawai');

    // Route::put('/profile', [PegawaiDashboardController::class, 'updateProfile'])->name('profile.update');
    // Route::put('/password', [PegawaiDashboardController::class, 'updatePassword'])->name('password.update');

    // Routes DCU untuk Pegawai
    Route::prefix('dcus')->name('dcus.')->group(function () {
        Route::get('/', [PegawaiDcuController::class, 'index'])->name('index');
        Route::get('/create', [PegawaiDcuController::class, 'create'])->name('create');
        Route::post('/', [PegawaiDcuController::class, 'store'])->name('store');
        // Route::get('/{dcu}', [PegawaiDcuController::class, 'show'])->name('show');
        // Route::get('/{dcu}/edit', [PegawaiDcuController::class, 'edit'])->name('edit');
        // Route::put('/{dcu}', [PegawaiDcuController::class, 'update'])->name('update');
        Route::get('/{dcu}/surat-izin', [PegawaiDcuController::class, 'generateSuratIzin'])->name('suratIzin');
    });

    Route::prefix('jadwal')->name('jadwal.')->group(function () {
        Route::get('/', [PegawaiJadwalController::class, 'index'])->name('index');
    });

    Route::prefix('presensi')->name('presensi.')->group(function () {
        Route::get('/', [App\Http\Controllers\Pegawai\PresensiController::class, 'index'])->name('index');
        Route::post('/store', [App\Http\Controllers\Pegawai\PresensiController::class, 'store'])->name('store');
        Route::get('/log-presensi-absensi', [App\Http\Controllers\Pegawai\PresensiController::class, 'riwayat'])->name('riwayat');
    });

    Route::prefix('lembur')->name('lembur.')->group(function () {
        Route::get('/', [PegawaiLemburController::class, 'index'])->name('index');
        Route::post('/{id}/mulai', [PegawaiLemburController::class, 'mulai'])->name('mulai');
        Route::post('/{id}/selesai', [PegawaiLemburController::class, 'selesai'])->name('selesai');
    });
});