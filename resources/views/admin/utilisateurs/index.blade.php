
<x-app-layout>
    <div class="min-h-screen bg-[#F7F9F8] py-8">
        <div class="mx-auto max-w-7xl space-y-7 px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
                <div>
                    <div class="mb-2 flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-[#168B78]">
                        <span>Administration</span>
                        <span class="text-gray-300">/</span>
                        <span>Utilisateurs</span>
                    </div>
                    <h1 class="text-3xl font-extrabold tracking-tight text-[#123D3A]">
                        Gestion des utilisateurs
                    </h1>
                    <p class="mt-2 text-sm text-gray-500">
                        Gérez les comptes, consultez les profils et contrôlez les accès à Wassalni.
                    </p>
                </div>

                <div class="flex items-center gap-2 rounded-xl border border-[#E7EEEB] bg-white px-4 py-3 shadow-sm">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-50"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                    </span>
                    <span class="text-sm font-semibold text-gray-600">Espace administrateur</span>
                </div>
            </div>

            @if (session('success'))
                <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-emerald-800">Opération réussie</p>
                        <p class="mt-0.5 text-sm text-emerald-700">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">

                <div class="rounded-2xl border border-[#E7EEEB] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#DDF3EC]">
                            <svg class="h-6 w-6 text-[#123D3A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m8-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8-5.5a4 4 0 0 1 0 7.5m4 8v-2a4 4 0 0 0-3-3.87"/>
                            </svg>
                        </div>
                        <span class="rounded-full bg-[#DDF3EC] px-2.5 py-1 text-xs font-bold text-[#168B78]">Global</span>
                    </div>
                    <p class="mt-5 text-sm font-medium text-gray-500">Total utilisateurs</p>
                    <p class="mt-1 text-3xl font-extrabold tracking-tight text-[#123D3A]">{{ $statistiques['total'] }}</p>
                    <p class="mt-2 text-xs text-gray-400">Ensemble des comptes enregistrés</p>
                </div>

                <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50">
                            <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                <circle cx="12" cy="8" r="4"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 21v-2a8 8 0 0 1 16 0v2"/>
                            </svg>
                        </div>
                        <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-bold text-blue-600">Passagers</span>
                    </div>
                    <p class="mt-5 text-sm font-medium text-gray-500">Nombre de passagers</p>
                    <p class="mt-1 text-3xl font-extrabold tracking-tight text-blue-600">{{ $statistiques['passagers'] }}</p>
                    <p class="mt-2 text-xs text-gray-400">Comptes inscrits comme passagers</p>
                </div>

                <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50">
                            <svg class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14l1-5-2-5H6l-2 5 1 5Z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 12h16m-13 5v2m10-2v2"/>
                                <circle cx="7.5" cy="15" r="1"/>
                                <circle cx="16.5" cy="15" r="1"/>
                            </svg>
                        </div>
                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-600">Conducteurs</span>
                    </div>
                    <p class="mt-5 text-sm font-medium text-gray-500">Nombre de conducteurs</p>
                    <p class="mt-1 text-3xl font-extrabold tracking-tight text-emerald-600">{{ $statistiques['conducteurs'] }}</p>
                    <p class="mt-2 text-xs text-gray-400">Comptes inscrits comme conducteurs</p>
                </div>

                <div class="rounded-2xl border border-red-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-50">
                            <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                <rect x="4" y="10" width="16" height="11" rx="2"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 0 1 8 0v3m-4 4v3"/>
                            </svg>
                        </div>
                        <span class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-bold text-red-600">Restriction</span>
                    </div>
                    <p class="mt-5 text-sm font-medium text-gray-500">Comptes bloqués</p>
                    <p class="mt-1 text-3xl font-extrabold tracking-tight text-red-600">{{ $statistiques['bloques'] }}</p>
                    <p class="mt-2 text-xs text-gray-400">Comptes actuellement bloqués</p>
                </div>

            </div>

            <div class="overflow-hidden rounded-2xl border border-[#E7EEEB] bg-white shadow-sm">

                <div class="border-b border-gray-100 px-6 py-5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#DDF3EC]">
                            <svg class="h-5 w-5 text-[#123D3A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                <circle cx="11" cy="11" r="7"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16 16 4 4"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-bold text-[#123D3A]">Recherche et filtres</h2>
                            <p class="mt-1 text-xs text-gray-500">Retrouvez rapidement un utilisateur selon ses informations.</p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('admin.utilisateurs.index') }}" method="GET" class="p-6">
                    <div class="grid gap-5 lg:grid-cols-3">

                        <div>
                            <label for="recherche" class="mb-2 block text-sm font-semibold text-gray-700">
                                Rechercher un utilisateur
                            </label>
                            <div class="relative">
                                <svg class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                    <circle cx="11" cy="11" r="7"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16 16 4 4"/>
                                </svg>
                                <input
                                    type="text"
                                    id="recherche"
                                    name="recherche"
                                    value="{{ request('recherche') }}"
                                    placeholder="Nom, e-mail ou téléphone..."
                                    class="w-full rounded-xl border-gray-200 py-3 pl-10 pr-4 text-sm transition focus:border-[#168B78] focus:ring-[#168B78]"
                                >
                            </div>
                        </div>

                        <div>
                            <label for="role" class="mb-2 block text-sm font-semibold text-gray-700">
                                Rôle de l'utilisateur
                            </label>
                            <select id="role" name="role"
                                    class="w-full rounded-xl border-gray-200 py-3 text-sm transition focus:border-[#168B78] focus:ring-[#168B78]">
                                <option value="">Tous les rôles</option>
                                <option value="passager" @selected(request('role') === 'passager')>Passager</option>
                                <option value="conducteur" @selected(request('role') === 'conducteur')>Conducteur</option>
                                <option value="admin" @selected(request('role') === 'admin')>Administrateur</option>
                            </select>
                        </div>

                        <div>
                            <label for="statut" class="mb-2 block text-sm font-semibold text-gray-700">
                                Statut du compte
                            </label>
                            <select id="statut" name="statut"
                                    class="w-full rounded-xl border-gray-200 py-3 text-sm transition focus:border-[#168B78] focus:ring-[#168B78]">
                                <option value="">Tous les statuts</option>
                                <option value="en_attente" @selected(request('statut') === 'en_attente')>En attente</option>
                                <option value="actif" @selected(request('statut') === 'actif')>Actif</option>
                                <option value="bloque" @selected(request('statut') === 'bloque')>Bloqué</option>
                            </select>
                        </div>

                    </div>

                    <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 pt-5">
                        <p class="text-xs text-gray-400">
                            Utilisez les filtres pour affiner les résultats.
                        </p>

                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('admin.utilisateurs.index') }}"
                               class="inline-flex items-center gap-2 rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M7 12h10m-7 5h4"/>
                                </svg>
                                Réinitialiser
                            </a>

                            <button type="submit"
                                    class="inline-flex items-center gap-2 rounded-xl bg-[#123D3A] px-6 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#168B78]">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="7"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16 16 4 4"/>
                                </svg>
                                Appliquer les filtres
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="overflow-hidden rounded-2xl border border-[#E7EEEB] bg-white shadow-sm">

                <div class="flex flex-col justify-between gap-3 border-b border-gray-100 px-6 py-5 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="text-lg font-bold text-[#123D3A]">Liste des utilisateurs</h2>
                        <p class="mt-1 text-sm text-gray-500">
                            Consultez les informations et les statuts des comptes.
                        </p>
                    </div>

                    <div class="flex items-center gap-2 rounded-xl bg-[#F4F8F6] px-4 py-2.5">
                        <svg class="h-4 w-4 text-[#168B78]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m8-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8-5.5a4 4 0 0 1 0 7.5m4 8v-2a4 4 0 0 0-3-3.87"/>
                        </svg>
                        <span class="text-sm font-bold text-[#123D3A]">{{ $utilisateurs->total() }}</span>
                        <span class="text-xs text-gray-500">résultat(s)</span>
                    </div>
                </div>

                @if ($utilisateurs->isEmpty())

                    <div class="px-6 py-16 text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#DDF3EC]">
                            <svg class="h-8 w-8 text-[#123D3A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <circle cx="10" cy="10" r="6"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.5 14.5 4 4M8 10h4"/>
                            </svg>
                        </div>
                        <h3 class="mt-5 text-lg font-bold text-[#123D3A]">Aucun utilisateur trouvé</h3>
                        <p class="mt-2 text-sm text-gray-500">
                            Aucun compte ne correspond à vos critères de recherche.
                        </p>
                        <a href="{{ route('admin.utilisateurs.index') }}"
                           class="mt-5 inline-flex items-center rounded-xl bg-[#123D3A] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#168B78]">
                            Afficher tous les utilisateurs
                        </a>
                    </div>

                @else

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[850px] text-left text-sm">

                            <thead class="bg-[#F7FAF9]">
                                <tr class="text-xs font-bold uppercase tracking-wider text-gray-500">
                                    <th class="px-6 py-4">Utilisateur</th>
                                    <th class="px-6 py-4">Téléphone</th>
                                    <th class="px-6 py-4">Rôle</th>
                                    <th class="px-6 py-4">Statut</th>
                                    <th class="px-6 py-4">Inscription</th>
                                    <th class="px-6 py-4 text-right">Action</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">

                                @foreach ($utilisateurs as $user)
                                    <tr class="transition duration-200 hover:bg-[#F8FBFA]">

                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#DDF3EC] text-sm font-extrabold uppercase text-[#123D3A]">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="truncate font-bold text-[#123D3A]">
                                                        {{ $user->name }}
                                                    </p>
                                                    <p class="mt-1 truncate text-xs text-gray-500">
                                                        {{ $user->email }}
                                                    </p>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4 text-gray-600">
                                            <div class="flex items-center gap-2">
                                                <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 0 1 2-2h3.3a1 1 0 0 1 1 0.8l1.2 5a1 1 0 0 1-.5 1.1l-2.2 1.3a11 11 0 0 0 5 5l1.3-2.2a1 1 0 0 1 1.1-.5l5 1.2a1 1 0 0 1 .8 1V19a2 2 0 0 1-2 2h-1C9.6 21 3 14.4 3 6V5Z"/>
                                                </svg>
                                                {{ $user->telephone ?: 'Non renseigné' }}
                                            </div>
                                        </td>

                                        <td class="px-6 py-4">
                                            @if ($user->role === 'admin')
                                                <span class="inline-flex items-center gap-1.5 rounded-lg bg-purple-50 px-3 py-1.5 text-xs font-bold text-purple-700">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-purple-500"></span>
                                                    Administrateur
                                                </span>
                                            @elseif ($user->role === 'conducteur')
                                                <span class="inline-flex items-center gap-1.5 rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-700">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span>
                                                    Conducteur
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 rounded-lg bg-gray-100 px-3 py-1.5 text-xs font-bold text-gray-700">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-gray-500"></span>
                                                    Passager
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4">
                                            @if ($user->statut_compte === 'actif')
                                                <span class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                    Actif
                                                </span>
                                            @elseif ($user->statut_compte === 'bloque')
                                                <span class="inline-flex items-center gap-1.5 rounded-lg bg-red-50 px-3 py-1.5 text-xs font-bold text-red-700">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                                    Bloqué
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                                    En attente
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4 text-gray-500">
                                            <div class="flex items-center gap-2">
                                                <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                                                    <path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18"/>
                                                </svg>
                                                {{ $user->created_at?->format('d/m/Y') ?? 'Non disponible' }}
                                            </div>
                                        </td>

                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ route('admin.utilisateurs.show', $user) }}"
                                               class="inline-flex items-center gap-2 rounded-xl border border-[#CDE9DF] bg-[#F0FAF6] px-4 py-2.5 text-xs font-bold text-[#168B78] transition hover:border-[#168B78] hover:bg-[#168B78] hover:text-white">
                                                Voir détails
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                                                </svg>
                                            </a>
                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>

                    <div class="flex flex-col justify-between gap-3 border-t border-gray-100 px-6 py-5 sm:flex-row sm:items-center">
                        <p class="text-xs text-gray-500">
                            Affichage de {{ $utilisateurs->firstItem() }} à {{ $utilisateurs->lastItem() }}
                            sur {{ $utilisateurs->total() }} utilisateur(s)
                        </p>

                        <div>
                            {{ $utilisateurs->links() }}
                        </div>
                    </div>

                @endif

            </div>

            <div class="flex items-center justify-center gap-2 pb-2 text-xs text-gray-400">
                <svg class="h-4 w-4 text-[#168B78]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 2 4 5v6c0 5 3.4 9 8 11 4.6-2 8-6 8-11V5l-8-3Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/>
                </svg>
                Wassalni · Administration et gestion des comptes
            </div>

        </div>
    </div>
</x-app-layout>
