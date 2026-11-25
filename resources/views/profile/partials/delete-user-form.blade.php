
<section class="rounded-2xl border border-red-100 bg-white p-6 shadow-sm">
    <div class="mb-6 flex items-center gap-4">
        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3 2.8 19a1.5 1.5 0 0 0 1.3 2.2h15.8a1.5 1.5 0 0 0 1.3-2.2L12 3Z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4"/>
                <circle cx="12" cy="17" r=".7" fill="currentColor" stroke="none"/>
            </svg>
        </div>
        <div>
            <h2 class="text-xl font-bold text-red-700">Supprimer mon compte</h2>
            <p class="mt-1 text-sm text-gray-500">Cette action est définitive.</p>
        </div>
    </div>

    <p class="mb-6 text-sm leading-6 text-gray-600">
        La suppression de votre compte entraînera la suppression définitive de vos données.
        Assurez-vous de vouloir continuer avant de confirmer.
    </p>

    <button type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="btn-danger">
        Supprimer mon compte
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-red-50">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3 2.8 19a1.5 1.5 0 0 0 1.3 2.2h15.8a1.5 1.5 0 0 0 1.3-2.2L12 3Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4"/>
                    <circle cx="12" cy="17" r=".7" fill="currentColor" stroke="none"/>
                </svg>
            </div>

            <h2 class="text-xl font-bold text-[#123D3A]">
                Confirmer la suppression ?
            </h2>

            <p class="mt-3 text-sm leading-6 text-gray-500">
                Cette action est irréversible. Entrez votre mot de passe pour confirmer la suppression de votre compte.
            </p>

            <div class="mt-6">
                <label for="password" class="form-label">Mot de passe</label>
                <input id="password" name="password" type="password"
                    class="form-input" placeholder="Votre mot de passe">
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-7 flex flex-wrap justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close')"
                    class="btn-secondary">
                    Annuler
                </button>

                <button type="submit" class="btn-danger">
                    Confirmer la suppression
                </button>
            </div>
        </form>
    </x-modal>
</section>
