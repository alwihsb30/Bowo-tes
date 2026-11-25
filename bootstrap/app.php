<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // 1. Tangani Error 419 (Page Expired / CSRF Token Mismatch)
        $exceptions->render(function (TokenMismatchException $e, Request $request) {
            Auth::logout();
            
            try {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            } catch (\Exception $ex) {
                // Abaikan jika sesi memang sudah hangus
            }

            return redirect()->route('login')->with('warning', 'Sesi halaman telah kadaluarsa. Silakan login kembali.');
        });

        // 2. Tangani Error 403 (Forbidden / Akses Ditolak) - SOLUSI UNTUK MEMUTUS REDIRECT LOOP
        $exceptions->render(function (AccessDeniedHttpException $e, Request $request) {
            if (Auth::check()) {
                $user = Auth::user();
                // Arahkan dengan tegas ke dashboard milik role masing-masing
                if ($user->role === 'admin') {
                    return redirect()->route('admin.dashboard')->with('warning', 'Akses ditolak. Anda tidak memiliki izin membuka halaman Nasabah.');
                }
                return redirect()->route('user.dashboard')->with('warning', 'Akses ditolak. Anda tidak memiliki izin membuka halaman Admin.');
            }

            return redirect()->route('login')->with('warning', 'Silakan login terlebih dahulu.');
        });
    })
    ->create();