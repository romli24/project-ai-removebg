<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        // ambil role user dari relasi
        $userRole = strtolower(trim(Auth::user()->role->nama_role));

        // samakan semua role middleware jadi lowercase
        $roles = array_map(fn($r) => strtolower(trim($r)), $roles);

        if (!in_array($userRole, $roles)) {
            abort(403, 'Anda tidak memiliki akses');
        }

        return $next($request);
    }
}

