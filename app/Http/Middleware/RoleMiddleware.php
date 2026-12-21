<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {

        $user = $request->user();
        $isApiRequest = $request->expectsJson() || $request->is('api/*');

        if (!$user) {
            if ($isApiRequest) {
                return response()->json([
                    'message' => 'Unauthenticated.',
                ], 401);
            }
            return redirect()->route('login');
        }

        $userRole = strtolower(trim((string) $user->role));

        // samain nilai role route middleware dg db di hani
        $allowedRoles = array_map(
            static fn (string $role): string => strtolower(trim($role)),
            $roles
        );

        if ($userRole === '' || !in_array($userRole, $allowedRoles, true)) {
            if ($isApiRequest) {
                return response()->json([
                    'message' => 'Akses ditolak. Anda tidak memiliki izin untuk endpoint ini.',
                ], 403);
            }

            abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk halaman ini.');
        }

        return $next($request);
    }
}