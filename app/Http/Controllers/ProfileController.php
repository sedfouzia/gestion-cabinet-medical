<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    // afficher profil
    public function index()
    {
        $user = Auth::user();
        return view('profile.index', compact('user'));
    }

    // update profil
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required',
            'email' => 'required|email'
        ]);

        $user->update($request->only('name', 'email'));

        return back()->with('success', 'Profil mis à jour');
    }
}