<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! $request->user() || $request->user()->role !== $role) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        if ($request->user()->status === 'blocked') {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Akun Anda telah di-blokir oleh Admin.');
        }

        return $next($request);
    }
}