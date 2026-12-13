<?php

use Illuminate\Support\Facades\Route;

// WAJIB: Memanggil rute login bawaan Laravel Breeze
require __DIR__ . '/auth.php';

// ============ RUTE RAHASIA UNTUK PAKSA LOGOUT ============
Route::get('/paksa-logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
});
// =======================================================

// ============ AUTHENTICATED & ROLE ROUTES (DIPINDAH KE ATAS) ============
Route::middleware('auth')->group(function () {
    
    // Redirect Dashboard berdasarkan Role
    Route::get('/dashboard', function () {
        return redirect()->route(auth()->user()->dashboardRoute());
    })->name('dashboard');

    // ============ ADMIN ============
    Route::middleware('role:superadmin|admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        
        Route::resource('patients', \App\Http\Controllers\Admin\PatientController::class);
        Route::resource('doctors', \App\Http\Controllers\Admin\DoctorController::class);
        Route::resource('poliklinik', \App\Http\Controllers\Admin\PoliklinikController::class);
        Route::resource('jadwal', \App\Http\Controllers\Admin\JadwalController::class);
        Route::resource('registrations', \App\Http\Controllers\Admin\RegistrationController::class);
        Route::resource('medicines', \App\Http\Controllers\Admin\MedicineController::class);
        Route::resource('suppliers', \App\Http\Controllers\Admin\SupplierController::class);
        Route::resource('articles', \App\Http\Controllers\Admin\ArticleController::class);
        Route::resource('banners', \App\Http\Controllers\Admin\BannerController::class);
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
        Route::resource('roles', \App\Http\Controllers\Admin\RoleController::class);

        Route::get('/antrian', [\App\Http\Controllers\Admin\AntrianController::class, 'index'])->name('antrian');
        Route::get('/antrian/api', [\App\Http\Controllers\Admin\AntrianController::class, 'api'])->name('antrian.api');
        Route::post('/antrian/{registration}/panggil', [\App\Http\Controllers\Admin\AntrianController::class, 'panggil'])->name('antrian.panggil');

        Route::post('/registrations/{registration}/panggil', [\App\Http\Controllers\Admin\RegistrationController::class, 'panggil'])->name('registrations.panggil');
        Route::post('/registrations/{registration}/periksa', [\App\Http\Controllers\Admin\RegistrationController::class, 'periksa'])->name('registrations.periksa');
        Route::post('/registrations/{registration}/selesai', [\App\Http\Controllers\Admin\RegistrationController::class, 'selesai'])->name('registrations.selesai');
        Route::post('/registrations/{registration}/batal', [\App\Http\Controllers\Admin\RegistrationController::class, 'batal'])->name('registrations.batal');

        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/kunjungan', [\App\Http\Controllers\Admin\ReportController::class, 'kunjungan'])->name('kunjungan');
            Route::get('/kunjungan/excel', [\App\Http\Controllers\Admin\ReportController::class, 'kunjunganExcel'])->name('kunjungan.excel');
            Route::get('/kunjungan/pdf', [\App\Http\Controllers\Admin\ReportController::class, 'kunjunganPdf'])->name('kunjungan.pdf');
            Route::get('/pendapatan', [\App\Http\Controllers\Admin\ReportController::class, 'pendapatan'])->name('pendapatan');
            Route::get('/pendapatan/pdf', [\App\Http\Controllers\Admin\ReportController::class, 'pendapatanPdf'])->name('pendapatan.pdf');
            Route::get('/stok', [\App\Http\Controllers\Admin\ReportController::class, 'stok'])->name('stok');
            Route::get('/stok/pdf', [\App\Http\Controllers\Admin\ReportController::class, 'stokPdf'])->name('stok.pdf');
        });

        Route::get('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
        Route::get('/activity-logs', [\App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('activity-logs');
    });

    // ============ DOKTER ============
    Route::middleware('role:dokter')->prefix('dokter')->name('dokter.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Dokter\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/antrian', [\App\Http\Controllers\Dokter\AntrianController::class, 'index'])->name('antrian');
        Route::post('/antrian/{registration}/panggil', [\App\Http\Controllers\Dokter\AntrianController::class, 'panggil'])->name('antrian.panggil');
        
        Route::get('/medical-records/{registration}/create', [\App\Http\Controllers\Dokter\MedicalRecordController::class, 'create'])->name('medical-records.create');
        Route::post('/medical-records/{registration}', [\App\Http\Controllers\Dokter\MedicalRecordController::class, 'store'])->name('medical-records.store');
        Route::get('/medical-records/{registration}/edit', [\App\Http\Controllers\Dokter\MedicalRecordController::class, 'edit'])->name('medical-records.edit');
        Route::put('/medical-records/{registration}', [\App\Http\Controllers\Dokter\MedicalRecordController::class, 'update'])->name('medical-records.update');
        Route::get('/medical-records/{record}/print', [\App\Http\Controllers\Dokter\MedicalRecordController::class, 'print'])->name('medical-records.print');
        Route::get('/medical-records/{record}/surat-sakit', [\App\Http\Controllers\Dokter\MedicalRecordController::class, 'suratSakit'])->name('medical-records.surat-sakit');
        Route::get('/medical-records/{record}/surat-sehat', [\App\Http\Controllers\Dokter\MedicalRecordController::class, 'suratSehat'])->name('medical-records.surat-sehat');
        Route::post('/medical-records/{registration}/selesai', [\App\Http\Controllers\Dokter\MedicalRecordController::class, 'selesai'])->name('medical-records.selesai');
        Route::get('/patients/{patient}/history', [\App\Http\Controllers\Dokter\MedicalRecordController::class, 'history'])->name('patients.history');
        
        Route::get('/prescriptions/{record}/create', [\App\Http\Controllers\Dokter\PrescriptionController::class, 'create'])->name('prescriptions.create');
        Route::post('/prescriptions/{record}', [\App\Http\Controllers\Dokter\PrescriptionController::class, 'store'])->name('prescriptions.store');
        Route::get('/prescriptions/{prescription}/edit', [\App\Http\Controllers\Dokter\PrescriptionController::class, 'edit'])->name('prescriptions.edit');
        Route::put('/prescriptions/{prescription}', [\App\Http\Controllers\Dokter\PrescriptionController::class, 'update'])->name('prescriptions.update');
        Route::delete('/prescriptions/{prescription}', [\App\Http\Controllers\Dokter\PrescriptionController::class, 'destroy'])->name('prescriptions.destroy');
    });

        // ============ PERAWAT ============
    Route::middleware('role:perawat')->prefix('perawat')->name('perawat.')->group(function () {
        // Sementara kita arahkan ke halaman sederhana dulu
        Route::get('/dashboard', function () {
            return "Halo Perawat, ini halaman Dashboard Perawat.";
        })->name('dashboard');
    });

    // ============ APOTEKER ============
    Route::middleware('role:apoteker')->prefix('apoteker')->name('apoteker.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Apoteker\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/prescriptions', [\App\Http\Controllers\Apoteker\PrescriptionController::class, 'index'])->name('prescriptions');
        Route::get('/prescriptions/{prescription}', [\App\Http\Controllers\Apoteker\PrescriptionController::class, 'show'])->name('prescriptions.show');
        Route::post('/prescriptions/{prescription}/process', [\App\Http\Controllers\Apoteker\PrescriptionController::class, 'process'])->name('prescriptions.process');
        Route::post('/prescriptions/{prescription}/finish', [\App\Http\Controllers\Apoteker\PrescriptionController::class, 'finish'])->name('prescriptions.finish');
        Route::post('/prescriptions/{prescription}/pickup', [\App\Http\Controllers\Apoteker\PrescriptionController::class, 'pickup'])->name('prescriptions.pickup');
        Route::get('/stock', [\App\Http\Controllers\Apoteker\StockController::class, 'index'])->name('stock');
        Route::get('/stock/movements', [\App\Http\Controllers\Apoteker\StockController::class, 'movements'])->name('stock.movements');
        Route::post('/stock/movement', [\App\Http\Controllers\Apoteker\StockController::class, 'store'])->name('stock.movement');
    });

    // ============ KASIR ============
    Route::middleware('role:kasir')->prefix('kasir')->name('kasir.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Kasir\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/payments', [\App\Http\Controllers\Kasir\PaymentController::class, 'index'])->name('payments');
        Route::get('/payments/{payment}/process', [\App\Http\Controllers\Kasir\PaymentController::class, 'process'])->name('payments.process');
        Route::post('/payments/{payment}', [\App\Http\Controllers\Kasir\PaymentController::class, 'store'])->name('payments.store');
        Route::get('/payments/{payment}/invoice', [\App\Http\Controllers\Kasir\PaymentController::class, 'invoice'])->name('payments.invoice');
        Route::get('/payments/{payment}/invoice-pdf', [\App\Http\Controllers\Kasir\PaymentController::class, 'invoicePdf'])->name('payments.invoice-pdf');
        Route::get('/payments/{payment}/receipt', [\App\Http\Controllers\Kasir\PaymentController::class, 'receipt'])->name('payments.receipt');
        Route::post('/payments/generate/{registration}', [\App\Http\Controllers\Kasir\PaymentController::class, 'generate'])->name('payments.generate');
    });

});

