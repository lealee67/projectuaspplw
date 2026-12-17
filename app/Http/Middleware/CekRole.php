<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $role = strtolower(trim((string) session('user_role')));
        $roles = array_map('strtolower', $roles);


            if ($role && in_array($role, $roles, true)) {
                return $next($request);
            }

            abort(403, 'Akses ditolak.');
        }
}
