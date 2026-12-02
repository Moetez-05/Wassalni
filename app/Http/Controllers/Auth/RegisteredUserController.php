<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return $this->showStep(1);
    }

    public function step2(): View
    {
        return $this->showStep(2);
    }

    public function step3(): View
    {
        return $this->showStep(3);
    }

    public function step4(): View
    {
        return $this->showStep(4);
    }

    public function step5(): View
    {
        return $this->showStep(5);
    }

    private function showStep(int $step): View|RedirectResponse
    {
        $data = session('inscription', []);

        $required = [
            2 => ['role'],
            3 => ['role', 'name'],
            4 => ['role', 'name', 'telephone'],
            5 => ['role', 'name', 'telephone', 'email', 'password'],
        ];

        if (isset($required[$step])) {
            foreach ($required[$step] as $field) {
                if (!isset($data[$field])) {
                    return redirect()->route('register');
                }
            }
        }

        return view('auth.register', compact('step', 'data'));
    }

    // Étape 1 : choix du rôle
    public function storeStep1(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['bail', 'required', 'in:passager,conducteur'],
        ], [
            'role.required' => 'Veuillez sélectionner votre rôle.',
            'role.in' => 'Le rôle sélectionné est invalide.',
        ]);

        session()->put('inscription.role', $validated['role']);

        return redirect()->route('register.step2');
    }

    // Étape 2 : nom complet
    public function storeStep2(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['bail', 'required', 'string', 'min:3', 'max:255'],
        ], [
            'name.required' => 'Veuillez saisir votre nom complet.',
            'name.string' => 'Le nom doit être du texte.',
            'name.min' => 'Le nom doit contenir au moins 3 caractères.',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères.',
        ]);

        session()->put('inscription.name', trim($validated['name']));

        return redirect()->route('register.step3');
    }

    // Étape 3 : numéro de téléphone
    public function storeStep3(Request $request): RedirectResponse
    {
        $request->merge([
            'telephone' => preg_replace('/\s+/', '', $request->telephone ?? ''),
        ]);

        $validated = $request->validate([
            'telephone' => [
                'bail',
                'required',
                'digits:8',
                'regex:/^[2-57-9][0-9]{7}$/',
            ],
        ], [
            'telephone.required' => 'Veuillez saisir votre numéro de téléphone.',
            'telephone.digits' => 'Le numéro de téléphone doit contenir exactement 8 chiffres.',
            'telephone.regex' => 'Veuillez saisir un numéro de téléphone tunisien valide.',
        ]);

        session()->put('inscription.telephone', $validated['telephone']);

        return redirect()->route('register.step4');
    }

    // Étape 4 : email et mot de passe
    public function storeStep4(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => strtolower(trim($request->email ?? '')),
        ]);

        $validated = $request->validate([
           'email' => [
                'bail',
                'required',
                'string',
                'lowercase',
                'email:rfc',
                'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9-]+(\.[a-zA-Z0-9-]+)+$/',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'bail',
                'required',
                'confirmed',
                Rules\Password::min(8)
                    ->letters()
                    ->numbers(),
            ],
        ], [
            'email.required' => 'Veuillez saisir votre adresse e-mail.',
            'email.string' => 'L’adresse e-mail doit être valide.',
            'email.email' => 'Veuillez saisir une adresse e-mail valide.',
            'email.max' => 'L’adresse e-mail ne doit pas dépasser 255 caractères.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
            'email.regex' => 'Veuillez saisir une adresse e-mail avec un nom de domaine complet (exemple : nom@gmail.com).',
            'password.required' => 'Veuillez saisir un mot de passe.',
            'password.confirmed' => 'Les deux mots de passe ne correspondent pas.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.letters' => 'Le mot de passe doit contenir au moins une lettre.',
            'password.numbers' => 'Le mot de passe doit contenir au moins un chiffre.',
        ]);

        session()->put('inscription.email', $validated['email']);
        session()->put('inscription.password', Crypt::encryptString($validated['password']));

        return redirect()->route('register.step5');
    }

    // Étape 5 : création du compte
    public function store(Request $request): RedirectResponse
    {
        $data = session('inscription', []);

        if (!isset(
            $data['role'],
            $data['name'],
            $data['telephone'],
            $data['email'],
            $data['password']
        )) {
            return redirect()->route('register')
                ->withErrors([
                    'email' => 'Votre session d’inscription a expiré. Veuillez recommencer.',
                ]);
        }

        $password = Crypt::decryptString($data['password']);

        $validator = Validator::make([
            'role' => $data['role'],
            'name' => $data['name'],
            'telephone' => $data['telephone'],
            'email' => $data['email'],
            'password' => $password,
        ], [
            'role' => ['required', 'in:passager,conducteur'],
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'telephone' => ['required', 'digits:8', 'regex:/^[2-57-9][0-9]{7}$/'],
           'email' => [
                    'bail',
                    'required',
                    'string',
                    'lowercase',
                    'email:rfc',
                    'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9-]+(\.[a-zA-Z0-9-]+)+$/',
                    'max:255',
                    'unique:users,email',],
            'password' => [
                'required',
                Rules\Password::min(8)->letters()->numbers(),
            ],
        ], [
            'role.required' => 'Le rôle est obligatoire.',
            'role.in' => 'Le rôle sélectionné est invalide.',
            'name.required' => 'Le nom est obligatoire.',
            'name.min' => 'Le nom doit contenir au moins 3 caractères.',
            'name.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'telephone.required' => 'Le téléphone est obligatoire.',
            'telephone.digits' => 'Le téléphone doit contenir exactement 8 chiffres.',
            'telephone.regex' => 'Le numéro de téléphone tunisien est invalide.',
            'email.required' => 'L’adresse e-mail est obligatoire.',
            'email.email' => 'L’adresse e-mail est invalide.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
            'email.regex' => 'Veuillez saisir une adresse e-mail avec un nom de domaine complet.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.letters' => 'Le mot de passe doit contenir au moins une lettre.',
            'password.numbers' => 'Le mot de passe doit contenir au moins un chiffre.',
        ]);

        if ($validator->fails()) {
            session()->forget('inscription');

            return redirect()->route('register')
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        User::create([
            'name' => $validated['name'],
            'telephone' => $validated['telephone'],
            'role' => $validated['role'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'statut_compte' => 'en_attente',
        ]);

        session()->forget('inscription');

        return redirect()->route('login')
            ->with('success', 'Inscription réussie ! Votre compte est en attente de validation par l’administrateur.');
    }
}
