<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminIdleTimeout
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $maxIdleSeconds = 4320 * 60; // 3 hari
            $lastActivity = session('last_activity');

            if ($lastActivity && (time() - $lastActivity) > $maxIdleSeconds) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->with('error', 'Sesi Anda telah berakhir karena tidak ada aktivitas selama 3 hari.');
            }

            session(['last_activity' => time()]);
        }

        return $next($request);
    }
}