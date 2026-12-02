
<x-app-layout>
    <div class="min-h-screen bg-[#F5F8F7]">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">

            <div class="mb-10 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
                <div>
                    <div class="mb-3 flex items-center gap-2 text-sm font-semibold text-[#168B78]">
                        <span class="h-2 w-2 rounded-full bg-[#168B78]"></span>
                        ESPACE PASSAGER
                    </div>
                    <h1 class="text-3xl font-bold tracking-tight text-[#123D3A] sm:text-4xl">
                        Mes réservations
                    </h1>
                    <p class="mt-2 text-gray-500">
                        Retrouvez tous vos trajets et gérez vos réservations facilement.
                    </p>
                </div>

                <a href="{{ route('trajets.index') }}" class="btn-primary">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5"/>
                    </svg>
                    Trouver un trajet
                </a>
            </div>

            @if(session('success'))
                <div class="mb-6 flex items-center gap-3 rounded-2xl border border-green-200 bg-green-50 p-4 text-green-700">
                    <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                    </svg>
                    <p class="font-medium">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 flex items-center gap-3 rounded-2xl border border-red-200 bg-red-50 p-4 text-red-700">
                    <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.7 3.86a2 2 0 0 0-3.4 0Z"/>
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            @if($reservations->isEmpty())
                <div class="rounded-3xl border border-[#E7EEEB] bg-white px-6 py-20 text-center shadow-sm">
                    <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-[#DDF3EC] text-[#168B78]">
                        <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14l1-5-2-5H6l-2 5 1 5Zm0 0v2m14-2v2M4 12h16M7 17v-2m10 2v-2M8 7l1-3h6l1 3"/>
                            <circle cx="7.5" cy="13.5" r=".5" fill="currentColor"/>
                            <circle cx="16.5" cy="13.5" r=".5" fill="currentColor"/>
                        </svg>
                    </div>
                    <h2 class="mt-6 text-2xl font-bold text-[#123D3A]">
                        Aucun trajet réservé
                    </h2>
                    <p class="mx-auto mt-3 max-w-md text-gray-500">
                        Vous n'avez pas encore effectué de réservation. Trouvez votre prochain trajet avec Wassalni !
                    </p>
                    <a href="{{ route('trajets.index') }}" class="btn-primary mt-7">
                        Découvrir les trajets
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            @else
                <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-[#123D3A]">Historique de vos trajets</h2>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ $reservations->total() }} réservation(s) au total
                        </p>
                    </div>
                    <span class="rounded-full bg-[#DDF3EC] px-4 py-2 text-sm font-semibold text-[#168B78]">
                        Page {{ $reservations->currentPage() }}
                    </span>
                </div>

                <div class="space-y-5">
                    @foreach($reservations as $reservation)

                        @if(!$reservation->trajet)
                            <div class="rounded-2xl border border-orange-200 bg-orange-50 p-5">
                                <div class="flex items-center gap-3">
                                    <svg class="h-6 w-6 shrink-0 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.7 3.86a2 2 0 0 0-3.4 0Z"/>
                                    </svg>
                                    <div>
                                        <p class="font-bold text-orange-800">Trajet indisponible</p>
                                        <p class="mt-1 text-sm text-orange-700">
                                            Le trajet associé à la réservation #{{ $reservation->id }} n'existe plus.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            @continue
                        @endif

                        <div class="overflow-hidden rounded-3xl border border-[#E7EEEB] bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">

                            <div class="flex flex-col justify-between gap-5 p-6 sm:flex-row sm:items-center">
                                <div class="min-w-0 flex-1">
                                    <div class="mb-4 flex flex-wrap items-center gap-2">
                                        @if($reservation->statut === 'confirmee')
                                            <span class="inline-flex items-center gap-2 rounded-full bg-green-100 px-3 py-1.5 text-xs font-bold text-green-700">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                                                </svg>
                                                Confirmée
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-2 rounded-full bg-red-100 px-3 py-1.5 text-xs font-bold text-red-700">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18"/>
                                                </svg>
                                                Annulée
                                            </span>
                                        @endif

                                        <span class="text-xs text-gray-400">
                                            Réservation #{{ $reservation->id }}
                                        </span>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-3 text-xl font-bold text-[#123D3A] sm:text-2xl">
                                        <span>{{ $reservation->trajet->villeDepart->nom }}</span>
                                        <svg class="h-5 w-5 shrink-0 text-[#168B78]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7"/>
                                        </svg>
                                        <span>{{ $reservation->trajet->villeArrivee->nom }}</span>
                                    </div>

                                    <div class="mt-3 flex items-center gap-2 text-sm text-gray-500">
                                        <svg class="h-4 w-4 text-[#168B78]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 21a8 8 0 0 0-16 0m8-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/>
                                        </svg>
                                        Conducteur :
                                        <span class="font-semibold text-[#263B38]">
                                            {{ $reservation->trajet->conducteur->name }}
                                        </span>
                                    </div>
                                </div>

                                <div class="rounded-2xl bg-[#F0F8F5] px-6 py-4 sm:min-w-[180px] sm:text-right">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Prix total
                                    </p>
                                    <p class="mt-1 text-3xl font-bold text-[#168B78]">
                                        {{ number_format((float) $reservation->prix_total, 2) }}
                                        <span class="text-base">DT</span>
                                    </p>
                                </div>
                            </div>

                            <div class="grid gap-5 border-t border-[#EDF1EF] bg-[#FCFDFC] p-6 sm:grid-cols-2 lg:grid-cols-4">
                                <div class="flex items-start gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#DDF3EC] text-[#168B78]">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                                            <path stroke-linecap="round" d="M16 3v4M8 3v4M3 11h18"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500">Date de départ</p>
                                        <p class="mt-1 font-semibold text-[#263B38]">
                                            {{ $reservation->trajet->date_depart->format('d/m/Y') }}
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            {{ $reservation->trajet->date_depart->format('H:i') }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#DDF3EC] text-[#168B78]">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14l1-5-2-5H6l-2 5 1 5Zm0 0v2m14-2v2M4 12h16M8 7l1-3h6l1 3"/>
                                            <circle cx="7.5" cy="13.5" r=".5" fill="currentColor"/>
                                            <circle cx="16.5" cy="13.5" r=".5" fill="currentColor"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500">Véhicule</p>
                                        <p class="mt-1 font-semibold text-[#263B38]">
                                            {{ $reservation->trajet->vehicule->marque }}
                                            {{ $reservation->trajet->vehicule->modele }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#DDF3EC] text-[#168B78]">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <circle cx="9" cy="8" r="3"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 20a6 6 0 0 1 12 0m2-9a3 3 0 1 0 0-6m1 9a5 5 0 0 1 3 5"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500">Places réservées</p>
                                        <p class="mt-1 font-semibold text-[#263B38]">
                                            {{ $reservation->nombre_places }}
                                            {{ $reservation->nombre_places > 1 ? 'places' : 'place' }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#DDF3EC] text-[#168B78]">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <rect x="3" y="6" width="18" height="13" rx="2"/>
                                            <path stroke-linecap="round" d="M3 11h18m-13 4h4"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-500">Prix par place</p>
                                        <p class="mt-1 font-semibold text-[#263B38]">
                                            {{ number_format((float) $reservation->prix_unitaire, 2) }} DT
                                        </p>
                                    </div>
                                </div>
                            </div>

                            @if($reservation->statut === 'confirmee' && $reservation->trajet->date_depart->isFuture())
                                <div class="flex flex-col justify-between gap-4 border-t border-[#EDF1EF] px-6 py-5 sm:flex-row sm:items-center">
                                    <div class="flex items-center gap-2 text-sm text-gray-500">
                                        <svg class="h-5 w-5 shrink-0 text-[#168B78]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4"/>
                                        </svg>
                                        Votre trajet est confirmé. Bon voyage avec Wassalni !
                                    </div>

                                    <form action="{{ route('reservations.annuler', $reservation) }}"
                                        method="POST"
                                        onsubmit="return confirm('Voulez-vous vraiment annuler cette réservation ?')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="inline-flex items-center justify-center gap-2 rounded-xl border border-red-200 px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:border-red-600 hover:bg-red-50">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6 6 18"/>
                                            </svg>
                                            Annuler la réservation
                                        </button>
                                    </form>
                                </div>

                            @elseif($reservation->statut === 'confirmee')
                                @php
                                    $avis = $reservation->trajet->avis->firstWhere('passager_id', auth()->id());
                                @endphp

                                <div class="border-t border-[#EDF1EF] px-6 py-5">
                                    @if($avis)
                                        <div class="rounded-2xl bg-[#F0F8F5] p-5">
                                            <div class="flex flex-wrap items-center justify-between gap-3">
                                                <h3 class="font-bold text-[#123D3A]">Votre avis</h3>
                                                <span class="font-bold text-yellow-500">
                                                    {{ str_repeat('★', $avis->note) }}{{ str_repeat('☆', 5 - $avis->note) }}
                                                </span>
                                            </div>

                                            @if($avis->commentaire)
                                                <p class="mt-3 text-sm leading-6 text-gray-600">
                                                    {{ $avis->commentaire }}
                                                </p>
                                            @endif
                                        </div>

                                    @elseif($reservation->trajet->date_arrivee->isPast())
                                        <form action="{{ route('avis.store', $reservation->trajet) }}" method="POST">
                                            @csrf

                                            <h3 class="font-bold text-[#123D3A]">
                                                Comment s'est passé votre voyage ?
                                            </h3>
                                            <p class="mt-1 text-sm text-gray-500">
                                                Partagez votre expérience et aidez les autres passagers.
                                            </p>

                                            <div class="mt-5">
                                                <label for="note-{{ $reservation->id }}" class="form-label">
                                                    Votre note
                                                </label>
                                                <select name="note" id="note-{{ $reservation->id }}" class="form-input" required>
                                                    <option value="">Choisir une note</option>
                                                    <option value="5">★★★★★ - Excellent</option>
                                                    <option value="4">★★★★ - Très bien</option>
                                                    <option value="3">★★★ - Bien</option>
                                                    <option value="2">★★ - Moyen</option>
                                                    <option value="1">★ - Mauvais</option>
                                                </select>
                                                @error('note')
                                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <div class="mt-4">
                                                <label for="commentaire-{{ $reservation->id }}" class="form-label">
                                                    Votre commentaire (facultatif)
                                                </label>
                                                <textarea name="commentaire" id="commentaire-{{ $reservation->id }}" rows="3" maxlength="1000" class="form-input" placeholder="Racontez votre expérience..."></textarea>
                                                @error('commentaire')
                                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <button type="submit" class="btn-primary mt-5">
                                                Publier mon avis
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 7-7 7 7M12 5v14"/>
                                                </svg>
                                            </button>
                                        </form>

                                    @else
                                        <div class="flex items-center gap-2 text-sm text-gray-500">
                                            <svg class="h-5 w-5 shrink-0 text-[#168B78]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <circle cx="12" cy="12" r="9"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                                            </svg>
                                            Votre trajet est en cours. Vous pourrez donner votre avis après l'arrivée.
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $reservations->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
