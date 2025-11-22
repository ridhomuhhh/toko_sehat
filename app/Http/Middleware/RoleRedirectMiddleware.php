<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- Import Auth
use Symfony\Component\HttpFoundation\Response;

class RoleRedirectMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan user sudah login sebelum kita cek role
        if (Auth::check()) {
            $role = Auth::user()->role;

            // Logika Pengalihan Halaman
            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if ($role === 'vendor') {
                return redirect()->route('vendor.dashboard');
            }

            if ($role === 'customer') {
                return redirect()->route('products.index');
            }
        }
        
        // Jika tidak ada role yang cocok (atau belum login), biarkan.
        return $next($request);
    }
}