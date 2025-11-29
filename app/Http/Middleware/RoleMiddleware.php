<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        // Jika tidak login atau role tidak sesuai
        if (! $user || ! in_array($user->role, $roles)) {
            abort(403, "Akses ditolak");
        }

        return $next($request);
    }
}