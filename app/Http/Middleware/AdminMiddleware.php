<?php

namespace App\Http\Middleware;

// Import class yang digunakan
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    // Memeriksa hak akses pengguna
    public function handle(Request $request, Closure $next): Response
    {
        // Memastikan pengguna sudah login dan memiliki role admin
        if(Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }

        // Menolak akses jika bukan admin
        abort(403, 'Forbidden');
    }
}