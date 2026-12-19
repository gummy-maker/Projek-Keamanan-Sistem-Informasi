<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

// Halaman login
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', function () {
    return view('login');
})->name('login');

// Proses login
Route::post('/login', [LoginController::class, 'store'])
    ->name('login.process');

// Logout
Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Dashboard berdasarkan role pengguna
Route::middleware(['auth', 'role:super_admin'])->group(function () {

    Route::get('/superadmin/dashboard', function () {
        return 'Dashboard Super Admin SIAKAD';
    })->name('superadmin.dashboard');

});

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return 'Dashboard Admin SIAKAD';
    })->name('admin.dashboard');

});

Route::middleware(['auth', 'role:dosen'])->group(function () {

    Route::get('/dosen/dashboard', function () {
        return 'Dashboard Dosen SIAKAD';
    })->name('dosen.dashboard');

});

Route::middleware(['auth', 'role:mahasiswa'])->group(function () {

    Route::get('/mahasiswa/dashboard', function () {
        return 'Dashboard Mahasiswa SIAKAD';
    })->name('mahasiswa.dashboard');

});
