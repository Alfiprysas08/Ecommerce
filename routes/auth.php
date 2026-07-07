<?php

// Import controller yang digunakan untuk proses autentikasi
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

// ======================================================
// Route yang hanya bisa diakses oleh pengguna yang BELUM login (Guest)
// ======================================================
Route::middleware('guest')->group(function () {

    // Menampilkan halaman registrasi
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    // Menyimpan data registrasi pengguna baru
    Route::post('register', [RegisteredUserController::class, 'store']);

    // Menampilkan halaman login
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    // Memproses login pengguna
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    // Menampilkan halaman lupa password
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    // Mengirim email berisi link reset password
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    // Menampilkan halaman reset password berdasarkan token
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    // Menyimpan password baru setelah reset
    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

// ======================================================
// Route yang hanya bisa diakses oleh pengguna yang SUDAH login
// ======================================================
Route::middleware('auth')->group(function () {

    // Menampilkan halaman pemberitahuan verifikasi email
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    // Memverifikasi email pengguna melalui link yang dikirim
    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1']) // Link harus valid & dibatasi 6 request/menit
        ->name('verification.verify');

    // Mengirim ulang email verifikasi
    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1') // Maksimal 6 kali request dalam 1 menit
        ->name('verification.send');

    // Menampilkan halaman konfirmasi password
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    // Memproses konfirmasi password
    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    // Memperbarui password pengguna
    Route::put('password', [PasswordController::class, 'update'])
        ->name('password.update');

    // Logout pengguna dari sistem
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});