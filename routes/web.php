<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\PenghuniController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Middleware\PermissionMiddleware;

/*
| RBAC: middleware permission (spatie) dipasang langsung dengan nama class
| agar berjalan di Laravel 10 maupun 11 tanpa edit Kernel / bootstrap/app.php.
| Pemakaian: $can('paket.view')  =>  "permission:paket.view"
*/
$can = fn (string $permission) => PermissionMiddleware::class . ':' . $permission;

// ---------- Tamu ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
});

// ---------- Wajib login ----------
Route::middleware('auth')->group(function () use ($can) {

    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil (semua role)
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

    // ----- Penghuni (Admin) -----
    Route::resource('penghuni', PenghuniController::class)->only(['index'])->middleware($can('penghuni.view'));
    Route::resource('penghuni', PenghuniController::class)->only(['create', 'store'])->middleware($can('penghuni.create'));
    Route::resource('penghuni', PenghuniController::class)->only(['edit', 'update'])->middleware($can('penghuni.edit'));
    Route::resource('penghuni', PenghuniController::class)->only(['destroy'])->middleware($can('penghuni.delete'));

    // ----- Paket -----
    Route::get('paket', [PaketController::class, 'index'])->name('paket.index')->middleware($can('paket.view'));
    Route::get('paket/create', [PaketController::class, 'create'])->name('paket.create')->middleware($can('paket.create'));
    Route::post('paket', [PaketController::class, 'store'])->name('paket.store')->middleware($can('paket.create'));
    Route::get('paket/{paket}', [PaketController::class, 'show'])->name('paket.show')->middleware($can('paket.view'));
    Route::patch('paket/{paket}/ambil', [PaketController::class, 'ambil'])->name('paket.ambil')->middleware($can('paket.ambil'));
    Route::delete('paket/{paket}', [PaketController::class, 'destroy'])->name('paket.destroy')->middleware($can('paket.delete'));

    // ----- Laporan -----
    Route::get('laporan', fn () => redirect()->route('laporan.show', 'belum'))->name('laporan.index')->middleware($can('laporan.view'));
    Route::get('laporan/{jenis}', [LaporanController::class, 'show'])->name('laporan.show')
        ->where('jenis', 'belum|sudah|rekap')->middleware($can('laporan.view'));
    Route::get('laporan/{jenis}/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak')
        ->where('jenis', 'belum|sudah|rekap')->middleware($can('laporan.export'));
    Route::get('laporan/{jenis}/export/{format}', [LaporanController::class, 'export'])->name('laporan.export')
        ->where(['jenis' => 'belum|sudah|rekap', 'format' => 'pdf|excel'])->middleware($can('laporan.export'));

    // ----- User (Pengelola) -----
    Route::resource('users', UserController::class)->only(['index'])->middleware($can('user.view'));
    Route::resource('users', UserController::class)->only(['create', 'store'])->middleware($can('user.create'));
    Route::resource('users', UserController::class)->only(['edit', 'update'])->middleware($can('user.edit'));
    Route::resource('users', UserController::class)->only(['destroy'])->middleware($can('user.delete'));

    // ----- Role & Permission (Pengelola) -----
    Route::resource('roles', RoleController::class)->only(['index'])->middleware($can('role.view'));
    Route::resource('roles', RoleController::class)->only(['create', 'store', 'edit', 'update', 'destroy'])->middleware($can('role.manage'));

    // ----- Pengaturan (Pengelola) -----
    Route::get('pengaturan', [SettingController::class, 'edit'])->name('pengaturan.edit')->middleware($can('setting.manage'));
    Route::put('pengaturan', [SettingController::class, 'update'])->name('pengaturan.update')->middleware($can('setting.manage'));
});
