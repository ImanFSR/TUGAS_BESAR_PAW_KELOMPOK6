<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Fitur 2 peran
 * Pemakaian di route: ->middleware('role:owner') atau ->middleware('role:owner,staf')
 */
class RoleMiddleware
{
    // dijalankan setiap ada request ke route yang memakai middleware 'role'
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! $user->is_active || ! in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        return $next($request);
    }
}
