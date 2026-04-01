<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            return match (Auth::user()->role) {
                'admin'    => redirect()->route('admin.dashboard'),
                'petugas'  => redirect()->route('petugas.dashboard'),
                'peminjam' => redirect()->route('peminjam.dashboard'),
                default    => redirect('/'),
            };
        }

        return $next($request);
    }
}
