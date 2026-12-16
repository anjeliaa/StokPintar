<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// Otorisasi sisi server: tolak pengguna yang perannya tidak sesuai.
class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role)
    {
        abort_unless($request->user()?->role === $role, 403, 'Anda tidak punya akses.');

        return $next($request);
    }
}
