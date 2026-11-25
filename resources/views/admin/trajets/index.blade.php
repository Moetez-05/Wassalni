
<x-app-layout>
    <div class="min-h-screen bg-[#F5F8F7] py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                 <div>
                    <div class="flex items-center gap-2 text-sm font-semibold text-[#168B78]">
                        <span>Administration</span>
                        <span class="text-gray-300">/</span>
                        <span class="text-gray-500">Trajets</span>
                    </div>
                    <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-[#123D3A] sm:text-4xl">
                        Gestion des Trajets
                    </h1>
                    <p class="mt-2 text-sm text-gray-500 sm:text-base">
                        Consultez, approuvez et gérez les trajets publiés par les conducteurs.
                    </p>
                </div>

                <div class="inline-flex items-center gap-2 self-start rounded-xl border border-[#DCEAE4] bg-white px-4 py-3 text-sm font-semibold text-[#168B78] shadow-sm sm:self-auto">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Administration Wassalni
                </div>
            </div>

            @if (session('success'))
                <div class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 shadow-sm">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="m5 12 4 4L19 6"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-emerald-800">Opération réussie</p>
                        <p class="mt-1 text-sm text-emerald-700">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 flex items-center gap-3 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 shadow-sm">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 3.9 2.7 17a2 2 0 001.7 3h15.2a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-red-800">Une erreur est survenue</p>
                        <p class="mt-1 text-sm text-red-700">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            <div class="mb-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div class="rounded-2xl border border-[#E7EEEB] bg-white p-5 shadow-sm transition hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#DDF3EC] text-[#168B78]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7h12M8 12h12M8 17h12M4 7h.01M4 12h.01M4 17h.01"/>
                            </svg>
                        </div>
                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-bold text-gray-500">GLOBAL</span>
                    </div>
                    <p class="mt-5 text-3xl font-extrabold text-[#123D3A]">{{ $trajets->total() }}</p>
                    <p class="mt-1 text-sm font-medium text-gray-500">Total des trajets</p>
                </div>

                <div class="rounded-2xl border border-[#E7EEEB] bg-white p-5 shadow-sm transition hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#EAF5F1] text-[#168B78]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="rounded-full bg-[#EAF5F1] px-3 py-1 text-xs font-bold text-[#168B78]">FILTRE</span>
                    </div>
                    <p class="mt-5 text-xl font-extrabold capitalize text-[#123D3A]">
                        {{ request('statut') ? str_replace('_', ' ', request('statut')) : 'Tous les statuts' }}
                    </p>
                    <p class="mt-1 text-sm font-medium text-gray-500">Statut sélectionné</p>
                </div>

                <div class="rounded-2xl border border-[#E7EEEB] bg-white p-5 shadow-sm transition hover:shadow-md sm:col-span-2 lg:col-span-1">
                    <div class="flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-600">PAGE ACTUELLE</span>
                    </div>
                    <p class="mt-5 text-3xl font-extrabold text-[#168B78]">{{ $trajets->count() }}</p>
                    <p class="mt-1 text-sm font-medium text-gray-500">Trajets affichés</p>
                </div>
            </div>

            <div class="mb-7 overflow-hidden rounded-2xl border border-[#E7EEEB] bg-white shadow-sm">
                <div class="border-b border-[#EEF2F0] px-5 py-5 sm:px-6">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#DDF3EC] text-[#168B78]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5h16M7 12h10m-7 7h4"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-bold text-[#123D3A]">Filtrer les trajets</h2>
                            <p class="mt-0.5 text-xs text-gray-500">Affinez les résultats selon leur statut.</p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('admin.trajets.index') }}" method="GET" class="flex flex-col gap-4 p-5 sm:flex-row sm:items-end sm:px-6">
                    <div class="flex-1">
                        <label for="statut" class="mb-2 block text-sm font-semibold text-gray-700">Statut du trajet</label>
                        <select name="statut" id="statut" class="w-full rounded-xl border border-[#DCE8E3] bg-[#FAFCFB] px-4 py-3 text-sm text-gray-700 outline-none transition focus:border-[#168B78] focus:ring-2 focus:ring-[#168B78]/10">
                            <option value="">Tous les trajets</option>
                            <option value="en_attente" @selected(request('statut') === 'en_attente')>En attente</option>
                            <option value="approuve" @selected(request('statut') === 'approuve')>Approuvés</option>
                            <option value="refuse" @selected(request('statut') === 'refuse')>Refusés</option>
                        </select>
                    </div>
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#168B78] px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#123D3A]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h18M6 9h12m-9 5h6m-4 5h2"/>
                        </svg>
                        Appliquer
                    </button>
                    <a href="{{ route('admin.trajets.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#DCE8E3] bg-white px-5 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Réinitialiser
                    </a>
                </form>
            </div>

            <div class="mb-5 flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-xl font-extrabold text-[#123D3A]">Liste des trajets</h2>
                    <p class="mt-1 text-sm text-gray-500">Les propositions de trajets publiées sur la plateforme.</p>
                </div>
                <span class="text-sm font-medium text-gray-500">{{ $trajets->total() }} résultat(s)</span>
            </div>

            @if ($trajets->isEmpty())
                <div class="rounded-2xl border border-[#E7EEEB] bg-white px-6 py-16 text-center shadow-sm">
                    

                    <h2 class="mt-5 text-xl font-bold text-[#123D3A]">
                        @if(request('statut') === 'refuse')
                            Aucun trajet refusé
                        @elseif(request('statut') === 'approuve')
                            Aucun trajet approuvé
                        @elseif(request('statut') === 'en_attente')
                            Aucun trajet en attente
                        @else
                            Aucun trajet disponible
                        @endif
                    </h2>

                    <p class="mt-2 text-sm text-gray-500">
                        @if(request('statut') === 'refuse')
                            Il n'y a actuellement aucun trajet avec le statut refusé.
                        @elseif(request('statut') === 'approuve')
                            Il n'y a actuellement aucun trajet avec le statut approuvé.
                        @elseif(request('statut') === 'en_attente')
                            Il n'y a actuellement aucun trajet en attente de validation.
                        @else
                            Aucun trajet n'a encore été publié sur la plateforme.
                        @endif
                    </p>

                    @if(request('statut'))
                        <a href="{{ route('admin.trajets.index') }}" class="mt-6 inline-flex items-center gap-2 rounded-xl bg-[#168B78] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#123D3A]">
                            
                            Afficher tous les trajets
                        </a>
                    @endif
                </div>
            @else
                <div class="grid gap-5 lg:grid-cols-2">
                    @foreach ($trajets as $trajet)
                        <article class="group overflow-hidden rounded-2xl border border-[#E7EEEB] bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">

                            <div class="flex items-center justify-between border-b border-[#EEF2F0] px-5 py-4 sm:px-6">
                                <div class="flex items-center gap-2">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#DDF3EC] text-[#168B78]">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7h8m-8 5h8m-8 5h5"/>
                                        </svg>
                                    </span>
                                    <span class="text-sm font-bold text-[#123D3A]">Trajet #{{ $trajet->id }}</span>
                                </div>

                                @if ($trajet->statut === 'en_attente')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                        En attente
                                    </span>
                                @elseif ($trajet->statut === 'approuve')
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        Approuvé
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1.5 text-xs font-bold text-red-600">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                        Refusé
                                    </span>
                                @endif
                            </div>

                            <div class="p-5 sm:p-6">
                                <div class="mb-6 rounded-2xl bg-[#F7FAF8] p-5">
                                    <div class="flex items-center gap-4">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border-4 border-[#DDF3EC] bg-white text-[#168B78]">
                                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                                <circle cx="12" cy="12" r="5"/>
                                            </svg>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Départ</p>
                                            <p class="mt-1 truncate text-lg font-extrabold text-[#123D3A]">{{ $trajet->villeDepart->nom }}</p>
                                        </div>
                                    </div>

                                    <div class="ml-5 flex h-9 items-center">
                                        <div class="h-full border-l-2 border-dashed border-[#9BCDBD]"></div>
                                    </div>

                                    <div class="flex items-center gap-4">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border-4 border-[#DDF3EC] bg-[#168B78] text-white">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21s7-4.5 7-11a7 7 0 10-14 0c0 6.5 7 11 7 11z"/>
                                                <circle cx="12" cy="10" r="2"/>
                                            </svg>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Destination</p>
                                            <p class="mt-1 truncate text-lg font-extrabold text-[#123D3A]">{{ $trajet->villeArrivee->nom }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-5 grid grid-cols-2 gap-x-4 gap-y-5">
                                    <div class="flex items-start gap-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#F0F5F2] text-[#168B78]">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8zm10 10v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                                            </svg>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-xs text-gray-400">Conducteur</p>
                                            <p class="mt-1 truncate text-sm font-bold text-gray-800">{{ $trajet->conducteur->name }}</p>
                                        </div>
                                    </div>

                                    <div class="flex items-start gap-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#F0F5F2] text-[#168B78]">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 17h14l1-5-2-6H6l-2 6 1 5zm0 0v2m14-2v2M5 12h14M7 16h.01M17 16h.01"/>
                                            </svg>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-xs text-gray-400">Véhicule</p>
                                            <p class="mt-1 truncate text-sm font-bold text-gray-800">{{ $trajet->vehicule->marque }} {{ $trajet->vehicule->modele }}</p>
                                        </div>
                                    </div>

                                    <div class="flex items-start gap-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#F0F5F2] text-[#168B78]">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z"/>
                                            </svg>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-xs text-gray-400">Date de départ</p>
                                            <p class="mt-1 text-sm font-bold text-gray-800">{{ $trajet->date_depart->format('d/m/Y à H:i') }}</p>
                                        </div>
                                    </div>

                                    <div class="flex items-start gap-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#F0F5F2] text-[#168B78]">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-xs text-gray-400">Date d'arrivée</p>
                                            <p class="mt-1 text-sm font-bold text-gray-800">{{ $trajet->date_arrivee->format('d/m/Y à H:i') }}</p>
                                        </div>
                                    </div>

                                    <div class="flex items-start gap-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#F0F5F2] text-[#168B78]">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8zm8-3v6m-3-3h6"/>
                                            </svg>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-xs text-gray-400">Places disponibles</p>
                                            <p class="mt-1 text-sm font-bold text-gray-800">{{ $trajet->places_disponibles }} / {{ $trajet->nombre_places }}</p>
                                        </div>
                                    </div>

                                    <div class="flex items-start gap-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#F0F5F2] text-[#168B78]">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 2v20m5-16H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
                                            </svg>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-xs text-gray-400">Prix par place</p>
                                            <p class="mt-1 text-sm font-extrabold text-[#168B78]">{{ number_format($trajet->prix, 2) }} DT</p>
                                        </div>
                                    </div>
                                </div>

                                @if ($trajet->description)
                                    <div class="mb-5 rounded-xl border border-[#E7EEEB] bg-white p-4">
                                        <p class="mb-1 text-xs font-bold uppercase tracking-wider text-gray-400">Description</p>
                                        <p class="text-sm leading-6 text-gray-600">{{ $trajet->description }}</p>
                                    </div>
                                @endif

                                <div class="flex flex-wrap gap-2 border-t border-[#EEF2F0] pt-5">
                                    @if ($trajet->statut === 'en_attente')
                                        <form action="{{ route('admin.trajets.approuver', $trajet) }}" method="POST" class="min-w-[120px] flex-1">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#168B78] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#123D3A]">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="m5 12 4 4L19 6"/>
                                                </svg>
                                                Approuver
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.trajets.refuser', $trajet) }}" method="POST" class="min-w-[120px] flex-1" onsubmit="return confirm('Voulez-vous vraiment refuser ce trajet ?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-bold text-amber-700 transition hover:bg-amber-100">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                                Refuser
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('admin.trajets.destroy', $trajet) }}" method="POST" class="w-full" onsubmit="return confirm('Voulez-vous vraiment supprimer ce trajet ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl border border-red-200 bg-white px-4 py-3 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 7h12m-10 0V5a1 1 0 011-1h4a1 1 0 011 1v2m2 0l-1 13H8L7 7m3 3v6m4-6v6"/>
                                            </svg>
                                            Supprimer le trajet
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-8 rounded-2xl border border-[#E7EEEB] bg-white px-5 py-4 shadow-sm">
                    {{ $trajets->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
