
<x-app-layout>
    <div class="min-h-screen bg-[#F5F8F7]">
        <div class="mx-auto max-w-7xl space-y-8 px-4 py-8 sm:px-6 lg:px-8">

            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
                <div>
                    <div class="flex items-center gap-2 text-sm font-semibold text-[#168B78]">
                        <span>Administration</span>
                        <span class="text-gray-300">/</span>
                        <span class="text-gray-500">Réclamations</span>
                    </div>
                    <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-[#123D3A] sm:text-4xl">
                        Gestion des réclamations
                    </h1>
                    <p class="mt-2 text-sm text-gray-500 sm:text-base">
                        Consultez, suivez et traitez les réclamations des utilisateurs.
                    </p>
                </div>

                <div class="flex w-fit items-center gap-3 rounded-xl border border-[#E7EEEB] bg-white px-4 py-3 shadow-sm">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#E8F5F1] text-[#168B78]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-400">Date du jour</p>
                        <p class="text-sm font-bold text-[#123D3A]">{{ now()->format('d/m/Y') }}</p>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 12 4 4L19 6"/>
                    </svg>
                    <p class="font-medium">{{ session('success') }}</p>
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                    <div class="flex items-start gap-3">
                        <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.7 3.86a2 2 0 0 0-3.4 0z"/>
                        </svg>
                        <div>
                            <p class="font-bold">Veuillez corriger les erreurs suivantes :</p>
                            <ul class="mt-2 list-inside list-disc space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-2xl border border-[#E7EEEB] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total réclamations</p>
                            <p class="mt-3 text-3xl font-extrabold text-[#123D3A]">{{ $statistiques['total'] }}</p>
                            <p class="mt-1 text-xs text-gray-400">Toutes les demandes</p>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 10h8M8 14h5m-9 6 3-3h9a4 4 0 0 0 4-4V7a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-[#E7EEEB] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">En attente</p>
                            <p class="mt-3 text-3xl font-extrabold text-amber-600">{{ $statistiques['en_attente'] }}</p>
                            <p class="mt-1 text-xs text-gray-400">À traiter</p>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9" stroke-width="1.8"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 7v5l3 2"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-[#E7EEEB] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Traitées</p>
                            <p class="mt-3 text-3xl font-extrabold text-emerald-600">{{ $statistiques['traitee'] }}</p>
                            <p class="mt-1 text-xs text-gray-400">Demandes résolues</p>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 12 4 4L19 6"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-[#E7EEEB] bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Rejetées</p>
                            <p class="mt-3 text-3xl font-extrabold text-red-600">{{ $statistiques['rejetee'] }}</p>
                            <p class="mt-1 text-xs text-gray-400">Demandes rejetées</p>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-red-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 6 12 12M18 6 6 18"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-[#E7EEEB] bg-white shadow-sm">
                <div class="border-b border-[#E7EEEB] px-5 py-6 sm:px-7">
                    <div class="flex flex-col justify-between gap-5 lg:flex-row lg:items-center">
                        <div>
                            <h2 class="text-xl font-bold text-[#123D3A]">Toutes les réclamations</h2>
                            <p class="mt-1 text-sm text-gray-500">
                                Retrouvez les demandes et consultez leur état de traitement.
                            </p>
                        </div>

                        <form method="GET" action="{{ route('admin.reclamations.index') }}" class="flex flex-col gap-2 sm:flex-row sm:flex-wrap">

                            <input
                                type="text"
                                name="recherche"
                                value="{{ request('recherche') }}"
                                minlength="2"
                                maxlength="100"
                                placeholder="Rechercher..."
                                class="min-w-[200px] rounded-xl border-[#DCE7E2] bg-white px-4 py-2.5 text-sm text-gray-700 placeholder:text-gray-400 focus:border-[#168B78] focus:ring-[#168B78]"
                            >

                            <select name="statut"
                                    class="min-w-[190px] rounded-xl border-[#DCE7E2] bg-white px-4 py-2.5 text-sm text-gray-700 focus:border-[#168B78] focus:ring-[#168B78]">
                                <option value="">Tous les statuts</option>
                                <option value="en_attente" @selected(request('statut') === 'en_attente')>En attente</option>
                                <option value="traitee" @selected(request('statut') === 'traitee')>Traitée</option>
                                <option value="rejetee" @selected(request('statut') === 'rejetee')>Rejetée</option>
                            </select>

                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#168B78] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#123D3A]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5h16M7 12h10m-7 7h4"/>
                                </svg>
                                Filtrer
                            </button>

                            @if(request()->filled('statut') || request()->filled('recherche'))
                                <a href="{{ route('admin.reclamations.index') }}"
                                   class="rounded-xl border border-[#DCE7E2] px-5 py-2.5 text-center text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                                    Réinitialiser
                                </a>
                            @endif
                        </form>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[900px] text-left">
                        <thead class="bg-[#F8FBFA]">
                            <tr class="text-xs uppercase tracking-wider text-gray-500">
                                <th class="px-6 py-4 font-bold">Utilisateur</th>
                                <th class="px-6 py-4 font-bold">Réclamation</th>
                                <th class="px-6 py-4 font-bold">Personne concernée</th>
                                <th class="px-6 py-4 font-bold">Date de dépôt</th>
                                <th class="px-6 py-4 font-bold">Statut</th>
                                <th class="px-6 py-4 text-right font-bold">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#EEF2F0]">
                            @forelse($reclamations as $reclamation)
                                <tr class="transition hover:bg-[#FAFCFB]">
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#DDF3EC] text-sm font-extrabold text-[#168B78]">
                                                {{ strtoupper(substr($reclamation->user->name ?? '?', 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-[#123D3A]">
                                                    {{ $reclamation->user->name ?? 'Utilisateur supprimé' }}
                                                </p>
                                                <p class="mt-0.5 text-xs text-gray-400">
                                                    {{ $reclamation->user->email ?? 'E-mail indisponible' }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-5">
                                        <p class="max-w-[220px] truncate text-sm font-semibold text-gray-700">
                                            {{ $reclamation->sujet }}
                                        </p>
                                        <p class="mt-1 text-xs text-gray-400">Réclamation N° {{ $reclamation->id }}</p>
                                    </td>

                                    <td class="px-6 py-5 text-sm text-gray-600">
                                        {{ $reclamation->userConcerne->name ?? 'Non précisée' }}
                                    </td>

                                    <td class="px-6 py-5 text-sm text-gray-500">
                                        {{ $reclamation->created_at?->format('d/m/Y') ?? 'Non disponible' }}
                                        <p class="mt-1 text-xs text-gray-400">
                                            {{ $reclamation->created_at?->format('H:i') }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-5">
                                        @if($reclamation->statut === 'en_attente')
                                            <span class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                                En attente
                                            </span>
                                        @elseif($reclamation->statut === 'traitee')
                                            <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                Traitée
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-2 rounded-full bg-red-50 px-3 py-1.5 text-xs font-bold text-red-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                                Rejetée
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-5 text-right">
                                        <a href="{{ route('admin.reclamations.show', $reclamation) }}"
                                           class="inline-flex items-center gap-2 rounded-lg border border-[#CFE8DF] bg-[#F0F8F5] px-4 py-2.5 text-xs font-bold text-[#168B78] transition hover:border-[#168B78] hover:bg-[#168B78] hover:text-white">
                                            Voir détails
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 18 6-6-6-6"/>
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-14 text-center">
                                        <p class="text-base font-bold text-[#123D3A]">
                                            @if(request('statut') === 'en_attente')
                                                Aucune réclamation en attente
                                            @elseif(request('statut') === 'traitee')
                                                Aucune réclamation traitée
                                            @elseif(request('statut') === 'rejetee')
                                                Aucune réclamation rejetée
                                            @else
                                                Aucune réclamation trouvée
                                            @endif
                                        </p>
                                        <p class="mt-2 text-sm text-gray-400">
                                            Aucune réclamation ne correspond aux critères sélectionnés.
                                        </p>
                                        @if(request()->filled('statut') || request()->filled('recherche'))
                                            <a href="{{ route('admin.reclamations.index') }}"
                                               class="mt-4 inline-flex rounded-lg bg-[#168B78] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#123D3A]">
                                                Afficher toutes les réclamations
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($reclamations->hasPages())
                    <div class="border-t border-[#E7EEEB] px-5 py-5 sm:px-7">
                        {{ $reclamations->withQueryString()->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
