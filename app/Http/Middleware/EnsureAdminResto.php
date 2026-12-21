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

        if (! $user){
            return redirect()->route('login');
        }

        if ($user->role !== 'admin_resto'){
            abort(403, 'Hanya admin restoran yang boleh mengakses halaman ini.');
        }

        return $next($request);
    }
}
