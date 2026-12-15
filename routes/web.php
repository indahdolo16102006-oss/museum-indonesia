<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KoleksiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardController;

// MENAMPILKAN FOTO KOLEKSI DARI STORAGE
Route::get('/storage/{path}', function ($path) {
    abort_unless(str_starts_with($path, 'koleksi/'), 404);
    abort_if(str_contains($path, '..'), 404);

    $file = storage_path('app/public/' . $path);

    abort_unless(is_file($file), 404);

    return response()->file($file);
})->where('path', '.*');

// HALAMAN PUBLIK
Route::get('/', [KoleksiController::class, 'index'])
    ->name('koleksi.index');

Route::get('/koleksi/{koleksi}', [KoleksiController::class, 'show'])
    ->name('koleksi.show');

// LOGIN DAN LOGOUT
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// HALAMAN ADMIN
Route::middleware('auth')->group(function () {

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/admin/koleksi', [KoleksiController::class, 'adminIndex'])
        ->name('admin.koleksi.index');

    Route::get('/admin/koleksi/create', [KoleksiController::class, 'adminCreate'])
        ->name('admin.koleksi.create');

    Route::post('/admin/koleksi', [KoleksiController::class, 'store'])
        ->name('admin.koleksi.store');

    Route::get('/admin/koleksi/{id}/edit', [KoleksiController::class, 'adminEdit'])
        ->name('admin.koleksi.edit');

    Route::get('/admin/koleksi/{id}/hapus', [KoleksiController::class, 'adminHapus'])
        ->name('admin.koleksi.hapus');

    Route::get('/admin/koleksi/{id}', [KoleksiController::class, 'adminShow'])
        ->name('admin.koleksi.show');

    Route::put('/admin/koleksi/{id}', [KoleksiController::class, 'update'])
        ->name('admin.koleksi.update');

    Route::delete('/admin/koleksi/{id}', [KoleksiController::class, 'destroy'])
        ->name('admin.koleksi.destroy');

    Route::get('/laporan/pdf', [LaporanController::class, 'export'])
        ->name('laporan.pdf');
});
