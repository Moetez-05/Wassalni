
<x-app-layout>
    <div class="min-h-screen bg-[#F5F8F7]">
        <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">

            <a href="{{ route('trajets.index') }}"
                class="mb-7 inline-flex items-center gap-2 text-sm font-semibold text-[#168B78] transition hover:text-[#123D3A]">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m7 7-7-7 7-7"/>
                </svg>
                Retour aux trajets
            </a>

            @if(session('success'))
                <div class="mb-6 flex items-center gap-3 rounded-2xl border border-green-200 bg-green-50 p-4 text-green-700">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-green-100">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                        </svg>
                    </span>
                    <p class="font-medium">{{ session('success') }}</p>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-red-700">
                    <p class="font-semibold">Vérifiez les informations saisies.</p>
                    @foreach($errors->all() as $error)
                        <p class="mt-1 text-sm">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @php
                $statutVoyage = $trajet->est_effectue ? 'Effectué' : 'Non effectué';
                $couleurVoyage = $trajet->est_effectue
                    ? 'bg-emerald-100 text-emerald-800'
                    : 'bg-amber-100 text-amber-800';
            @endphp

            <div class="overflow-hidden rounded-3xl bg-[#123D3A] shadow-lg">
                <div class="p-7 sm:p-10">
                    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                        <span class="rounded-full bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-wider text-green-100">
                            Détails du trajet
                        </span>

                        <div class="flex flex-wrap items-center gap-3">
                            <span class="rounded-full px-4 py-2 text-sm font-bold {{ $couleurVoyage }}">
                                {{ $statutVoyage }}
                            </span>

                            <span class="inline-flex items-center gap-2 rounded-full bg-[#168B78] px-4 py-2 text-sm font-semibold text-white">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m12-13a4 4 0 1 1-8 0 4 4 0 0 1 8 0Zm2 5h4m-2-2v4"/>
                                </svg>
                                {{ $trajet->places_disponibles }} places disponibles
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-col items-start gap-5 sm:flex-row sm:items-center">
                        <div class="flex-1">
                            <p class="mb-2 text-sm text-green-200">Ville de départ</p>
                            <h1 class="text-3xl font-bold text-white sm:text-4xl">
                                {{ $trajet->villeDepart->nom }}
                            </h1>
                        </div>

                        <div class="flex items-center gap-3 text-[#5BD5B5]">
                            <div class="hidden h-px w-16 bg-[#5BD5B5] sm:block"></div>
                            <svg class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                            </svg>
                            <div class="hidden h-px w-16 bg-[#5BD5B5] sm:block"></div>
                        </div>

                        <div class="flex-1">
                            <p class="mb-2 text-sm text-green-200">Ville d'arrivée</p>
                            <h2 class="text-3xl font-bold text-white sm:text-4xl">
                                {{ $trajet->villeArrivee->nom }}
                            </h2>
                        </div>
                    </div>

                    <div class="mt-8 border-t border-white/15 pt-6">
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <p class="text-sm text-green-200">Votre conducteur</p>
                                <p class="mt-1 text-lg font-semibold text-white">
                                    {{ $trajet->conducteur->name }}
                                </p>
                            </div>
                            <div class="text-left sm:text-right">
                                <p class="text-sm text-green-200">Prix par place</p>
                                <p class="mt-1 text-3xl font-bold text-[#5BD5B5]">
                                    {{ number_format((float) $trajet->prix, 2) }} DT
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 grid items-start gap-6 lg:grid-cols-5">

                <div class="space-y-6 lg:col-span-3">
                    <div class="rounded-3xl border border-[#E7EEEB] bg-white p-7 shadow-sm">
                        <h2 class="text-xl font-bold text-[#123D3A]">
                            Informations du voyage
                        </h2>
                        <p class="mt-1 text-sm text-gray-500">
                            Retrouvez tous les détails de votre prochain déplacement.
                        </p>

                        <div class="mt-7 space-y-6">
                            <div class="flex gap-4">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#DDF3EC] text-[#168B78]">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                                        <path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 15 2 2 4-4"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Date et heure de départ</p>
                                    <p class="mt-1 font-bold text-[#263B38]">
                                        {{ $trajet->date_depart->format('d/m/Y à H:i') }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex gap-4">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#DDF3EC] text-[#168B78]">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m8 12 3 3 5-6"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Date et heure d'arrivée</p>
                                    <p class="mt-1 font-bold text-[#263B38]">
                                        {{ $trajet->date_arrivee->format('d/m/Y à H:i') }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex gap-4">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#DDF3EC] text-[#168B78]">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14l1-6-2-5H6l-2 5 1 6Z"/>
                                        <path stroke-linecap="round" d="M5 11h14M7 17v2m10-2v2"/>
                                        <circle cx="7.5" cy="14" r="1"/>
                                        <circle cx="16.5" cy="14" r="1"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Véhicule</p>
                                    <p class="mt-1 font-bold text-[#263B38]">
                                        {{ $trajet->vehicule->marque }} {{ $trajet->vehicule->modele }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex gap-4">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-[#DDF3EC] text-[#168B78]">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 11V8a3 3 0 0 1 3-3h8a3 3 0 0 1 3 3v3M5 11h14a2 2 0 0 1 2 2v6h-3v-2H6v2H3v-6a2 2 0 0 1 2-2Z"/>
                                        <path stroke-linecap="round" d="M7 8h3m4 0h3"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Places encore disponibles</p>
                                    <p class="mt-1 font-bold text-[#263B38]">
                                        {{ $trajet->places_disponibles }} / {{ $trajet->nombre_places }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        @if($trajet->description)
                            <div class="mt-7 border-t border-gray-100 pt-6">
                                <h3 class="font-bold text-[#123D3A]">À propos de ce trajet</h3>
                                <p class="mt-3 leading-7 text-gray-600">
                                    {{ $trajet->description }}
                                </p>
                            </div>
                        @endif
                    </div>

            <div x-data="{ afficherInfos: false }"
            class="rounded-3xl border border-[#E7EEEB] bg-white p-7 shadow-sm transition hover:shadow-md">

            <button type="button"
                @click="afficherInfos = !afficherInfos"
                class="flex w-full items-center justify-between text-left">

                <div>
                    <h2 class="text-xl font-bold text-[#123D3A]">
                        Votre conducteur
                    </h2>

                    <div class="mt-5 flex items-center gap-4">
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#DDF3EC] text-xl font-bold text-[#168B78]">
                            {{ strtoupper(substr($trajet->conducteur->name, 0, 1)) }}
                        </div>

                        <div>
                            <p class="font-bold text-[#263B38]">
                                {{ $trajet->conducteur->name }}
                            </p>
                            <p class="mt-1 text-sm text-gray-500">
                                Conducteur Wassalni
                            </p>
                        </div>
                    </div>
                </div>

                <svg class="h-6 w-6 shrink-0 text-[#168B78] transition-transform duration-300"
                    :class="{ 'rotate-180': afficherInfos }"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
                </svg>
            </button>

        <div x-show="afficherInfos"x-collapseclass="mt-6 space-y-4 border-t border-gray-100 pt-6">
        <div class="flex items-center gap-4 rounded-2xl bg-[#F5F8F7] p-4">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#DDF3EC] text-[#168B78]">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="m3 7 9 6 9-6"/>
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-xs text-gray-500">Adresse e-mail</p>
                <a href="mailto:{{ $trajet->conducteur->email }}"
                    class="break-all font-semibold text-[#168B78] hover:underline">
                    {{ $trajet->conducteur->email }}
                </a>
            </div>
        </div>

        <div class="flex items-center gap-4 rounded-2xl bg-[#F5F8F7] p-4">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#DDF3EC] text-[#168B78]">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 3h4l2 5-3 2a16 16 0 0 0 6 6l2-3 5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2Z"/>
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-500">Numéro de téléphone</p>
                <a href="tel:{{ $trajet->conducteur->telephone }}"
                    class="font-semibold text-[#168B78] hover:underline">
                    {{ $trajet->conducteur->telephone }}
                </a>
            </div>
        </div>

        <div class="rounded-2xl bg-[#F0F8F5] p-4 text-sm leading-6 text-[#35645B]">
            Vous pouvez contacter votre conducteur par téléphone ou par e-mail pour obtenir plus d'informations sur le trajet.
        </div>
    </div>
</div>


                   
                </div>

                <div class="lg:col-span-2">
                    <div class="sticky top-6 overflow-hidden rounded-3xl border border-[#E7EEEB] bg-white shadow-sm">
                        <div class="bg-[#123D3A] p-6 text-white">
                            <p class="text-sm text-green-200">Réservation</p>
                            <h2 class="mt-1 text-2xl font-bold">Réservez votre place</h2>
                            <p class="mt-2 text-sm text-green-100">
                                Quelques étapes pour confirmer votre voyage.
                            </p>
                        </div>

                        <div class="p-6">
                            @if ($favori)
                                <form action="{{ route('favoris.destroy', $favori) }}" method="POST" class="mb-6">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-secondary w-full">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>
                                        </svg>
                                        Retirer des favoris
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('favoris.store', $trajet) }}" method="POST" class="mb-6">
                                    @csrf
                                    <button type="submit" class="btn-secondary w-full">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>
                                        </svg>
                                        Ajouter aux favoris
                                    </button>
                                </form>
                            @endif

                            @if($trajet->places_disponibles > 0 && $trajet->date_depart->isFuture() && $trajet->statut === 'approuve')
                                <form action="{{ route('trajets.reserver', $trajet) }}" method="POST" id="reservation-form">
                                    @csrf

                                    <label for="nombre_places" class="form-label">
                                        Nombre de places
                                    </label>

                                    <input
                                        type="number"
                                        name="nombre_places"
                                        id="nombre_places"
                                        min="1"
                                        max="{{ $trajet->places_disponibles }}"
                                        value="{{ old('nombre_places', 1) }}"
                                        class="form-input"
                                        required
                                    >

                                    <p class="mt-2 text-xs text-gray-500">
                                        Maximum {{ $trajet->places_disponibles }} places disponibles.
                                    </p>

                                    @error('nombre_places')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror

                                    <div class="mt-7 rounded-2xl bg-[#F0F8F5] p-5">
                                        <div class="flex justify-between text-sm text-gray-500">
                                            <span>Prix par place</span>
                                            <span>{{ number_format((float) $trajet->prix, 2) }} DT</span>
                                        </div>

                                        <div class="mt-3 flex justify-between text-sm text-gray-500">
                                            <span>Nombre de places</span>
                                            <span id="places-display">1</span>
                                        </div>

                                        <div class="my-4 border-t border-[#D8EAE2]"></div>

                                        <div class="flex items-center justify-between gap-2">
                                            <span class="font-bold text-[#123D3A]">Total à payer</span>
                                            <span class="text-2xl font-bold text-[#168B78]" id="total-price">
                                                {{ number_format((float) $trajet->prix, 2) }} DT
                                            </span>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn-primary mt-6 w-full">
                                        Confirmer ma réservation
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                                        </svg>
                                    </button>

                                    <p class="mt-4 text-center text-xs leading-5 text-gray-400">
                                        En confirmant, vous acceptez de réserver les places sélectionnées pour ce trajet.
                                    </p>
                                </form>
                            @else
                                <div class="rounded-2xl bg-red-50 p-5 text-center">
                                    <div class="mb-3 flex justify-center text-red-500">
                                        <svg class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <circle cx="12" cy="12" r="9"/>
                                            <path stroke-linecap="round" d="M12 8v5m0 3h.01"/>
                                        </svg>
                                    </div>
                                    <p class="font-bold text-red-700">Réservation indisponible</p>
                                    <p class="mt-2 text-sm text-red-600">
                                        Ce trajet n'est pas approuvé, n'a plus de places disponibles ou sa date de départ est passée.
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($trajet->places_disponibles > 0 && $trajet->date_depart->isFuture() && $trajet->statut === 'approuve')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const input = document.getElementById('nombre_places');
                const total = document.getElementById('total-price');
                const placesDisplay = document.getElementById('places-display');
                const prix = {{ (float) $trajet->prix }};
                const maximum = {{ (int) $trajet->places_disponibles }};

                function updateTotal() {
                    let nombre = parseInt(input.value) || 1;
                    nombre = Math.max(1, Math.min(nombre, maximum));
                    input.value = nombre;
                    placesDisplay.textContent = nombre;
                    total.textContent = (prix * nombre).toFixed(2) + ' DT';
                }

                input.addEventListener('input', updateTotal);
                updateTotal();
            });
        </script>
    @endif
</x-app-layout>
