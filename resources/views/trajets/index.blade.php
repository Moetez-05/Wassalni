
<x-app-layout>
    <x-slot name="header">
         
                <div>
                    <div class="mb-3 flex items-center gap-2 text-sm font-semibold text-[#168B78]">
                        <span class="h-2 w-2 rounded-full bg-[#168B78]"></span>
                        ESPACE PASSAGER
                    </div>
                    <h1 class="text-3xl font-bold tracking-tight text-[#123D3A] sm:text-4xl">
                        Rechercher un trajets
                    </h1>
                    <p class="mt-2 text-gray-500">
                        Retrouvez tous vos trajets.
                    </p>
                </div>
    </x-slot>

    <div class="min-h-screen bg-[#F5F8F7] py-8">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">

            <div class="rounded-3xl bg-gradient-to-r from-[#123D3A] to-[#168B78] p-8 text-white shadow-lg">
                <h1 class="text-3xl font-extrabold">Où souhaitez-vous aller ?</h1>
                <p class="mt-2 text-sm text-white/80">Recherchez votre prochain trajet avec Wassalni.</p>

                <form action="{{ route('trajets.index') }}" method="GET" class="mt-7 grid gap-4 rounded-2xl bg-white p-5 md:grid-cols-4">
                    <div>
                        <label for="ville_depart_id" class="form-label">Ville de départ</label>
                        <select name="ville_depart_id" id="ville_depart_id" class="form-input">
                            <option value="">Toutes les villes</option>
                            @foreach ($villes as $ville)
                                <option value="{{ $ville->id }}" @selected(request('ville_depart_id') == $ville->id)>
                                    {{ $ville->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="ville_arrivee_id" class="form-label">Ville d'arrivée</label>
                        <select name="ville_arrivee_id" id="ville_arrivee_id" class="form-input">
                            <option value="">Toutes les villes</option>
                            @foreach ($villes as $ville)
                                <option value="{{ $ville->id }}" @selected(request('ville_arrivee_id') == $ville->id)>
                                    {{ $ville->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="date_depart" class="form-label">Date du départ</label>
                        <input type="date" name="date_depart" id="date_depart"
                            min="{{ now()->toDateString() }}"
                            value="{{ request('date_depart') }}"
                            class="form-input">
                    </div>

                    <div class="flex items-end">
                        <button type="submit" class="btn-primary w-full">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="7"/>
                                <path stroke-linecap="round" d="m16 16 4 4"/>
                            </svg>
                            Rechercher
                        </button>
                    </div>
                </form>
            </div>

            <div>
                <div class="mb-5 flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                    <div>
                        <h2 class="text-xl font-extrabold text-[#123D3A]">Trajets disponibles</h2>
                        <p class="mt-1 text-sm text-gray-500">{{ $trajets->total() }} trajet(s) trouvé(s)</p>
                    </div>

                    @if (request()->hasAny(['ville_depart_id', 'ville_arrivee_id', 'date_depart']))
                        <a href="{{ route('trajets.index') }}" class="text-sm font-semibold text-[#168B78] hover:underline">
                            Effacer les filtres
                        </a>
                    @endif
                </div>

                @if ($trajets->isEmpty())
                    <div class="rounded-2xl border border-dashed border-[#C9DDD6] bg-white px-6 py-16 text-center">
                        <div class="flex justify-center text-[#168B78]">
                            <svg class="h-14 w-14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14l1-6-2-5H6l-2 5 1 6Z"/>
                                <path stroke-linecap="round" d="M5 11h14M7 17v2m10-2v2"/>
                                <circle cx="7.5" cy="14" r="1"/>
                                <circle cx="16.5" cy="14" r="1"/>
                            </svg>
                        </div>
                        <h3 class="mt-4 text-lg font-bold text-[#123D3A]">Aucun trajet disponible</h3>
                        <p class="mt-2 text-sm text-gray-500">Essayez de modifier vos critères de recherche.</p>
                    </div>
                @else
                    <div class="grid gap-5 lg:grid-cols-2">
                        @foreach ($trajets as $trajet)
                            <div class="rounded-2xl border border-[#E7EEEB] bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <span class="rounded-full bg-[#DDF3EC] px-3 py-1 text-xs font-bold text-[#168B78]">
                                            Trajet disponible
                                        </span>
                                        <h3 class="mt-4 text-xl font-extrabold text-[#123D3A]">
                                            {{ $trajet->villeDepart->nom }} → {{ $trajet->villeArrivee->nom }}
                                        </h3>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-2xl font-extrabold text-[#168B78]">
                                            {{ number_format((float) $trajet->prix, 2, ',', ' ') }}
                                        </p>
                                        <p class="text-xs text-gray-500">DT / place</p>
                                    </div>
                                </div>

                                <div class="my-5 grid grid-cols-2 gap-4 rounded-xl bg-[#F5F8F7] p-4">
                                    <div>
                                        <p class="text-xs text-gray-500">Date de départ</p>
                                        <p class="mt-1 font-bold text-[#123D3A]">{{ $trajet->date_depart->format('d/m/Y') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500">Heure de départ</p>
                                        <p class="mt-1 font-bold text-[#123D3A]">{{ $trajet->date_depart->format('H:i') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500">Arrivée estimée</p>
                                        <p class="mt-1 font-bold text-[#123D3A]">{{ $trajet->date_arrivee->format('H:i') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500">Places disponibles</p>
                                        <p class="mt-1 font-bold text-[#168B78]">{{ $trajet->places_disponibles }} place(s)</p>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between gap-3 border-t border-gray-100 pt-4">
                                    <div>
                                        <p class="text-xs text-gray-500">Conducteur</p>
                                        <p class="mt-1 font-semibold text-[#123D3A]">{{ $trajet->conducteur->name }}</p>
                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ $trajet->vehicule->marque }} {{ $trajet->vehicule->modele }}
                                        </p>
                                    </div>
                                    <span class="inline-flex items-center gap-2 rounded-xl bg-[#DDF3EC] px-3 py-2 text-sm font-semibold text-[#168B78]">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14l1-6-2-5H6l-2 5 1 6Z"/>
                                            <path stroke-linecap="round" d="M5 11h14M7 17v2m10-2v2"/>
                                            <circle cx="7.5" cy="14" r="1"/>
                                            <circle cx="16.5" cy="14" r="1"/>
                                        </svg>
                                        Covoiturage
                                    </span>
                                </div>

                                @if ($trajet->description)
                                    <p class="mt-4 text-sm leading-6 text-gray-500">{{ $trajet->description }}</p>
                                @endif

                                <a href="{{ route('trajets.show', $trajet) }}" class="btn-primary mt-5 w-full">
                                    Voir les détails et réserver
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                                    </svg>
                                </a>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $trajets->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
