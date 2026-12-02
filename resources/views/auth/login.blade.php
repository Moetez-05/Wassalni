
<x-guest-layout>
    <header class="mb-8 text-center">
        <div class="mx-auto mb-5 flex h-14 w-14 items-center justify-center rounded-2xl border border-[#D8ECE6] bg-[#F0F8F5]">
            <svg class="h-7 w-7 text-[#168B78]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 10V7a5 5 0 0110 0v3m-11 0h12a2 2 0 012 2v7a2 2 0 01-2 2H6a2 2 0 01-2-2v-7a2 2 0 012-2z"/>
                <circle cx="12" cy="15" r="1"/>
                <path stroke-linecap="round" d="M12 16v1"/>
            </svg>
        </div>

        <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#168B78]">Espace personnel</span>
        <h1 class="mt-3 text-2xl font-extrabold tracking-tight text-[#123D3A] sm:text-3xl">Bon retour !</h1>
        <p class="mt-2 text-sm leading-6 text-gray-500">Connectez-vous à votre compte pour continuer.</p>
    </header>

    @if (session('success'))
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800" role="status">
            <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if (session('status'))
        <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700" role="status">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="mb-2 block text-sm font-semibold text-[#123D3A]">Adresse e-mail</label>
            <div class="relative">
                <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
                </svg>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="w-full rounded-xl border border-gray-200 bg-gray-50 py-3.5 pl-12 pr-4 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-[#168B78] focus:bg-white focus:ring-4 focus:ring-[#168B78]/10 @error('email') border-red-400 @enderror"
                    placeholder="exemple@email.com"
                    required
                    autofocus
                    autocomplete="username"
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                >
            </div>
            @error('email')
                <p id="email-error" class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="mb-2 flex items-center justify-between">
                <label for="password" class="text-sm font-semibold text-[#123D3A]">Mot de passe</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#168B78] transition hover:text-[#116F60]">
                        Mot de passe oublié ?
                    </a>
                @endif
            </div>

            <div class="relative">
                <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 018 0v3m-4 5v2"/>
                </svg>
                <input
                    id="password"
                    type="password"
                    name="password"
                    class="w-full rounded-xl border border-gray-200 bg-gray-50 py-3.5 pl-12 pr-12 text-sm text-gray-800 outline-none transition focus:border-[#168B78] focus:bg-white focus:ring-4 focus:ring-[#168B78]/10 @error('password') border-red-400 @enderror"
                    placeholder="Votre mot de passe"
                    required
                    autocomplete="current-password"
                    @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                >
                <button
                    type="button"
                    onclick="const input = document.getElementById('password'); const visible = input.type === 'password'; input.type = visible ? 'text' : 'password'; this.setAttribute('aria-label', visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe'); this.setAttribute('aria-pressed', visible);"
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
            @error('password')
                <p id="password-error" class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <label for="remember" class="flex cursor-pointer items-center gap-2.5 text-sm text-gray-600">
            <input
                id="remember"
                type="checkbox"
                name="remember"
                class="h-4 w-4 rounded border-gray-300 text-[#168B78] focus:ring-[#168B78]"
                @checked(old('remember'))
            >
            Se souvenir de moi
        </label>

        <button type="submit" class="flex w-full items-center justify-center rounded-xl bg-[#123D3A] px-5 py-3.5 text-sm font-bold text-white shadow-md shadow-[#123D3A]/10 transition hover:-translate-y-0.5 hover:bg-[#168B78] focus:outline-none focus:ring-4 focus:ring-[#168B78]/20">
            Se connecter
            <svg class="ml-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/>
            </svg>
        </button>
    </form>

    <p class="mt-7 border-t border-gray-100 pt-6 text-center text-sm text-gray-600">
        Vous n'avez pas encore de compte ?
        <a href="{{ route('register') }}" class="font-bold text-[#168B78] transition hover:text-[#116F60] hover:underline">
            Créer un compte
        </a>
    </p>
</x-guest-layout>
