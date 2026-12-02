<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;//koll 3andhom authorization chya3mlou login
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();//verifier si le user a depasser le nombre de tentative de login (5 tentatives)
        

        $user = User::where('email', $this->input('email'))->first();

        if (!$user) {
            RateLimiter::hit($this->throttleKey());
            //augmenter nombre t3 tentative de login de user li mawjoud fel base de donnée

            throw ValidationException::withMessages([
                'email' => 'Aucun compte ne correspond à cette adresse e-mail.',
            ]);
        }

        if (!Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {//Auth::attempt() method tchouf si l'email w le mot de passe li 3mlou login s7i7ine wla la
            RateLimiter::hit($this->throttleKey());
            throw ValidationException::withMessages([
                'password' => 'Le mot de passe est incorrect.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
        //mettre le compteur de tentative de login a 0 ba3d ma3mel login

        if ($user->statut_compte === 'en_attente') {
            Auth::logout();

            throw ValidationException::withMessages([
                'email' => 'Votre compte est en attente d’activation par l’administration.',
            ]);
        }

        if ($user->statut_compte === 'bloque') {
            Auth::logout();

            throw ValidationException::withMessages([
                'email' => 'Votre compte est bloqué. Veuillez contacter l’administration.',
            ]);
        }

        if ($user->statut_compte !== 'actif') {
            Auth::logout();

            throw ValidationException::withMessages([
                'email' => 'Votre compte ne peut pas accéder à la plateforme.',
            ]);
        }
    }

    public function ensureIsNotRateLimited(): void
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => 'Trop de tentatives de connexion. Réessayez dans ' . ceil($seconds / 60) . ' minute(s).',
        ]);
    }

    public function throttleKey(): string
    {
        return Str::transliterate(
            Str::lower($this->string('email')) . '|' . $this->ip()
        );
    }
}
