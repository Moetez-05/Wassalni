
<script>
    function togglePassword(id, button) {
        const input = document.getElementById(id);
        const visible = input.type === 'password';

        input.type = visible ? 'text' : 'password';
        button.setAttribute('aria-pressed', visible);
        button.setAttribute('aria-label', visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
    }
</script>

<x-guest-layout>
    <div class="mb-8">
        <div class="mb-5 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#168B78]">Wassalni</span>
                <p class="mt-1 text-sm font-medium text-gray-500">Créer votre compte</p>
            </div>

            <span class="rounded-full bg-[#E6F3F0] px-4 py-2 text-xs font-bold text-[#168B78]">
                Étape {{ $step }} / 5
            </span>
        </div>

        <h1 class="text-3xl font-extrabold tracking-tight text-[#123D3A]">
            @if ($step === 1)
                Bienvenue à bord !
            @elseif ($step === 2)
                Parlons de vous
            @elseif ($step === 3)
                Vos coordonnées
            @elseif ($step === 4)
                Sécurisez votre compte
            @else
                Dernière vérification
            @endif
        </h1>

        <p class="mt-2 text-sm text-gray-500">
            @if ($step === 1)
                Choisissez comment vous souhaitez utiliser Wassalni.
            @elseif ($step === 2)
                Renseignez votre nom et prénom.
            @elseif ($step === 3)
                Ajoutez votre numéro de téléphone.
            @elseif ($step === 4)
                Définissez vos identifiants de connexion.
            @else
                Vérifiez vos informations avant de créer votre compte.
            @endif
        </p>

        <div class="mt-7 flex gap-2">
            @for ($i = 1; $i <= 5; $i++)
                <div class="h-1.5 flex-1 rounded-full transition {{ $i <= $step ? 'bg-[#168B78]' : 'bg-gray-200' }}"></div>
            @endfor
        </div>

        <div class="mt-3 flex justify-between text-xs text-gray-400">
            <span>Progression de l'inscription</span>
            <span class="font-semibold text-[#168B78]">{{ $step * 20 }} %</span>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert">
            <p class="font-semibold">Veuillez vérifier les informations saisies.</p>

            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ÉTAPE 1 : CHOIX DU RÔLE --}}
    @if ($step === 1)

        <form method="POST" action="{{ route('register.step1') }}" class="space-y-5">
            @csrf

            <div class="space-y-3">

                <label class="group flex cursor-pointer items-center gap-4 rounded-2xl border {{ $errors->has('role') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white' }} p-5 transition hover:border-[#168B78] hover:bg-[#F5FBF9] has-[:checked]:border-[#168B78] has-[:checked]:bg-[#F0F9F6]">

                    <input
                        type="radio"
                        name="role"
                        value="passager"
                        class="h-5 w-5 accent-[#168B78]"
                        {{ old('role', $data['role'] ?? '') === 'passager' ? 'checked' : '' }}
                        required
                    >

                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#E6F3F0] text-[#168B78]">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="8" r="3.5"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 20a7 7 0 0114 0"/>
                        </svg>
                    </span>

                    <span class="flex-1">
                        <strong class="block text-sm font-bold text-[#123D3A]">Passager</strong>
                        <span class="mt-1 block text-xs leading-5 text-gray-500">
                            Je cherche des trajets et souhaite voyager.
                        </span>
                    </span>
                </label>

                <label class="group flex cursor-pointer items-center gap-4 rounded-2xl border {{ $errors->has('role') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white' }} p-5 transition hover:border-[#168B78] hover:bg-[#F5FBF9] has-[:checked]:border-[#168B78] has-[:checked]:bg-[#F0F9F6]">

                    <input
                        type="radio"
                        name="role"
                        value="conducteur"
                        class="h-5 w-5 accent-[#168B78]"
                        {{ old('role', $data['role'] ?? '') === 'conducteur' ? 'checked' : '' }}
                        required
                    >

                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#E6F3F0] text-[#168B78]">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14l-1.5-7h-11L5 17zM7 10l1.5-4h7L17 10M7 17v2m10-2v2M7 13h.01M17 13h.01"/>
                        </svg>
                    </span>

                    <span class="flex-1">
                        <strong class="block text-sm font-bold text-[#123D3A]">Conducteur</strong>
                        <span class="mt-1 block text-xs leading-5 text-gray-500">
                            Je possède une voiture et je propose des trajets.
                        </span>
                    </span>
                </label>
            </div>

            <x-input-error :messages="$errors->get('role')" class="mt-2"/>

            <div class="flex justify-end pt-3">
                <button
                    type="submit"
                    class="flex w-full items-center justify-center rounded-xl bg-[#123D3A] px-5 py-3.5 text-sm font-bold text-white transition hover:bg-[#168B78]">

                    Continuer
                    <span class="ml-2">→</span>
                </button>
            </div>
        </form>

    {{-- ÉTAPE 2 : NOM --}}
    @elseif ($step === 2)

        <form method="POST" action="{{ route('register.step2.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="mb-2 block text-sm font-semibold text-[#123D3A]">
                    Nom complet
                </label>

                <div class="relative">
                    <svg class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="8" r="3.5"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 20a7 7 0 0114 0"/>
                    </svg>

                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name', $data['name'] ?? '') }}"
                        maxlength="255"
                        minlength="3"
                        autocomplete="name"
                        class="w-full rounded-xl border {{ $errors->has('name') ? 'border-red-500 bg-red-50' : 'border-gray-200 bg-gray-50' }} py-3.5 pl-12 pr-4 text-sm outline-none transition focus:border-[#168B78] focus:bg-white focus:ring-4 focus:ring-[#168B78]/10"
                        placeholder="Ex : Ahmed Ben Ali"
                        required
                        autofocus
                    >
                </div>

                <x-input-error :messages="$errors->get('name')" class="mt-2"/>
            </div>

            <div class="flex items-center justify-between gap-3 pt-3">
                <a href="{{ route('register') }}" class="rounded-xl border border-gray-200 px-5 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                    ← Retour
                </a>

                <button type="submit" class="flex-1 rounded-xl bg-[#123D3A] px-5 py-3.5 text-sm font-bold text-white transition hover:bg-[#168B78]">
                    Continuer →
                </button>
            </div>
        </form>

    {{-- ÉTAPE 3 : TÉLÉPHONE --}}
    @elseif ($step === 3)

        <form method="POST" action="{{ route('register.step3.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="telephone" class="mb-2 block text-sm font-semibold text-[#123D3A]">
                    Numéro de téléphone
                </label>

                <div class="relative">
                    <svg class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 5a2 2 0 012-2h2l2 5-2 1a14 14 0 007 7l1-2 5 2v2a2 2 0 01-2 2A16 16 0 014 5z"/>
                    </svg>

                    <input
                        id="telephone"
                        type="tel"
                        name="telephone"
                        value="{{ old('telephone', $data['telephone'] ?? '') }}"
                        maxlength="8"
                        minlength="8"
                        inputmode="numeric"
                        pattern="[2-57-9][0-9]{7}"
                        autocomplete="tel"
                        class="w-full rounded-xl border {{ $errors->has('telephone') ? 'border-red-500 bg-red-50' : 'border-gray-200 bg-gray-50' }} py-3.5 pl-12 pr-4 text-sm outline-none transition focus:border-[#168B78] focus:bg-white focus:ring-4 focus:ring-[#168B78]/10"
                        placeholder="Ex : 20123456"
                        required
                        autofocus
                    >
                </div>

                <p class="mt-2 text-xs text-gray-400">
                    Saisissez un numéro tunisien de 8 chiffres.
                </p>

                <x-input-error :messages="$errors->get('telephone')" class="mt-2"/>
            </div>

            <div class="flex items-center justify-between gap-3 pt-3">
                <a href="{{ route('register.step2') }}" class="rounded-xl border border-gray-200 px-5 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                    ← Retour
                </a>

                <button type="submit" class="flex-1 rounded-xl bg-[#123D3A] px-5 py-3.5 text-sm font-bold text-white transition hover:bg-[#168B78]">
                    Continuer →
                </button>
            </div>
        </form>

    {{-- ÉTAPE 4 : EMAIL ET MOT DE PASSE --}}
    @elseif ($step === 4)

        <form method="POST" action="{{ route('register.step4.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="mb-2 block text-sm font-semibold text-[#123D3A]">
                    Adresse e-mail
                </label>

                <div class="relative">
                    <svg class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6"/>
                    </svg>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', $data['email'] ?? '') }}"
                        maxlength="255"
                        autocomplete="email"
                        class="w-full rounded-xl border {{ $errors->has('email') ? 'border-red-500 bg-red-50' : 'border-gray-200 bg-gray-50' }} py-3.5 pl-12 pr-4 text-sm outline-none transition focus:border-[#168B78] focus:bg-white focus:ring-4 focus:ring-[#168B78]/10"
                        placeholder="exemple@email.com"
                        required
                        autofocus
                    >
                </div>

                <x-input-error :messages="$errors->get('email')" class="mt-2"/>
            </div>

            {{-- Mot de passe --}}
            <div>
                <label for="password" class="mb-2 block text-sm font-semibold text-[#123D3A]">
                    Mot de passe
                </label>

                <div class="relative">
                    <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <rect x="4" y="10" width="16" height="11" rx="2"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 018 0v3m-4 5v2"/>
                    </svg>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        minlength="8"
                        autocomplete="new-password"
                        class="w-full rounded-xl border {{ $errors->has('password') ? 'border-red-500 bg-red-50' : 'border-gray-200 bg-gray-50' }} py-3.5 pl-12 pr-12 text-sm text-gray-800 outline-none transition focus:border-[#168B78] focus:bg-white focus:ring-4 focus:ring-[#168B78]/10"
                        placeholder="Minimum 8 caractères"
                        required
                    >

                    <button
                        type="button"
                        onclick="togglePassword('password', this)"
                        class="absolute right-4 top-1/2 -translate-y-1/2 rounded p-1 text-gray-400 transition hover:text-[#168B78]"
                        aria-label="Afficher le mot de passe"
                        aria-controls="password"
                        aria-pressed="false"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>

                <p class="mt-2 text-xs text-gray-400">
                    Au moins 8 caractères, avec une lettre et un chiffre.
                </p>

                <x-input-error :messages="$errors->get('password')" class="mt-2"/>
            </div>

            {{-- Confirmation du mot de passe --}}
            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-[#123D3A]">
                    Confirmer le mot de passe
                </label>

                <div class="relative">
                    <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <rect x="4" y="10" width="16" height="11" rx="2"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 018 0v3m-4 5v2"/>
                    </svg>

                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        autocomplete="new-password"
                        class="w-full rounded-xl border border-gray-200 bg-gray-50 py-3.5 pl-12 pr-12 text-sm text-gray-800 outline-none transition focus:border-[#168B78] focus:bg-white focus:ring-4 focus:ring-[#168B78]/10"
                        placeholder="Retapez votre mot de passe"
                        required
                    >

                    <button
                        type="button"
                        onclick="togglePassword('password_confirmation', this)"
                        class="absolute right-4 top-1/2 -translate-y-1/2 rounded p-1 text-gray-400 transition hover:text-[#168B78]"
                        aria-label="Afficher la confirmation du mot de passe"
                        aria-controls="password_confirmation"
                        aria-pressed="false"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between gap-3 pt-3">
                <a href="{{ route('register.step3') }}" class="rounded-xl border border-gray-200 px-5 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                    ← Retour
                </a>

                <button type="submit" class="flex-1 rounded-xl bg-[#123D3A] px-5 py-3.5 text-sm font-bold text-white transition hover:bg-[#168B78]">
                    Continuer →
                </button>
            </div>
        </form>

    {{-- ÉTAPE 5 : RÉCAPITULATIF --}}
    @elseif ($step === 5)

        <div class="space-y-5">

            <div class="rounded-2xl border border-[#D8ECE6] bg-[#F5FBF9] p-4">
                <div class="flex items-center gap-3">

                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#DDF3EC] text-[#168B78]">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </span>

                    <div>
                        <p class="text-sm font-bold text-[#123D3A]">Presque terminé !</p>
                        <p class="mt-1 text-xs text-gray-500">
                            Vérifiez les informations de votre compte.
                        </p>
                    </div>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white">

                <div class="border-b border-gray-100 px-5 py-4">
                    <h2 class="text-sm font-bold text-[#123D3A]">
                        Récapitulatif du compte
                    </h2>
                </div>

                <div class="divide-y divide-gray-100 px-5">

                    <div class="flex items-center justify-between gap-4 py-4">
                        <span class="text-sm text-gray-500">Profil</span>

                        <span class="rounded-full bg-[#E6F3F0] px-3 py-1 text-xs font-bold text-[#168B78]">
                            {{ $data['role'] === 'passager' ? 'Passager' : 'Conducteur' }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between gap-4 py-4">
                        <span class="text-sm text-gray-500">Nom complet</span>

                        <strong class="text-right text-sm text-[#123D3A]">
                            {{ $data['name'] }}
                        </strong>
                    </div>

                    <div class="flex items-center justify-between gap-4 py-4">
                        <span class="text-sm text-gray-500">Téléphone</span>

                        <strong class="text-right text-sm text-[#123D3A]">
                            {{ $data['telephone'] }}
                        </strong>
                    </div>

                    <div class="flex items-start justify-between gap-4 py-4">
                        <span class="text-sm text-gray-500">E-mail</span>

                        <strong class="max-w-[65%] break-all text-right text-sm text-[#123D3A]">
                            {{ $data['email'] }}
                        </strong>
                    </div>

                </div>
            </div>

            <form method="POST" action="{{ route('register.store') }}" class="flex items-center justify-between gap-3 pt-2">
                @csrf

                <a href="{{ route('register.step4') }}" class="rounded-xl border border-gray-200 px-4 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                    ← Modifier
                </a>

                <button type="submit" class="flex-1 rounded-xl bg-[#123D3A] px-4 py-3.5 text-sm font-bold text-white transition hover:bg-[#168B78]">
                    Créer mon compte
                    <span class="ml-1">✓</span>
                </button>
            </form>

        </div>
    @endif

    <div class="mt-8 border-t border-gray-100 pt-6 text-center">
        <p class="text-sm text-gray-500">
            Vous avez déjà un compte ?

            <a href="{{ route('login') }}" class="font-bold text-[#168B78] transition hover:text-[#116F60] hover:underline">
                Se connecter
            </a>
        </p>
    </div>

</x-guest-layout>
