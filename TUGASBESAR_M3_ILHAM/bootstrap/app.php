<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Belum masuk lalu buka Cek Pesanan: ke halaman masuk, lalu kembali ke halaman tadi.
        $middleware->redirectGuestsTo(fn () => route('masuk'));
        // Sudah masuk lalu buka /masuk atau /daftar: langsung ke Cek Pesanan.
        $middleware->redirectUsersTo(fn () => route('order.index'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
