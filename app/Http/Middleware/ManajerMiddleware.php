<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ManajerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user || $user->role !== 'manajer') {
            abort(403, 'Anda tidak memiliki akses ke halaman manajer.');
        }
        return $next($request);
    }
}
