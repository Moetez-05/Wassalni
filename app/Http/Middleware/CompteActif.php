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
            if (!$user->hasVerifiedEmail()) {
                return redirect()->route('verification.notice')
                    ->with('status', 'Veuillez confirmer votre adresse e-mail.');
            }

            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Votre compte n’est pas activé ou a été bloqué.',
                ]);
        }

        return $next($request);
    }
}
