<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->user()) {
            return redirect()->route($request->is('perpus', 'perpus/*') ? 'perpus.login' : 'login');
        }

        abort_unless(in_array($request->user()->role, $roles, true), 403,
            'AKSES DITOLAK: Halaman ini khusus untuk role '.strtoupper(implode(', ', $roles)).'!');

        return $next($request);
    }
}
