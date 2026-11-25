
<section class="form-card">
    <div class="mb-7 flex items-center gap-4">
        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#DDF3EC]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[#123D3A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 21a8 8 0 0 0-16 0"/>
                <circle cx="12" cy="8" r="4"/>
            </svg>
        </div>
        <div>
            <h2 class="text-xl font-bold text-[#123D3A]">Informations personnelles</h2>
            <p class="mt-1 text-sm text-gray-500">Gérez vos informations personnelles.</p>
        </div>
    </div>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="form-label">Nom complet</label>
            <input id="name" name="name" type="text"
                value="{{ old('name', $user->name) }}"
                class="form-input" required autofocus autocomplete="name">
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" class="form-label">Adresse e-mail</label>
            <input id="email" name="email" type="email"
                value="{{ old('email', $user->email) }}"
                class="form-input" required autocomplete="username">
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4">
                    <p class="text-sm font-medium text-amber-800">
                        Votre adresse e-mail n'est pas encore vérifiée.
                    </p>

                    <button form="send-verification"
                        class="mt-2 text-sm font-semibold text-[#168B78] hover:underline">
                        Renvoyer l'e-mail de vérification
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm font-semibold text-green-700">
                            Un nouveau lien de vérification a été envoyé.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-4 border-t border-gray-100 pt-5">
            <button type="submit" class="btn-primary">
                Enregistrer les modifications
                <span class="ml-1">→</span>
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-sm font-semibold text-green-600">
                    Modifications enregistrées !
                </p>
            @endif
        </div>
    </form>
</section>
