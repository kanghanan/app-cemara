<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\{
    LoginController, PasswordController
};
use App\Http\Controllers\{
    HomeController, DashboardController, ProfilController,
    PengaturanController, UserController, SeksiController,
    HalamanController, NotulenController, DokumentasiController,
    JadwalController, RapatController, StatistikController
};

// 🔐 Auth
Auth::routes();
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// 🔹 Halaman Awal
Route::get('/', fn() => Auth::check()
    ? redirect()->route('dashboard')
    : redirect()->route('login')
);

// 🔹 Dashboard & Home
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // 🔹 Profil & Pengaturan
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::post('/profil/photo', [ProfilController::class, 'updateFoto'])->name('profil.updateFoto');

    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan');
    Route::post('/pengaturan/update-preferensi', fn(Request $request) => response()->json([
        session(['fontSize' => $request->fontSize, 'theme' => $request->theme]),
        'status' => 'ok'
    ]))->name('pengaturan.updatePreferensi');

    Route::get('/password/change', [PasswordController::class, 'change'])->name('password.change');
    Route::post('/password/change', [PasswordController::class, 'update'])->name('password.change.update');

    // 🔹 Pengguna & Seksi
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });

    Route::resource('seksi', SeksiController::class)->except(['show']);
    Route::post('/seksi/{id}/restore', [SeksiController::class, 'restore'])->name('seksi.restore');

    // 🔹 Notulen
    Route::prefix('notulen')->group(function () {
        Route::get('/', [NotulenController::class, 'index'])->name('notulen.index');
        Route::get('/create', [NotulenController::class, 'create'])->name('notulen.create');
        Route::post('/', [NotulenController::class, 'store'])->name('notulen.store');
        Route::get('/{notulen}/edit', [NotulenController::class, 'edit'])->name('notulen.edit');
        Route::put('/{notulen}', [NotulenController::class, 'update'])->name('notulen.update');
        Route::delete('/{notulen}', [NotulenController::class, 'destroy'])->name('notulen.destroy');

        Route::post('/draft', [NotulenController::class, 'saveDraft'])->name('notulen.draft');
        Route::get('/rekap', [NotulenController::class, 'rekap'])->name('notulen.rekap');
        Route::get('/export/pdf', [NotulenController::class, 'exportListPdf'])->name('notulen.exportListPdf');
        Route::get('/export/excel', [NotulenController::class, 'exportBulananExcel'])->name('notulen.exportBulananExcel');
        Route::get('/{id}/pdf', [NotulenController::class, 'exportPdf'])->name('notulen.pdf');
        Route::get('/{id}/preview', [NotulenController::class, 'preview'])->name('notulen.preview-pdf');
        Route::get('/{id}/download', [NotulenController::class, 'download'])->name('notulen.download');
        Route::get('/validasi/{id}', [NotulenController::class, 'validasi'])->name('notulen.validasi');

        Route::delete('/dokumentasi/{dokumentasi}', [DokumentasiController::class, 'destroy'])->name('dokumentasi.destroy');
    });

    // 🔹 Rapat
    Route::prefix('rapat')->name('rapat.')->group(function () {
        Route::resource('jadwal', JadwalController::class)->names([
            'index'   => 'jadwal.index',
            'create'  => 'jadwal.create',
            'store'   => 'jadwal.store',
            'edit'    => 'jadwal.edit',
            'update'  => 'jadwal.update',
            'destroy' => 'jadwal.destroy',
            'show'    => 'jadwal.show',
        ]);

        Route::get('/jenis', [RapatController::class, 'jenis'])->name('jenis');
        Route::get('/jenis/create', [RapatController::class, 'createJenis'])->name('jenis.create');
        Route::post('/jenis', [RapatController::class, 'storeJenis'])->name('jenis.store');
        Route::get('/jenis/{id}/edit', [RapatController::class, 'editJenis'])->name('jenis.edit');
        Route::put('/jenis/{id}', [RapatController::class, 'updateJenis'])->name('jenis.update');
        Route::delete('/jenis/{id}', [RapatController::class, 'destroyJenis'])->name('jenis.destroy');
        Route::post('/jenis/{id}/restore', [RapatController::class, 'restoreJenis'])->name('jenis.restore');

        Route::get('/statistik', [StatistikController::class, 'index'])->name('statistik');
    });
});

// 🔹 Halaman Publik
Route::get('/tentang', [HalamanController::class, 'tentang'])->name('tentang');
Route::get('/kontak', [HalamanController::class, 'kontak'])->name('kontak');
Route::get('/privasi', [HalamanController::class, 'privasi'])->name('privasi');
