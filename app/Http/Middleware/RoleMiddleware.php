<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $userRole = Auth::user()->role ?? null;

        if (strtolower($userRole) !== strtolower($role)) {
            // Jika role tidak sesuai, arahkan ke dashboard masing-masing
            if (strtolower($userRole) === 'admin') {
                return redirect()->route('admin2.dashboard');
            } elseif (strtolower($userRole) === 'pengguna') {
                return redirect()->route('pengguna.dashboard');
            }
            
            // Jika role tidak dikenal, logout dari semua guard dan kembalikan ke login
            Auth::guard('petugas')->logout();
            Auth::guard('pelapor')->logout();
            return redirect()->route('login')->with('error', 'Akses ditolak: Role tidak valid.');
        }

        return $next($request);
    }
}
