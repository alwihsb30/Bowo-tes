<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role)
    {
        // 1. Cek apakah pengguna sudah login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Cek apakah role pengguna sesuai
        if ($request->user()->role !== $role) {
            // Lempar Exception 403 agar ditangani secara aman oleh bootstrap/app.php (TANPA REDIRECT LOOP)
            throw new AccessDeniedHttpException('Akses ditolak.');
        }

        return $next($request);
    }
}