<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // =====================================================
        // REDIRECT USER YANG BELUM LOGIN
        // =====================================================

        $middleware->redirectGuestsTo(function (Request $request) {

            // Jika mengakses area admin
            if ($request->is('panel') || $request->is('panel/*')) {
                return route('loginadmin');
            }

            // Selain area admin
            return route('login');
        });


    // =====================================================
    // REDIRECT USER YANG SUDAH LOGIN
    // =====================================================

    $middleware->redirectUsersTo(function (Request $request) {

        // Jika ADMIN sedang login
        if (Auth::guard('user')->check()) {
            return route('panel.dashboardadmin');
        }

        // Jika KARYAWAN sedang login
        if (Auth::guard('karyawan')->check()) {
            return url('/dashboard');
        }

        // Jika tidak ada yang login
        return url('/panel');
    });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
