
<x-app-layout>
    <div class="min-h-screen bg-[#F7F9F8]">
        <div class="mx-auto max-w-6xl space-y-8 px-4 py-8 sm:px-6 lg:px-8">

            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="mb-3 flex items-center gap-2 text-xs font-medium text-gray-400">
                        <a href="{{ route('admin.utilisateurs.index') }}" class="transition hover:text-[#168B78]">Administration</a>
                        <span>/</span>
                        <a href="{{ route('admin.utilisateurs.index') }}" class="transition hover:text-[#168B78]">Utilisateurs</a>
                        <span>/</span>
                        <span class="text-[#168B78]">Détails</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#DDF3EC] text-[#168B78]">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0ZM4 20a8 8 0 0 1 16 0"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-extrabold tracking-tight text-[#123D3A] sm:text-3xl">Détails de l'utilisateur</h1>
                            <p class="mt-1 text-sm text-gray-500">Consultez les informations et gérez le compte utilisateur.</p>
                        </div>
                    </div>
                </div>

                <a href="{{ route('admin.utilisateurs.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#E7EEEB] bg-white px-5 py-3 text-sm font-semibold text-gray-600 shadow-sm transition hover:border-[#168B78] hover:text-[#168B78]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Retour à la liste
                </a>
            </div>

            @if (session('success'))
                <div class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>
                    <p class="font-medium">{{ session('success') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="mb-2 font-bold">Une erreur est survenue :</p>
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="overflow-hidden rounded-3xl border border-[#E7EEEB] bg-white shadow-sm">
                <div class="h-2 bg-gradient-to-r from-[#123D3A] via-[#168B78] to-[#8DDCC7]"></div>

                <div class="p-6 sm:p-8">
                    <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-5">
                            <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-3xl bg-[#DDF3EC] text-3xl font-extrabold text-[#168B78] ring-4 ring-[#F3FAF7]">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>

                            <div class="min-w-0">
                                <p class="mb-1 text-xs font-bold uppercase tracking-widest text-[#168B78]">Profil utilisateur</p>
                                <h2 class="truncate text-2xl font-extrabold text-[#123D3A]">{{ $user->name }}</h2>
                                <p class="mt-1 break-all text-sm text-gray-500">{{ $user->email }}</p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 sm:justify-end">
                            @if ($user->role === 'admin')
                                <span class="rounded-full bg-purple-50 px-4 py-2 text-xs font-bold text-purple-700">Administrateur</span>
                            @elseif ($user->role === 'conducteur')
                                <span class="rounded-full bg-blue-50 px-4 py-2 text-xs font-bold text-blue-700">Conducteur</span>
                            @else
                                <span class="rounded-full bg-[#DDF3EC] px-4 py-2 text-xs font-bold text-[#168B78]">Passager</span>
                            @endif

                            @if ($user->statut_compte === 'actif')
                                <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-xs font-bold text-emerald-700">
                                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                    Actif
                                </span>
                            @elseif ($user->statut_compte === 'bloque')
                                <span class="inline-flex items-center gap-2 rounded-full bg-red-50 px-4 py-2 text-xs font-bold text-red-700">
                                    <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                    Bloqué
                                </span>
                            @else
                                <span class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-4 py-2 text-xs font-bold text-amber-700">
                                    <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                                    En attente
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="mt-8 grid gap-4 border-t border-[#EEF2F0] pt-7 sm:grid-cols-2 lg:grid-cols-3">

                        <div class="rounded-2xl bg-[#F8FAF9] p-5 transition hover:bg-[#F0F8F5]">
                            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-[#DDF3EC] text-[#168B78]">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0ZM4 20a8 8 0 0 1 16 0"/>
                                </svg>
                            </div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Nom complet</p>
                            <p class="mt-2 break-words font-bold text-[#123D3A]">{{ $user->name }}</p>
                        </div>

                        <div class="rounded-2xl bg-[#F8FAF9] p-5 transition hover:bg-[#F0F8F5]">
                            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-[#DDF3EC] text-[#168B78]">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l9 6 9-6M5 5h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z"/>
                                </svg>
                            </div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Adresse e-mail</p>
                            <p class="mt-2 break-all font-bold text-[#123D3A]">{{ $user->email }}</p>
                        </div>

                        <div class="rounded-2xl bg-[#F8FAF9] p-5 transition hover:bg-[#F0F8F5]">
                            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-[#DDF3EC] text-[#168B78]">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 0 1 2-2h3l2 5-2 2a16 16 0 0 0 6 6l2-2 5 2v3a2 2 0 0 1-2 2A16 16 0 0 1 3 5Z"/>
                                </svg>
                            </div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Téléphone</p>
                            <p class="mt-2 font-bold text-[#123D3A]">{{ $user->telephone ?: 'Non renseigné' }}</p>
                        </div>

                        <div class="rounded-2xl bg-[#F8FAF9] p-5 transition hover:bg-[#F0F8F5]">
                            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-[#DDF3EC] text-[#168B78]">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM4 20a8 8 0 0 1 16 0"/>
                                </svg>
                            </div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Rôle du compte</p>
                            <p class="mt-2 font-bold text-[#123D3A]">
                                @if ($user->role === 'admin')
                                    Administrateur
                                @elseif ($user->role === 'conducteur')
                                    Conducteur
                                @else
                                    Passager
                                @endif
                            </p>
                        </div>

                        <div class="rounded-2xl bg-[#F8FAF9] p-5 transition hover:bg-[#F0F8F5]">
                            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-[#DDF3EC] text-[#168B78]">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/>
                                </svg>
                            </div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Date d'inscription</p>
                            <p class="mt-2 font-bold text-[#123D3A]">{{ $user->created_at?->format('d/m/Y à H:i') ?? 'Non disponible' }}</p>
                        </div>

                        <div class="rounded-2xl bg-[#F8FAF9] p-5 transition hover:bg-[#F0F8F5]">
                            <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-[#DDF3EC] text-[#168B78]">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                </svg>
                            </div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Vérification e-mail</p>
                            <p class="mt-2 font-bold {{ $user->email_verified_at ? 'text-emerald-600' : 'text-amber-600' }}">
                                {{ $user->email_verified_at ? 'E-mail vérifié' : 'E-mail non vérifié' }}
                            </p>
                        </div>

                    </div>
                </div>
            </div>

            <div class="overflow-hidden rounded-3xl border border-[#E7EEEB] bg-white shadow-sm">
                <div class="border-b border-[#EEF2F0] px-6 py-5 sm:px-8">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#DDF3EC] text-[#168B78]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 0 0 2-2v-7a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v7a2 2 0 0 0 2 2ZM8 10V7a4 4 0 1 1 8 0v3"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-extrabold text-[#123D3A]">Gestion du compte</h2>
                            <p class="mt-1 text-sm text-gray-500">Gérez les autorisations d'accès de cet utilisateur.</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    <div class="flex flex-col gap-4 rounded-2xl bg-[#F8FAF9] p-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Statut actuel du compte</p>
                            <p class="mt-1 text-sm text-gray-500">État actuel de l'accès à la plateforme.</p>
                        </div>

                        @if ($user->statut_compte === 'actif')
                            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-emerald-100 px-4 py-2 text-sm font-bold text-emerald-700">
                                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                Compte actif
                            </span>
                        @elseif ($user->statut_compte === 'bloque')
                            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-red-100 px-4 py-2 text-sm font-bold text-red-700">
                                <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                Compte bloqué
                            </span>
                        @else
                            <span class="inline-flex w-fit items-center gap-2 rounded-full bg-amber-100 px-4 py-2 text-sm font-bold text-amber-700">
                                <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                                En attente
                            </span>
                        @endif
                    </div>

                    @if ($user->id === auth()->id())
                        <div class="mt-5 flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-800">
                            <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/>
                            </svg>
                            <div>
                                <p class="font-bold">Modification non autorisée</p>
                                <p class="mt-1 text-amber-700">Vous ne pouvez pas modifier le statut de votre propre compte.</p>
                            </div>
                        </div>
                    @else
                        <form action="{{ route('admin.utilisateurs.statut', $user) }}" method="POST" class="mt-6">
                            @csrf
                            @method('PATCH')

                            <div class="max-w-xl">
                                <label for="statut_compte" class="mb-2 block text-sm font-bold text-[#123D3A]">Modifier le statut du compte</label>

                                <select id="statut_compte" name="statut_compte" required
                                        class="w-full rounded-xl border border-[#DCE7E2] bg-white px-4 py-3 text-sm text-gray-700 shadow-sm transition focus:border-[#168B78] focus:ring-2 focus:ring-[#168B78]/20">
                                    <option value="en_attente" @selected(old('statut_compte', $user->statut_compte) === 'en_attente')>En attente</option>
                                    <option value="actif" @selected(old('statut_compte', $user->statut_compte) === 'actif')>Actif</option>
                                    <option value="bloque" @selected(old('statut_compte', $user->statut_compte) === 'bloque')>Bloqué</option>
                                </select>

                                <p class="mt-2 text-xs text-gray-400">Sélectionnez le nouvel état du compte avant d'enregistrer.</p>
                            </div>

                            <div class="mt-6 flex flex-col gap-3 border-t border-[#EEF2F0] pt-5 sm:flex-row sm:items-center sm:justify-between">
                                <p class="text-xs text-gray-400">La modification sera appliquée après validation.</p>

                                <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#168B78] px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#123D3A] hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[#168B78] focus:ring-offset-2">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Enregistrer le statut
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>

            <div class="flex flex-col items-center justify-between gap-2 border-t border-[#E7EEEB] pt-5 text-xs text-gray-400 sm:flex-row">
                <p>Wassalni · Espace d'administration</p>
                <p>Gestion des utilisateurs</p>
            </div>

        </div>
    </div>
</x-app-layout>