// ============ PUBLIC ROUTES (DIPINDAH KE BAWAH) ============
Route::controller(\App\Http\Controllers\Public\LandingController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/tentang-kami', 'about')->name('about');
    Route::get('/layanan', 'services')->name('services');
    Route::get('/kontak', 'contact')->name('contact');
    Route::post('/kontak', 'submitContact')->name('contact.submit');
});

Route::controller(\App\Http\Controllers\Public\DoctorPublicController::class)->group(function () {
    Route::get('/dokter', 'index')->name('public.dokter');
    Route::get('/dokter/{doctor}', 'show')->name('public.dokter.detail');
});

Route::controller(\App\Http\Controllers\Public\ArticlePublicController::class)->group(function () {
    Route::get('/artikel', 'index')->name('public.artikel');
    Route::get('/artikel/{slug}', 'show')->name('public.artikel.detail');
});

Route::controller(\App\Http\Controllers\Public\RegistrationPublicController::class)->group(function () {
    Route::get('/pendaftaran', 'create')->name('public.pendaftaran');
    Route::post('/pendaftaran', 'store')->name('public.pendaftaran.store');
    Route::get('/pendaftaran/sukses/{no_registrasi}', 'success')->name('public.pendaftaran.sukses');
});

Route::controller(\App\Http\Controllers\Public\QueueStatusController::class)->group(function () {
    Route::get('/cek-antrian', 'index')->name('public.antrian');
    Route::get('/cek-antrian/hasil', 'show')->name('public.antrian.show');
});