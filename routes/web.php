<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotulenController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RapatController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\HalamanController;

Auth::routes();

// Login eksplisit
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Halaman awal
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');
Route::get('/home', [HomeController::class, 'index'])->middleware('auth')->name('home');

// Grup route untuk user login
Route::middleware('auth')->group(function () {
    // Profil & Pengaturan
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::post('/profil/photo', [ProfilController::class, 'updateFoto'])->name('profil.updateFoto');

    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan');

    // Ubah password
    Route::get('/password/change', [PasswordController::class, 'change'])->name('password.change');
    Route::post('/password/change', [PasswordController::class, 'update'])->name('password.change.update');
});

// Notulen
Route::prefix('notulen')->middleware('auth')->group(function () {
    Route::get('/', [NotulenController::class, 'index'])->name('notulen.index');
    Route::get('/create', [NotulenController::class, 'create'])->name('notulen.create');
    Route::post('/store', [NotulenController::class, 'store'])->name('notulen.store');

    Route::get('/{id}/pdf', [NotulenController::class, 'exportPdf'])->name('notulen.pdf');
    Route::get('/{id}/preview', [NotulenController::class, 'previewPdf'])->name('notulen.preview');
    Route::get('/export/pdf', [NotulenController::class, 'exportListPdf'])->name('notulen.exportListPdf');
    Route::get('/export/excel', [NotulenController::class, 'exportBulananExcel'])->name('notulen.exportBulananExcel');
    Route::get('/rekap', [NotulenController::class, 'rekap'])->name('notulen.rekap');
});

// Admin (akses tetap dicek di controller)
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('user.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('user.create');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');
});

// Rapat
Route::prefix('rapat')->middleware('auth')->group(function () {
    Route::get('/jadwal', [RapatController::class, 'jadwal'])->name('rapat.jadwal');
    Route::get('/jenis', [RapatController::class, 'jenis'])->name('rapat.jenis');
    Route::get('/statistik', [RapatController::class, 'statistik'])->name('rapat.statistik');

    // Jenis Rapat (akses admin dicek di controller)
    Route::get('/jenis/create', [RapatController::class, 'createJenis'])->name('rapat.jenis.create');
    Route::post('/jenis', [RapatController::class, 'storeJenis'])->name('rapat.jenis.store');
    Route::get('/jenis/{id}/edit', [RapatController::class, 'editJenis'])->name('rapat.jenis.edit');
    Route::put('/jenis/{id}', [RapatController::class, 'updateJenis'])->name('rapat.jenis.update');
    Route::delete('/jenis/{id}', [RapatController::class, 'destroyJenis'])->name('rapat.jenis.destroy');
    Route::post('/jenis/{id}/restore', [RapatController::class, 'restoreJenis'])->name('rapat.jenis.restore');
});

// Halaman login-aware (public vs sudah login)
Route::get('/tentang', [HalamanController::class, 'tentang'])->name('tentang');
Route::get('/kontak', [HalamanController::class, 'kontak'])->name('kontak');
Route::get('/privasi', [HalamanController::class, 'privasi'])->name('privasi');
