<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class VerifierActif
{
    /**
     * Si le compte a été désactivé par l'administrateur, on déconnecte la personne.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // "=== false" : seuls les comptes explicitement désactivés sont bloqués
        if ($user && $user->est_actif === false) {
            Auth::guard('web')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => "Votre compte a été désactivé. Contactez l'administrateur."]);
        }

        return $next($request);
    }
}
