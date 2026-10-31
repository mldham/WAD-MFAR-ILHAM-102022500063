<?php

use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/order');

Route::get('/order', [OrderController::class, 'create'])->name('order.create');
Route::post('/order', [OrderController::class, 'store'])->name('order.store');

// Akun pelanggan. Percobaan masuk dan daftar dibatasi 6 kali per menit per alamat IP.
Route::middleware('guest:pelanggan')->group(function () {
    Route::get('/masuk', [AuthController::class, 'formMasuk'])->name('masuk');
    Route::post('/masuk', [AuthController::class, 'masuk'])->middleware('throttle:6,1')->name('masuk.proses');
    Route::get('/daftar', [AuthController::class, 'formDaftar'])->name('daftar');
    Route::post('/daftar', [AuthController::class, 'daftar'])->middleware('throttle:6,1')->name('daftar.proses');
});

Route::middleware('auth:pelanggan')->group(function () {
    Route::post('/keluar', [AuthController::class, 'keluar'])->name('keluar');
    Route::get('/data-order', [OrderController::class, 'index'])->name('order.index');
});

// Halaman admin belum dilindungi login, sama seperti adminOrder.php sebelumnya.
// Lindungi sebelum dipakai sungguhan, lihat MIGRASI.md.
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/order', [AdminOrderController::class, 'index'])->name('order.index');
    Route::put('/order/{pesanan}', [AdminOrderController::class, 'update'])->name('order.update');
    Route::delete('/order/{pesanan}', [AdminOrderController::class, 'destroy'])->name('order.destroy');
});
