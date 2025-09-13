<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotulenController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RapatController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\Auth\PasswordController;

Auth::routes();

// Route login eksplisit
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Halaman awal: redirect ke dashboard jika login, atau ke login jika belum
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Dashboard utama
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// Dashboard home (opsional)
Route::get('/home', [HomeController::class, 'index'])
    ->middleware('auth')
    ->name('home');

// Grup route untuk user login
Route::middleware('auth')->group(function () {
    // Profil & Pengaturan
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::post('/profil/photo', [ProfilController::class, 'updateFoto'])->name('profil.updateFoto');

    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan');

    // Ubah password langsung (tanpa lewat profil)
    Route::get('/password/change', [PasswordController::class, 'change'])->name('password.change');
    Route::post('/password/change', [PasswordController::class, 'update'])->name('password.change.update');
});

// Notulen - CRUD, ekspor, statistik
Route::prefix('notulen')->middleware(['auth'])->group(function () {
    Route::get('/', [NotulenController::class, 'index'])->name('notulen.index');

    // Proteksi input notulensi hanya untuk role: sekretaris & notulen
    Route::middleware(['auth', 'role:sekretaris,notulen'])->group(function () {
        Route::get('/create', [NotulenController::class, 'create'])->name('notulen.create');
        Route::post('/store', [NotulenController::class, 'store'])->name('notulen.store');
    });

    // PDF & preview
    Route::get('/{id}/pdf', [NotulenController::class, 'exportPdf'])->name('notulen.pdf');
    Route::get('/{id}/preview', [NotulenController::class, 'previewPdf'])->name('notulen.preview');

    // Ekspor daftar & bulanan
    Route::get('/export/pdf', [NotulenController::class, 'exportListPdf'])->name('notulen.exportListPdf');
    Route::get('/export/excel', [NotulenController::class, 'exportBulananExcel'])->name('notulen.exportBulananExcel');

    // Statistik khusus notulen
    Route::get('/rekap', [NotulenController::class, 'rekap'])->name('notulen.rekap');
});

// Admin - Manajemen user & role
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/users/create', [UserController::class, 'create'])->name('user.create');
    Route::get('/users', [UserController::class, 'index'])->name('user.index');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');
});

// Modul Rapat - Jadwal, Jenis, Statistik
Route::prefix('rapat')->middleware(['auth'])->group(function () {
    Route::get('/jadwal', [RapatController::class, 'jadwal'])->name('rapat.jadwal');
    Route::get('/jenis', [RapatController::class, 'jenis'])->name('rapat.jenis');
    Route::get('/statistik', [RapatController::class, 'statistik'])->name('rapat.statistik');
});

// Halaman statis: Tentang, Kontak, Privasi
Route::view('/tentang', 'pages.tentang')->name('tentang');
Route::view('/kontak', 'pages.kontak')->name('kontak');
Route::view('/privasi', 'pages.privasi')->name('privasi');