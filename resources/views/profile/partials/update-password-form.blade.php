
<section class="form-card">
    <div class="mb-7 flex items-center gap-4">
        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#DDF3EC]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[#123D3A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                <rect x="4" y="10" width="16" height="11" rx="2"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 0 1 8 0v3"/>
                <circle cx="12" cy="15.5" r="1"/>
                <path stroke-linecap="round" d="M12 16.5v2"/>
            </svg>
        </div>
        <div>
            <h2 class="text-xl font-bold text-[#123D3A]">Sécurité du compte</h2>
            <p class="mt-1 text-sm text-gray-500">Modifiez votre mot de passe pour protéger votre compte.</p>
        </div>
    </div>

    <form method="post" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="form-label">Mot de passe actuel</label>
            <input id="update_password_current_password" name="current_password"
                type="password" class="form-input" autocomplete="current-password">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password" class="form-label">Nouveau mot de passe</label>
            <input id="update_password_password" name="password"
                type="password" class="form-input" autocomplete="new-password">
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="form-label">Confirmer le nouveau mot de passe</label>
            <input id="update_password_password_confirmation" name="password_confirmation"
                type="password" class="form-input" autocomplete="new-password">
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex flex-wrap items-center gap-4 border-t border-gray-100 pt-5">
            <button type="submit" class="btn-primary">
                Mettre à jour le mot de passe →
            </button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-sm font-semibold text-green-600">
                    Mot de passe modifié !
                </p>
            @endif
        </div>
    </form>
</section>
