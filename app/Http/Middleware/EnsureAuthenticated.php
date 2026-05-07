<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class EnsureAuthenticated
{
    /**
     * Handle an incoming request.
     */
    public function handle($request, Closure $next)
    {
        if (!Auth::check()) {
            // Rediriger vers la page de login si non authentifié
            return redirect()->route('login')
                ->withErrors(['auth' => 'Vous devez être connecté pour accéder à cette page.']);
        }

        return $next($request);
    }
}
