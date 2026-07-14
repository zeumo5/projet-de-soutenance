<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Connexion et deconnexion des utilisateurs de StockFactPME.
 *
 * Le formulaire demande l'adresse (uti_email) et le mot de passe. La verification
 * passe par Auth::attempt, qui s'appuie sur le modele Utilisateur : recherche sur
 * uti_email et comparaison avec le mot de passe chiffre (getAuthPassword).
 */
class LoginController extends Controller
{
    /** Affiche le formulaire de connexion. */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /** Traite la soumission du formulaire de connexion. */
    public function login(Request $request)
    {
        $donnees = $request->validate([
            'uti_email'    => ['required', 'email'],
            'uti_mot_de_passe' => ['required', 'string'],
        ], [], [
            'uti_email'        => 'adresse e-mail',
            'uti_mot_de_passe' => 'mot de passe',
        ]);

        $identifiants = [
            'uti_email' => $donnees['uti_email'],
            'password'  => $donnees['uti_mot_de_passe'],
        ];

        // Pas d'option "se souvenir" : la table utilisateurs ne porte pas de
        // colonne remember_token, l'activer provoquerait une erreur SQL.
        if (Auth::attempt($identifiants)) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withInput($request->only('uti_email'))
            ->withErrors(['uti_email' => 'Adresse e-mail ou mot de passe incorrect.']);
    }

    /** Deconnecte l'utilisateur et invalide la session. */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
