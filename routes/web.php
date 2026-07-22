<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ProfileController;

// Halaman utama otomatis diarahkan ke halaman login
Route::get('/', function () {
    return view('auth.login');
});

// Kumpulan Route yang hanya bisa diakses kalau user sudah login (Middleware Auth)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Alamat Dashboard utama diarahkan ke fungsi index di AttendanceController
    Route::get('/dashboard', [AttendanceController::class, 'index'])->name('dashboard');
    
    // Alamat untuk memproses tombol/aksi absen (POST method)
    Route::post('/absen/store', [AttendanceController::class, 'store'])->name('absen.store');

    Route::get('/attendance/rekap', [AttendanceController::class, 'rekap'])->name('attendance.rekap');

    // Route bawaan Laravel Breeze untuk manajemen Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Memanggil file routing autentikasi bawaan Laravel Breeze
require __DIR__ . '/auth.php';