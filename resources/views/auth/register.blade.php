
<x-guest-layout>
    <div class="mb-8">
        <div class="mb-5 flex items-center justify-between">
            <span class="text-sm font-bold uppercase tracking-wider text-[#168B78]">Rejoignez Wassalni</span>
            <span class="rounded-full bg-[#DDF3EC] px-3 py-1.5 text-xs font-bold text-[#168B78]">
                Étape {{ $step }}/5
            </span>
        </div>

        <h1 class="text-3xl font-extrabold text-[#123D3A]">Créer votre compte</h1>
        <p class="mt-2 text-sm text-gray-500">Quelques étapes simples pour commencer votre voyage.</p>

        <div class="mt-7 flex gap-2">
            @for ($i = 1; $i <= 5; $i++)
                <div class="h-1.5 flex-1 rounded-full {{ $i <= $step ? 'bg-[#168B78]' : 'bg-gray-200' }}"></div>
            @endfor
        </div>

        <div class="mt-3 flex justify-between text-xs text-gray-400">
            <span>Informations personnelles</span>
            <span>{{ $step * 20 }}%</span>
        </div>
    </div>

    @if ($step === 1)
        <form method="POST" action="{{ route('register.step1') }}" class="space-y-5">
            @csrf

            <div>
                <h2 class="text-lg font-bold text-[#123D3A]">Comment souhaitez-vous utiliser Wassalni ?</h2>
                <p class="mt-1 text-sm text-gray-500">Choisissez votre profil pour continuer.</p>
            </div>

            <label class="flex cursor-pointer items-center gap-4 rounded-2xl border border-gray-200 bg-white p-5 transition hover:border-[#168B78] hover:bg-[#F5FBF9]">
                <input type="radio" name="role" value="passager" class="h-5 w-5 accent-[#168B78]" required>
                <span class="flex-1">
                    <strong class="block text-[#123D3A]">Passager</strong>
                    <span class="mt-1 block text-sm text-gray-500">Je cherche des trajets et souhaite voyager.</span>
                </span>
            </label>

            <label class="flex cursor-pointer items-center gap-4 rounded-2xl border border-gray-200 bg-white p-5 transition hover:border-[#168B78] hover:bg-[#F5FBF9]">
                <input type="radio" name="role" value="conducteur" class="h-5 w-5 accent-[#168B78]" required>
                    <span class="flex-1">
                    <strong class="block text-[#123D3A]">Conducteur</strong>
                    <span class="mt-1 block text-sm text-gray-500">Je possède une voiture et je propose des trajets.</span>
                </span>
            </label>

            <x-input-error :messages="$errors->get('role')" class="mt-2" />

            <button type="submit" class="btn-primary w-full">
                Continuer <span class="ml-2">→</span>
            </button>
        </form>

    @elseif ($step === 2)
        <form method="POST" action="{{ route('register.step2.store') }}" class="space-y-5">
            @csrf

            <div>
                <h2 class="text-lg font-bold text-[#123D3A]">Parlons de vous</h2>
                <p class="mt-1 text-sm text-gray-500">Entrez votre nom et prénom.</p>
            </div>

            <div>
                <label for="name" class="form-label">Nom complet</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}"
                    class="form-input" placeholder="Ex : Ahmed Ben Ali" required autofocus>
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="flex items-center justify-between pt-3">
                <a href="{{ route('register') }}" class="btn-secondary">← Retour</a>
                <button type="submit" class="btn-primary">Continuer →</button>
            </div>
        </form>

    @elseif ($step === 3)
        <form method="POST" action="{{ route('register.step3.store') }}" class="space-y-5">
            @csrf

            <div>
                <h2 class="text-lg font-bold text-[#123D3A]">Vos coordonnées</h2>
                <p class="mt-1 text-sm text-gray-500">Ajoutez votre numéro de téléphone.</p>
            </div>

            <div>
                <label for="telephone" class="form-label">Numéro de téléphone</label>
                <input id="telephone" type="tel" name="telephone" value="{{ old('telephone') }}"
                    class="form-input" placeholder="Ex : 20 123 456" required autofocus>
                <x-input-error :messages="$errors->get('telephone')" class="mt-2" />
            </div>

            <div class="flex items-center justify-between pt-3">
                <a href="{{ route('register.step2') }}" class="btn-secondary">← Retour</a>
                <button type="submit" class="btn-primary">Continuer →</button>
            </div>
        </form>

    @elseif ($step === 4)
        <form method="POST" action="{{ route('register.step4.store') }}" class="space-y-5">
            @csrf

            <div>
                <h2 class="text-lg font-bold text-[#123D3A]">Sécurisez votre compte</h2>
                <p class="mt-1 text-sm text-gray-500">Choisissez vos identifiants de connexion.</p>
            </div>

            <div>
                <label for="email" class="form-label">Adresse e-mail</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                    class="form-input" placeholder="exemple@email.com" required autofocus>
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <label for="password" class="form-label">Mot de passe</label>
                <input id="password" type="password" name="password"
                    class="form-input" placeholder="Minimum 8 caractères" required>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                <input id="password_confirmation" type="password" name="password_confirmation"
                    class="form-input" placeholder="Retapez votre mot de passe" required>
            </div>

            <div class="flex items-center justify-between pt-3">
                <a href="{{ route('register.step3') }}" class="btn-secondary">← Retour</a>
                <button type="submit" class="btn-primary">Continuer →</button>
            </div>
        </form>

    @elseif ($step === 5)
        <div class="space-y-5">
            <div>
                <h2 class="text-lg font-bold text-[#123D3A]">Vérifiez vos informations</h2>
                <p class="mt-1 text-sm text-gray-500">Assurez-vous que toutes les informations sont correctes.</p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5">
                <div class="space-y-4 text-sm">
                    <div class="flex justify-between gap-3">
                        <span class="text-gray-500">Profil</span>
                        <strong class="text-[#123D3A]">{{ $data['role'] === 'passager' ? 'Passager' : 'Conducteur' }}</strong>
                    </div>
                    <div class="h-px bg-gray-100"></div>
                    <div class="flex justify-between gap-3">
                        <span class="text-gray-500">Nom complet</span>
                        <strong class="text-right text-[#123D3A]">{{ $data['name'] }}</strong>
                    </div>
                    <div class="h-px bg-gray-100"></div>
                    <div class="flex justify-between gap-3">
                        <span class="text-gray-500">Téléphone</span>
                        <strong class="text-[#123D3A]">{{ $data['telephone'] }}</strong>
                    </div>
                    <div class="h-px bg-gray-100"></div>
                    <div class="flex justify-between gap-3">
                        <span class="text-gray-500">E-mail</span>
                        <strong class="break-all text-right text-[#123D3A]">{{ $data['email'] }}</strong>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('register.store') }}" class="flex items-center justify-between pt-2">
                @csrf
                <a href="{{ route('register.step4') }}" class="btn-secondary">← Modifier</a>
                <button type="submit" class="btn-primary">Créer mon compte ✓</button>
            </form>
        </div>
    @endif

    <div class="mt-8 border-t border-gray-100 pt-6 text-center">
        <p class="text-sm text-gray-500">
            Vous avez déjà un compte ?
            <a href="{{ route('login') }}" class="font-bold text-[#168B78] hover:underline">Se connecter</a>
        </p>
    </div>
</x-guest-layout>
