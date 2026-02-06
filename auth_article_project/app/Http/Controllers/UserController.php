<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return redirect('/')->with('error', 'Utilisateur introuvable.');
        }

        if (!Hash::check($request->password, $user->password)) {
            return redirect('/')->with('error', 'Mot de passe incorrect.');
        }

        session(['user' => $user]);

        return redirect('/dashboard')->with('success', 'Connexion réussie !');
    }

    public function logout()
    {
        session()->forget('user');

        return redirect('/')->with('success', 'Déconnexion réussie.');
    }

    public function dashboard()
    {
        if (!session()->has('user')) {
            return redirect('/')->with('error', 'Vous devez être connecté.');
        }

        return view('dashboard');
    }
}
