<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Tolak kalau belum login atau rolenya tidak cocok
        if ($request->user()?->role !== $role) {
           abort(403, 'Login: ' . $request->user()?->email . ' | role: ' . $request->user()?->role . ' | butuh: ' . $role);;
        }

        return $next($request);
    }
}