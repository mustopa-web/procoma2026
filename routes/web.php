<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\PaymentController;

use App\Http\Controllers\Admin\KpmController;
use App\Http\Controllers\Admin\BoothController;
use App\Http\Controllers\Admin\BoothVisitController;
use App\Http\Controllers\Admin\ContingentController;
use App\Http\Controllers\Admin\BoothQrController;
use App\Http\Controllers\Admin\VerificationController;

use App\Http\Middleware\EnsureRegistrationPaid;

/*
|--------------------------------------------------------------------------
| Halaman Utama
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Autentikasi (Tamu / Guest)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [
        AuthController::class,
        'showLogin',
    ])->name('login');

    Route::post('/login', [
        AuthController::class,
        'login',
    ])->middleware('throttle:5,1')
      ->name('login.process');

    Route::get('/register', [
        AuthController::class,
        'showRegister',
    ])->name('register');

    Route::post('/register', [
        AuthController::class,
        'register',
    ])->middleware('throttle:5,1')
      ->name('register.process');
});

/*
|--------------------------------------------------------------------------
| Pengguna yang Sudah Login (Authenticated)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Halaman Status Menunggu Verifikasi (Dapat diakses jika pembayaran belum lunas)
    Route::get('/pending-approval', [
        AuthController::class,
        'pendingApproval',
    ])->name('pending.approval');

    // Route Tambahan Registrasi & Pembayaran (jika diakses mandiri)
    Route::get('/registration', [
        RegistrationController::class,
        'create',
    ])->name('registration.create');

    Route::post('/registration', [
        RegistrationController::class,
        'store',
    ])->name('registration.store');

    Route::get('/payment', [
        PaymentController::class,
        'show',
    ])->name('payment.show');

    Route::post('/payment', [
        PaymentController::class,
        'update',
    ])->name('payment.update');

    /*
    |--------------------------------------------------------------------------
    | Fitur Utama Kontingen (Dilindungi Middleware: Harus Disetujui / Lunas)
    |--------------------------------------------------------------------------
    */
    Route::middleware(EnsureRegistrationPaid::class)->group(function () {

        // Dashboard Kontingen
        Route::get('/dashboard', [
            DashboardController::class,
            'index',
        ])->name('dashboard');

        // Halaman Pemindai QR
        Route::get('/scanner', [
            DashboardController::class,
            'scanner',
        ])->name('contingent.scanner');

        // Halaman Daftar Booth
        Route::get('/booths', [
            DashboardController::class,
            'booths',
        ])->name('contingent.booths');

        // Halaman Riwayat Kunjungan
        Route::get('/visits', [
            DashboardController::class,
            'visits',
        ])->name('contingent.visits');

        /*
        |--------------------------------------------------------------------------
        | QR Code dan Kunjungan Booth
        |--------------------------------------------------------------------------
        */
        Route::get('/scan/{token}', [
            BoothQrController::class,
            'showScan',
        ])->name('booths.scan');

        Route::post('/scan/{token}', [
            BoothQrController::class,
            'storeVisit',
        ])->middleware('throttle:10,1')
          ->name('booths.scan.store');
    });

    /*
    |--------------------------------------------------------------------------
    | Panel Admin Management
    |--------------------------------------------------------------------------
    */

    Route::middleware('can:manage-admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            // Verifikasi Registrasi & Pembayaran
            Route::get('verifications', [
                VerificationController::class,
                'index',
            ])->name('verifications.index');

            Route::post('verifications/payment/{payment}', [
                VerificationController::class,
                'updatePaymentStatus',
            ])->name('verifications.payment.update');

            Route::get('verifications/proof/{payment}', [
                VerificationController::class,
                'showProof',
            ])->name('verifications.proof');

            Route::resource('kpms', KpmController::class)
                ->except(['show']);

            Route::resource('booths', BoothController::class)
                ->except(['show']);

            Route::resource(
                'contingents',
                ContingentController::class
            )->except(['show']);

            Route::get('booths/{booth}/qr', [
                BoothQrController::class,
                'showQr',
            ])->name('booths.qr');

            Route::get('visits', [
                BoothVisitController::class,
                'index',
            ])->name('visits.index');
        });

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [
        AuthController::class,
        'logout',
    ])->name('logout');
});