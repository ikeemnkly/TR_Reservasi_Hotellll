<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Pembatas akses berdasarkan kolom users.role.
     * Pemakaian: ->middleware('role:admin') atau 'role:admin,user'
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        abort_unless(in_array($user->role, $roles, true), 403, 'Anda tidak berhak mengakses halaman ini.');

        return $next($request);
    }
}
