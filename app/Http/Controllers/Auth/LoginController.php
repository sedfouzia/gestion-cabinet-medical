<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Afficher la page de connexion.
     * Si déjà connecté, rediriger selon le rôle.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }

        return view('auth.login');
    }

    /**
     * Traiter la connexion et rediriger selon le rôle.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email|max:100',
            'password' => 'required|string|min:6',
        ], [
            'email.required'    => "L'adresse e-mail est obligatoire.",
            'email.email'       => "L'adresse e-mail n'est pas valide.",
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min'      => 'Le mot de passe doit contenir au moins 6 caractères.',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $role = Auth::user()->role;

            return $this->redirectByRole($role)
                ->with('success', 'Bienvenue dans MediAdmin !');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors([
                'email' => 'Adresse e-mail ou mot de passe incorrect.',
            ]);
    }

    /**
     * Déconnexion.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Rediriger l'utilisateur selon son rôle.
     */
    private function redirectByRole(string $role)
    {
        return match($role) {
            'admin'   => redirect()->route('admin.dashboard'),
            'medecin' => redirect()->route('medecin.dashboard'),
            'patient' => redirect()->route('patient.dashboard'),
            default   => redirect('/'),
        };
    }
}
