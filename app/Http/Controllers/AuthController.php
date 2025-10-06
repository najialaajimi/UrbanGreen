<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use App\Models\Citoyen;
use App\Models\Association;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Validation simplifiée pour debug
        $request->validate([
            'nom' => 'required',
            'email' => 'required|email|unique:utilisateurs',
            'password' => 'required|min:6|confirmed',
            'telephone' => 'required',
            'type' => 'required|in:citoyen,association',
        ]);

        // Création utilisateur de base
        $utilisateur = Utilisateur::create([
            'nom' => $request->nom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'password' => Hash::make($request->password),
            'type' => $request->type,
        ]);

        // Création du profil spécifique
        if ($request->type === 'citoyen') {
            Citoyen::create([
                'utilisateur_id' => $utilisateur->id,
                'adresse' => $request->adresse ?? 'Non spécifié',
                'quartier' => $request->quartier ?? 'Non spécifié',
            ]);
        } else {
            Association::create([
                'utilisateur_id' => $utilisateur->id,
                'numero_siret' => $request->numero_siret ?? '00000000000000',
                'domaine' => $request->domaine ?? 'Environnement',
                'date_creation' => $request->date_creation ?? now(),
            ]);
        }

        Auth::login($utilisateur);

        return redirect('/dashboard')->with('success', 'Compte créé avec succès!');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Les identifiants ne correspondent pas.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}