<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsSuperAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login dan rolenya adalah super_admin
        if (Auth::check() && Auth::user()->role === 'super_admin') {
            return $next($request);
        }

        // Jika bukan super_admin, arahkan kembali ke dashboard admin biasa dengan pesan error
        return redirect()->route('admin.dashboard')->with('error', 'Akses ditolak! Halaman ini khusus Super Admin.');
    }
}