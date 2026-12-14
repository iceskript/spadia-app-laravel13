<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  array<string>  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(403, 'Akses ditolak. Harap login terlebih dahulu.');
        }

        if (! in_array($user->role->value, $roles, true)) {
            abort(403, 'Akses ditolak. Role Anda tidak diizinkan untuk halaman ini.');
        }

        return $next($request);
    }
}