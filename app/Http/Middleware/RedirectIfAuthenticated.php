<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Redirige l'utilisateur authentifié vers son dashboard selon son rôle.
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $role = Auth::guard($guard)->user()->role;

                return match($role) {
                    'admin'   => redirect()->route('admin.dashboard'),
                    'medecin' => redirect()->route('medecin.dashboard'),
                    'patient' => redirect()->route('patient.dashboard'),
                    default   => redirect('/'),
                };
            }
        }

        return $next($request);
    }
}
