<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$role): Response
    {
        if (!Auth::check()) {
            return redirect()->route('/');
        }

        $user = Auth::user();

        // Ambil role sebagai string
        $roleUser = is_array($user->role) ? ($user->role[0] ?? null) : $user->role;

        // Jika role null → langsung tolak
        if (!$roleUser) {
            abort(403, 'Akses ditolak. Role tidak ditemukan.');
        }

        // if (strtolower($roleUser) !== strtolower($role[0] ?? '')) {
        //     abort(403, 'Akses ditolak.');
        // }

        return $next($request);
    }
}
