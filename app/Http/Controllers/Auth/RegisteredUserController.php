<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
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

    public function storeStep1(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'in:passager,conducteur'],
        ]);

        session()->put('inscription.role', $validated['role']);

        return redirect()->route('register.step2');
    }

    public function storeStep2(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        session()->put('inscription.name', $validated['name']);

        return redirect()->route('register.step3');
    }

    public function storeStep3(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'telephone' => ['required', 'string', 'max:20'],
        ]);

        session()->put('inscription.telephone', $validated['telephone']);

        return redirect()->route('register.step4');
    }

    public function storeStep4(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        session()->put('inscription.email', $validated['email']);
        session()->put('inscription.password', Crypt::encryptString($validated['password']));

        return redirect()->route('register.step5');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = session('inscription', []);

        if (
            !isset($data['role'], $data['name'], $data['telephone'], $data['email'], $data['password'])
        ) {
            return redirect()->route('register')
                ->withErrors(['email' => 'Veuillez recommencer votre inscription.']);
        }

        if (User::where('email', $data['email'])->exists()) {
            return redirect()->route('register.step4')
                ->withErrors(['email' => 'Cette adresse e-mail est déjà utilisée.']);
        }

        $user = User::create([
            'name' => $data['name'],
            'telephone' => $data['telephone'],
            'role' => $data['role'],
            'email' => $data['email'],
            'password' => Crypt::decryptString($data['password']),
            'statut_compte' => 'en_attente',
        ]);

        session()->forget('inscription');

        event(new Registered($user));

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('verification.notice')
            ->with('status', 'Inscription réussie ! Consultez votre adresse e-mail pour confirmer votre compte.');
    }
}
