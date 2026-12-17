<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InternshipController;

// Redirect root ke halaman login
Route::get('/', function () {
    return redirect()->route('login');
});

// Route Auth (Akses untuk yang belum login)
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [InternshipController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [InternshipController::class, 'login'])->name('login.post');
});

// Logout dari panel Filament agar kembali ke /login
Route::post('/admin/logout', function (Request $request) {
    Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
})->name('filament.admin.auth.logout');

// Route Dashboard & Absensi (Diproteksi Guard Web)
Route::middleware(['auth:web'])->group(function () {
    Route::post('/logout', [InternshipController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [InternshipController::class, 'dashboard'])->name('dashboard');
    Route::post('/absen', [InternshipController::class, 'storeAttendance'])->name('absen.store');
});
