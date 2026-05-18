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
        $middleware->alias([
            // 'dcu.check' => \App\Http\Middleware\DcuMiddleware::class,
            // 'auth.pegawai'  => \App\Http\Middleware\AuthPegawai::class,
            'check.admin' => \App\Http\Middleware\CheckAdmin::class,
            'check.pegawai' => \App\Http\Middleware\CheckPegawai::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
