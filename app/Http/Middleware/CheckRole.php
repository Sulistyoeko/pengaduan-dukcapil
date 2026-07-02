<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Batasi akses berdasarkan peran (role) pengguna.
     * Penggunaan pada rute: ->middleware('role:admin') atau 'role:petugas,admin'
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        $userRole = $user?->role instanceof \App\Enums\UserRole
            ? $user->role->value
            : $user?->role;

        if (! $user || ! in_array($userRole, $roles, true)) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        return $next($request);
    }
}
