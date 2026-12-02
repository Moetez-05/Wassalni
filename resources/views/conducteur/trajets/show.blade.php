
<x-app-layout>
    <div class="min-h-screen bg-[#F5F8F7] py-10">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

            @php
                $statutVoyage = $trajet->est_effectue ? 'Effectué' : 'Non effectué';
                $couleurVoyage = $trajet->est_effectue
                    ? 'bg-emerald-100 text-emerald-800'
                    : 'bg-amber-100 text-amber-800';
            @endphp

            <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <a href="{{ route('conducteur.trajets.index') }}"
                       class="inline-flex items-center gap-2 text-sm font-semibold text-[#168B78] hover:text-[#123D3A]">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        Retour à mes trajets
                    </a>

                    <h1 class="mt-4 text-3xl font-extrabold text-[#123D3A]">
                        Détails du trajet
                    </h1>
                    <p class="mt-2 text-sm text-gray-500">
                        Consultez les informations et les réservations de votre trajet.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <span class="inline-flex w-fit items-center rounded-full px-4 py-2 text-sm font-bold
                        {{ $trajet->statut === 'approuve' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $trajet->statut === 'en_attente' ? 'bg-yellow-100 text-yellow-700' : '' }}
                        {{ $trajet->statut === 'refuse' ? 'bg-red-100 text-red-700' : '' }}">
                        {{ [
                            'approuve' => 'Approuvé',
                            'en_attente' => 'En attente',
                            'refuse' => 'Refusé'
                        ][$trajet->statut] ?? $trajet->statut }}
                    </span>

                    <span class="inline-flex w-fit items-center rounded-full px-4 py-2 text-sm font-bold {{ $couleurVoyage }}">
                        Voyage : {{ $statutVoyage }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                <div class="space-y-6 lg:col-span-2">

                    <div class="rounded-2xl border border-[#E7EEEB] bg-white p-6 shadow-sm">
                        <h2 class="mb-6 text-lg font-bold text-[#123D3A]">
                            Informations du trajet
                        </h2>

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                            <div>
                                <p class="text-sm text-gray-500">Ville de départ</p>
                                <p class="mt-1 font-bold text-[#123D3A]">
                                    {{ $trajet->villeDepart->nom }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Ville d'arrivée</p>
                                <p class="mt-1 font-bold text-[#123D3A]">
                                    {{ $trajet->villeArrivee->nom }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Date de départ</p>
                                <p class="mt-1 font-semibold text-gray-800">
                                    {{ $trajet->date_depart->format('d/m/Y à H:i') }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Date d'arrivée</p>
                                <p class="mt-1 font-semibold text-gray-800">
                                    {{ $trajet->date_arrivee->format('d/m/Y à H:i') }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Prix par place</p>
                                <p class="mt-1 font-bold text-[#168B78]">
                                    {{ number_format($trajet->prix, 2) }} DT
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Véhicule</p>
                                <p class="mt-1 font-semibold text-gray-800">
                                    {{ $trajet->vehicule->marque ?? 'Non renseigné' }}
                                    {{ $trajet->vehicule->modele ?? '' }}
                                </p>
                            </div>

                        </div>

                        @if($trajet->description)
                            <div class="mt-6 border-t border-[#E7EEEB] pt-5">
                                <p class="text-sm text-gray-500">Description</p>
                                <p class="mt-2 text-gray-700">{{ $trajet->description }}</p>
                            </div>
                        @endif
                    </div>

                    <div class="rounded-2xl border border-[#E7EEEB] bg-white p-6 shadow-sm">
                        <div class="mb-6 flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                            <h2 class="text-lg font-bold text-[#123D3A]">
                                Passagers et réservations
                            </h2>
                            <span class="rounded-full bg-[#DDF3EC] px-3 py-1 text-sm font-bold text-[#168B78]">
                                {{ $trajet->reservations->where('statut', 'confirmee')->count() }} réservation(s) confirmée(s)
                            </span>
                        </div>

                        @php
                            $reservationsConfirmees = $trajet->reservations->where('statut', 'confirmee');
                        @endphp

                        @if($reservationsConfirmees->isEmpty())
                            <div class="rounded-xl bg-[#F5F8F7] px-5 py-10 text-center">
                                <p class="font-semibold text-[#123D3A]">Aucune réservation confirmée</p>
                                <p class="mt-2 text-sm text-gray-500">
                                    Les passagers ayant réservé ce trajet apparaîtront ici.
                                </p>
                            </div>
                        @else
                            <div class="space-y-4">
                                @foreach($reservationsConfirmees as $reservation)
                                    <div class="rounded-xl border border-[#E7EEEB] p-4">
                                        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                                            <div>
                                                <h3 class="font-bold text-[#123D3A]">
                                                    {{ $reservation->user->name }}
                                                </h3>
                                                <p class="mt-1 text-sm text-gray-500">
                                                    {{ $reservation->user->email }}
                                                </p>
                                                 
                                                    <a href="tel:{{ $reservation->user->telephone }}"
                                                    class="mt-1 block font-medium text-[#168B78] hover:underline">
                                                        {{ $reservation->user->telephone }}
                                                    </a>
                                            
                                            </div>

                                            <div class="sm:text-right">
                                                <p class="text-sm text-gray-500">
                                                    {{ $reservation->nombre_places }} place(s)
                                                </p>
                                                <p class="mt-1 font-bold text-[#168B78]">
                                                    {{ number_format($reservation->prix_total, 2) }} DT
                                                </p>
                                                <span class="mt-2 inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                                    Confirmée
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                </div>

                <div class="space-y-6">

                    @if(!$trajet->est_effectue && $trajet->statut === 'approuve' && !$trajet->date_depart->isFuture())
                        <div class="rounded-2xl border border-[#E7EEEB] bg-white p-6 shadow-sm">
                            <h2 class="text-lg font-bold text-[#123D3A]">
                                Terminer le trajet
                            </h2>

                            <p class="mt-2 text-sm text-gray-500">
                                Si vous avez terminé ce voyage, vous pouvez confirmer son achèvement.
                            </p>

                            <form action="{{ route('conducteur.trajets.terminer', $trajet) }}" method="POST" class="mt-5">
                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                    onclick="return confirm('Confirmer que ce trajet est terminé ?')"
                                    class="w-full rounded-xl bg-[#168B78] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#123D3A]">
                                    Marquer comme effectué
                                </button>
                            </form>
                        </div>
                    @endif

                    <div class="rounded-2xl border border-[#E7EEEB] bg-white p-6 shadow-sm">
                        <h2 class="mb-5 text-lg font-bold text-[#123D3A]">
                            Résumé du trajet
                        </h2>

                        <div class="space-y-5">
                            <div>
                                <p class="text-sm text-gray-500">Nombre total de places</p>
                                <p class="mt-1 text-2xl font-extrabold text-[#123D3A]">
                                    {{ $trajet->nombre_places }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Places disponibles</p>
                                <p class="mt-1 text-2xl font-extrabold text-[#168B78]">
                                    {{ $trajet->places_disponibles }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Places réservées</p>
                                <p class="mt-1 text-2xl font-extrabold text-[#123D3A]">
                                    {{ $trajet->nombre_places - $trajet->places_disponibles }}
                                </p>
                            </div>

                            <div class="border-t border-[#E7EEEB] pt-5">
                                <p class="text-sm text-gray-500">Revenu des réservations confirmées</p>
                                <p class="mt-1 text-2xl font-extrabold text-[#168B78]">
                                    {{ number_format($reservationsConfirmees->sum('prix_total'), 2) }} DT
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
