
<x-app-layout>
    <div class="min-h-screen bg-[#F5F8F7] py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8">
            

                <h1 class="mt-4 text-3xl font-extrabold text-[#123D3A]">
                    Réservations reçues
                </h1>
                <p class="mt-2 text-sm text-gray-500">
                    Consultez les passagers qui ont réservé vos trajets.
                </p>
            </div>

            @if(session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-6 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-[#E7EEEB] bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Total des réservations</p>
                    <p class="mt-2 text-3xl font-extrabold text-[#123D3A]">
                        {{ $reservations->total() }}
                    </p>
                </div>

                <div class="rounded-2xl border border-[#E7EEEB] bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Réservations confirmées sur cette page</p>
                    <p class="mt-2 text-3xl font-extrabold text-[#168B78]">
                        {{ $reservations->getCollection()->where('statut', 'confirmee')->count() }}
                    </p>
                </div>
            </div>

            @if($reservations->isEmpty())
                <div class="rounded-2xl border border-[#E7EEEB] bg-white px-6 py-14 text-center shadow-sm">
                    <h2 class="text-xl font-bold text-[#123D3A]">
                        Aucune réservation reçue
                    </h2>
                    <p class="mt-2 text-sm text-gray-500">
                        Les réservations de vos trajets apparaîtront ici.
                    </p>
                    <a href="{{ route('conducteur.trajets.index') }}"
                       class="mt-6 inline-flex rounded-xl bg-[#123D3A] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#168B78]">
                        Consulter mes trajets
                    </a>
                </div>
            @else
                <div class="space-y-5">
                    @foreach($reservations as $reservation)
                        <div class="overflow-hidden rounded-2xl border border-[#E7EEEB] bg-white shadow-sm">

                            <div class="flex flex-col justify-between gap-3 border-b border-[#E7EEEB] bg-[#FAFCFB] px-6 py-4 sm:flex-row sm:items-center">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                        Réservation #{{ $reservation->id }}
                                    </p>
                                    <h2 class="mt-1 font-bold text-[#123D3A]">
                                        {{ $reservation->trajet->villeDepart->nom }}
                                        <span class="mx-1 text-[#168B78]">→</span>
                                        {{ $reservation->trajet->villeArrivee->nom }}
                                    </h2>
                                </div>

                                @if($reservation->statut === 'confirmee')
                                    <span class="w-fit rounded-full bg-green-100 px-4 py-2 text-xs font-bold text-green-700">
                                        Confirmée
                                    </span>
                                @else
                                    <span class="w-fit rounded-full bg-red-100 px-4 py-2 text-xs font-bold text-red-700">
                                        Annulée
                                    </span>
                                @endif
                            </div>

                            <div class="grid gap-6 p-6 lg:grid-cols-3">

                                <div class="lg:col-span-2">
                                    <h3 class="mb-4 text-sm font-bold text-[#123D3A]">
                                        Informations du passager
                                    </h3>

                                    <div class="grid gap-4 sm:grid-cols-2">
                                        <div>
                                            <p class="text-xs text-gray-500">Nom du passager</p>
                                            <p class="mt-1 font-semibold text-gray-800">
                                                {{ $reservation->user->name }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-xs text-gray-500">Adresse e-mail</p>
                                            <a href="mailto:{{ $reservation->user->email }}"
                                               class="mt-1 block break-all font-medium text-[#168B78] hover:underline">
                                                {{ $reservation->user->email }}
                                            </a>
                                        </div>

                                        <div>
                                            <p class="text-xs text-gray-500">Téléphone</p>
                                            @if($reservation->user->telephone)
                                                <a href="tel:{{ $reservation->user->telephone }}"
                                                   class="mt-1 block font-medium text-[#168B78] hover:underline">
                                                    {{ $reservation->user->telephone }}
                                                </a>
                                            @else
                                                <p class="mt-1 text-gray-500">Non renseigné</p>
                                            @endif
                                        </div>

                                        <div>
                                            <p class="text-xs text-gray-500">Date de réservation</p>
                                            <p class="mt-1 font-medium text-gray-800">
                                                {{ $reservation->created_at->format('d/m/Y à H:i') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="rounded-xl bg-[#F5F8F7] p-5">
                                    <h3 class="mb-4 text-sm font-bold text-[#123D3A]">
                                        Détails de la réservation
                                    </h3>

                                    <div class="space-y-4">
                                        <div>
                                            <p class="text-xs text-gray-500">Date du trajet</p>
                                            <p class="mt-1 font-semibold text-gray-800">
                                                {{ $reservation->trajet->date_depart->format('d/m/Y à H:i') }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-xs text-gray-500">Nombre de places</p>
                                            <p class="mt-1 font-semibold text-gray-800">
                                                {{ $reservation->nombre_places }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-xs text-gray-500">Prix unitaire</p>
                                            <p class="mt-1 font-semibold text-gray-800">
                                                {{ number_format($reservation->prix_unitaire, 2) }} DT
                                            </p>
                                        </div>

                                        <div class="border-t border-[#DCE8E3] pt-4">
                                            <p class="text-xs text-gray-500">Montant total</p>
                                            <p class="mt-1 text-2xl font-extrabold text-[#168B78]">
                                                {{ number_format($reservation->prix_total, 2) }} DT
                                            </p>
                                        </div>
                                    </div>
                                </div>

                            </div>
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
