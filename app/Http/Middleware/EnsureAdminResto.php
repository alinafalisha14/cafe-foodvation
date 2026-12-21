<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminResto
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $isApiRequest = $request->expectsJson() || $request->is('api/*');

        if (! $user){
            if ($isApiRequest) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }
            return redirect()->route('login');
        }

        $role = strtolower(trim((string) $user->role));

        if ($role !== 'admin_resto') {
            if ($isApiRequest) {
                return response()->json([
                    'message' => 'Hanya admin restoran yang boleh mengakses endpoint ini.',
                ], 403);
            }

            abort(403, 'Hanya admin restoran yang boleh mengakses halaman ini.');
        }

        return $next($request);
    }
}
