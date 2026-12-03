<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    private const ESSAIS_MAX = 5;

    public function formulaire(): View
    {
        return view('auth.login');
    }

    public function connexion(Request $request): RedirectResponse
    {
        $identifiants = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'L\'adresse e-mail est obligatoire.',
            'email.email' => 'L\'adresse e-mail n\'est pas valide.',
            'password.required' => 'Le mot de passe est obligatoire.',
        ]);

        // anti « force brute » : essais limités par adresse e-mail et par poste
        $cle = Str::lower($identifiants['email']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($cle, self::ESSAIS_MAX)) {
            throw ValidationException::withMessages([
                'email' => 'Trop de tentatives. Réessayez dans '.RateLimiter::availableIn($cle).' secondes.',
            ]);
        }

        // la fonction n'est appelée que si le mot de passe est bon
        $desactive = false;
        $connecte = Auth::attemptWhen($identifiants, function (User $user) use (&$desactive): bool {
            $desactive = ! $user->actif;

            return $user->actif;
        });

        if (! $connecte) {
            RateLimiter::hit($cle);

            throw ValidationException::withMessages([
                'email' => $desactive
                    ? 'Ce compte est désactivé. Contactez le personnel du cybercafé.'
                    : 'Adresse e-mail ou mot de passe incorrect.',
            ]);
        }

        RateLimiter::clear($cle);
        // nouvel identifiant de session : évite le vol de session (« fixation »)
        $request->session()->regenerate();

        return redirect()->intended(route('accueil'));
    }

    public function deconnexion(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
