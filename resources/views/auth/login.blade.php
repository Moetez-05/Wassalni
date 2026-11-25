
<x-guest-layout>
    <div class="mb-8">
        <span class="text-sm font-bold uppercase tracking-wider text-[#168B78]">Bienvenue sur Wassalni</span>
        <h1 class="mt-3 text-3xl font-extrabold text-[#123D3A]">Bon retour !</h1>
        <p class="mt-2 text-sm text-gray-500">Connectez-vous pour continuer votre expérience.</p>
    </div>

    @if (session('status'))
        <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="form-label">Adresse e-mail</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="form-input"
                placeholder="exemple@email.com"
                required
                autofocus
                autocomplete="username"
            >
            @error('email')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="mb-2 flex items-center justify-between">
                <label for="password" class="form-label mb-0">Mot de passe</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm font-semibold text-[#168B78] hover:text-[#116F60]">
                        Mot de passe oublié ?
                    </a>
                @endif
            </div>

            <input
                id="password"
                type="password"
                name="password"
                class="form-input"
                placeholder="Votre mot de passe"
                required
                autocomplete="current-password"
            >
            @error('password')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <label for="remember" class="flex cursor-pointer items-center gap-2 text-sm text-gray-600">
            <input
                id="remember"
                type="checkbox"
                name="remember"
                class="h-4 w-4 rounded border-gray-300 text-[#168B78] focus:ring-[#168B78]"
            >
            Se souvenir de moi
        </label>

        <button type="submit" class="btn-primary w-full">
            Se connecter
            <span class="ml-2">→</span>
        </button>
    </form>

    <div class="my-7 flex items-center gap-4">
        <div class="h-px flex-1 bg-gray-200"></div>
        <span class="text-xs text-gray-400">OU</span>
        <div class="h-px flex-1 bg-gray-200"></div>
    </div>

    <p class="text-center text-sm text-gray-600">
        Vous n'avez pas encore de compte ?
        <a href="{{ route('register') }}" class="font-bold text-[#168B78] hover:underline">
            Créer un compte
        </a>
    </p>
</x-guest-layout>
