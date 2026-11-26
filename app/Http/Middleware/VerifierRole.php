<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifierRole
{
    /**
     * Vérifie que l'utilisateur connecté a un des rôles autorisés.
     * Exemple d'utilisation : 'role:admin' ou 'role:agent,admin'
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Pas connecté, ou rôle pas dans la liste → accès refusé
        if (! $request->user() || ! in_array($request->user()->role, $roles)) {
            abort(403);
        }

        // Bon rôle → on laisse passer vers la page
        return $next($request);
    }
}
