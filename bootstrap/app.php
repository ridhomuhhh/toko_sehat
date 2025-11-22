<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
// 1. Pastikan import class Middleware Anda di sini
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsVendor;
use App\Http\Middleware\RoleRedirectMiddleware; // <-- TAMBAHKAN INI

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'is_admin' => IsAdmin::class,
            'is_vendor' => IsVendor::class,
            'role_redirect' => RoleRedirectMiddleware::class, // <-- TAMBAHKAN INI
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();