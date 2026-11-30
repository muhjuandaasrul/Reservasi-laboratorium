<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = $request->user();

        if (! $user) {
            abort(401, 'Belum login.');
        }
        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki izin untuk aksi ini.');
        }
        return $next($request);
    }
}
