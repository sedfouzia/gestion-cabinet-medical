<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Vérifie que l'utilisateur connecté a le rôle requis.
     */
    public function handle(Request $request, Closure $next, string $role)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->role !== $role) {
            // Redirige vers le bon dashboard selon le vrai rôle
            return match(Auth::user()->role) {
                'admin'   => redirect()->route('admin.dashboard'),
                'medecin' => redirect()->route('medecin.dashboard'),
                'patient' => redirect()->route('patient.dashboard'),
                default   => redirect()->route('login'),
            };
        }

        return $next($request);
    }
}
