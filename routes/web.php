<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BimbinganController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\AdminUserController; 
use App\Http\Controllers\Auth\OtpController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Depan (Langsung diarahkan ke Login)
Route::get('/', function () {
    return view('auth.login');
});

// ----------------------------------------------------------------------
// GROUP 1: Route untuk User yang SUDAH Login tapi BELUM Verifikasi OTP
// Middleware: 'auth' saja
// ----------------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/verify-otp', [OtpController::class, 'show'])->name('otp.verify');
    Route::post('/verify-otp', [OtpController::class, 'verify'])->name('otp.check');
});

// ----------------------------------------------------------------------
// GROUP 2: Route Utama (User SUDAH Login DAN SUDAH Verifikasi OTP)
// Middleware: 'auth' DAN 'verified'
// ----------------------------------------------------------------------
Route::middleware(['auth', 'verified'])->group(function () {
    
    // 1. Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 2. Fitur Bimbingan (Resource)
    Route::resource('bimbingan', BimbinganController::class);

    // 3. Fitur Prestasi (Resource)
    Route::resource('prestasi', PrestasiController::class);

    // 4. Fitur Chat / Konsultasi Online
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{id}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{id}', [ChatController::class, 'store'])->name('chat.store');

    // 5. Fitur Admin Kelola User (Khusus Admin)
    Route::resource('users', AdminUserController::class);

    // 6. Profile (Bawaan Laravel Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route Autentikasi Bawaan (Login, Register, Logout)
require __DIR__.'/auth.php';