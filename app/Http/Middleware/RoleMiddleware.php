<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        if (!auth()->check()) {
            abort(403, 'ANDA HARUS LOGIN TERLEBIH DAHULU');
        }

        $userRole = auth()->user()->role;
        
        // Only allow admin and siswa roles
        if (!in_array($userRole, ['admin', 'siswa'])) {
            abort(403, 'ROLE TIDAK VALID');
        }

        if ($userRole !== $role) {
            abort(403, 'AKSES DITOLAK - HANYA ' . strtoupper($role) . ' YANG DAPAT MENGAKSES');
        }

        return $next($request);
    }
}
