
<x-app-layout>
    <div class="min-h-screen bg-[#F5F8F7] py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                
                <div>
                    <div class="mb-3 flex items-center gap-2 text-sm font-semibold text-[#168B78]">
                        <span class="h-2 w-2 rounded-full bg-[#168B78]"></span>
                        ESPACE PASSAGER
                    </div>
                    <h1 class="text-3xl font-bold tracking-tight text-[#123D3A] sm:text-4xl">
                        Mes Favoris
                    </h1>
                    <p class="mt-2 text-gray-500">
                        Retrouvez ici vos favoris pour accéder rapidement aux trajets que vous aimez.
                    </p>
                </div>

                <a href="{{ route('trajets.index') }}" class="btn-secondary">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m7 7-7-7 7-7"/>
                    </svg>
                    Rechercher un trajet
                </a>
            </div>

            @if (session('success'))
                <div class="mb-6 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-green-800">
                    <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if ($favoris->isEmpty())
                <div class="form-card py-12 text-center">
                    <div class="mb-4 flex justify-center text-[#168B78]">
                        <div class="flex h-20 w-20 items-center justify-center rounded-full bg-[#DDF3EC]">
                            <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>
                            </svg>
                        </div>
                    </div>
                    <h2 class="text-xl font-bold text-[#123D3A]">Aucun favori pour le moment</h2>
                    <p class="mt-2 text-gray-500">Ajoutez des trajets à vos favoris pour les retrouver facilement.</p>
                    <a href="{{ route('trajets.index') }}" class="btn-primary mt-6">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="7"/>
                            <path stroke-linecap="round" d="m16 16 4 4"/>
                        </svg>
                        Rechercher un trajet
                    </a>
                </div>
            @else
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($favoris as $favori)
                        @php
                            $trajet = $favori->trajet;
                        @endphp

                        @if ($trajet)
                            <div class="form-card transition duration-200 hover:-translate-y-1 hover:shadow-lg">
                                <div class="mb-5 flex items-center justify-between gap-3">
                                    <span class="inline-flex items-center gap-2 text-sm font-semibold text-[#168B78]">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>
                                        </svg>
                                        Trajet favori
                                    </span>
                                    <span class="text-lg font-bold text-[#168B78]">
                                        {{ number_format($trajet->prix, 2) }} DT
                                    </span>
                                </div>

                                <div class="mb-5 rounded-2xl bg-[#F5F8F7] p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#DDF3EC] text-[#168B78]">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <circle cx="12" cy="12" r="4"/>
                                            </svg>
                                        </div>
                                        <div class="text-lg font-bold text-[#123D3A]">
                                            {{ $trajet->villeDepart->nom }}
                                        </div>
                                    </div>

                                    <div class="ml-4 my-1 h-7 border-l-2 border-dashed border-[#A9D8CA]"></div>

                                    <div class="flex items-center gap-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#DDF3EC] text-[#168B78]">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/>
                                                <circle cx="12" cy="10" r="2"/>
                                            </svg>
                                        </div>
                                        <div class="text-lg font-bold text-[#123D3A]">
                                            {{ $trajet->villeArrivee->nom }}
                                        </div>
                                    </div>
                                </div>

                                <div class="space-y-4 text-sm text-gray-600">
                                    <div class="flex items-center gap-3">
                                        <svg class="h-5 w-5 shrink-0 text-[#168B78]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                                            <path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18"/>
                                        </svg>
                                        <span>{{ $trajet->date_depart->format('d/m/Y à H:i') }}</span>
                                    </div>

                                    <div class="flex items-center gap-3">
                                        <svg class="h-5 w-5 shrink-0 text-[#168B78]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14l1-6-2-5H6l-2 5 1 6Z"/>
                                            <path stroke-linecap="round" d="M5 11h14M7 17v2m10-2v2"/>
                                            <circle cx="7.5" cy="14" r="1"/>
                                            <circle cx="16.5" cy="14" r="1"/>
                                        </svg>
                                        <span>{{ $trajet->vehicule->marque }} {{ $trajet->vehicule->modele }}</span>
                                    </div>

                                    <div class="flex items-center gap-3">
                                        <svg class="h-5 w-5 shrink-0 text-[#168B78]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <circle cx="12" cy="8" r="4"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                                        </svg>
                                        <span>{{ $trajet->conducteur->name }}</span>
                                    </div>

                                    <div class="flex items-center gap-3">
                                        <svg class="h-5 w-5 shrink-0 text-[#168B78]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 11V8a3 3 0 0 1 3-3h8a3 3 0 0 1 3 3v3M5 11h14a2 2 0 0 1 2 2v6h-3v-2H6v2H3v-6a2 2 0 0 1 2-2Z"/>
                                        </svg>
                                        <span>{{ $trajet->places_disponibles }} place(s) disponible(s)</span>
                                    </div>
                                </div>

                                <div class="mt-6 flex flex-col gap-3 border-t border-gray-100 pt-5">
                                    @if ($trajet->statut === 'approuve' && $trajet->date_depart->isFuture() && $trajet->places_disponibles > 0)
                                        <a href="{{ route('trajets.show', $trajet) }}" class="btn-primary w-full">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                                                <circle cx="12" cy="12" r="3"/>
                                            </svg>
                                            Voir le trajet
                                        </a>
                                    @else
                                        <span class="inline-flex items-center justify-center gap-2 rounded-xl bg-gray-100 px-4 py-3 text-center text-sm text-gray-500">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <circle cx="12" cy="12" r="9"/>
                                                <path stroke-linecap="round" d="M12 8v5m0 3h.01"/>
                                            </svg>
                                            Trajet non disponible
                                        </span>
                                    @endif

                                    <form action="{{ route('favoris.destroy', $favori) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger w-full">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18m-2 0-.9 14H5.9L5 6m4 0V4h6v2m-5 4v6m4-6v6"/>
                                            </svg>
                                            Retirer des favoris
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $favoris->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
