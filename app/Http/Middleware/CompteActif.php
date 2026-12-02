<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CompteActif
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->statut_compte !== 'actif') {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors([
                    'email' => $user->statut_compte === 'bloque'
                        ? 'Votre compte est bloqué. Veuillez contacter l’administration.'
                        : 'Votre compte est en attente d’activation par l’administration.',
                ]);
        }

        return $next($request);
    }
}
