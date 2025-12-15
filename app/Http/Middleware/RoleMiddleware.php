<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

    class RoleMiddleware
    {
        public function handle(Request $request, Closure $next, ...$roles)
        {
            // Kalau user belum login
            if (!$request->user()) {
                return redirect('/login');
            }

            // Cek apakah role user cocok
            if (!in_array($request->user()->role, $roles)) {
                abort(403, 'Anda tidak memiliki akses ke halaman ini.');
            }

            return $next($request);
        }
    }
