
<x-app-layout>
    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h1 class="text-3xl font-bold text-[#123D3A]">Mes Trajets</h1>
                    <p class="mt-2 text-sm text-gray-500">Gérez les trajets que vous avez publiés.</p>
                </div>
                <a href="{{ route('trajets.create') }}" class="btn-primary">
                    + Publier un trajet
                </a>
            </div>

            @if (session('success'))
                <div class="mb-6 flex items-center gap-3 rounded-2xl px-5 py-4 shadow-sm"
                     style="background-color: #ecfdf5; border: 1px solid #a7f3d0;">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full"
                         style="background-color: #d1fae5; color: #047857;">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold" style="color: #065f46;">Opération réussie</p>
                        <p class="mt-1 text-sm" style="color: #047857;">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 flex items-center gap-3 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 shadow-sm">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-red-800">Une erreur est survenue</p>
                        <p class="mt-1 text-sm text-red-700">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @if ($trajets->isEmpty())
                <div class="form-card py-12 text-center">
                    <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-[#DDF3EC]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-[#123D3A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 19c3-2 5-2 9 0s6 2 9 0V5c-3 2-5 2-9 0S6 3 3 5v14Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14"/>
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-[#123D3A]">Aucun trajet publié</h2>
                    <p class="mt-2 text-gray-500">Vous n'avez pas encore proposé de trajet aux passagers.</p>
                    <a href="{{ route('trajets.create') }}" class="btn-primary mt-6">
                        Publier mon premier trajet
                    </a>
                </div>
            @else
                <div class="mb-6 flex flex-wrap gap-3">
                    <div class="rounded-xl border border-gray-100 bg-white px-5 py-3 shadow-sm">
                        <p class="text-sm text-gray-500">Total des trajets</p>
                        <p class="text-2xl font-bold text-[#123D3A]">{{ $trajets->total() }}</p>
                    </div>
                </div>

                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($trajets as $trajet)
                        <div class="form-card">

                            <div class="mb-5 flex items-start justify-between gap-3">
                                <span class="rounded-full bg-[#DDF3EC] px-3 py-1 text-xs font-semibold text-[#168B78]">
                                    {{ $trajet->date_depart->format('d/m/Y') }}
                                </span>

                                @if ($trajet->statut === 'en_attente')
                                    <span class="status-badge bg-amber-100 text-amber-700">En attente</span>
                                @elseif ($trajet->statut === 'approuve')
                                    <span class="status-badge bg-green-100 text-green-700">Approuvé</span>
                                @elseif ($trajet->statut === 'refuse')
                                    <span class="status-badge bg-red-100 text-red-700">Refusé</span>
                                @endif
                            </div>

                            <div class="mb-5">
                                <h2 class="text-lg font-bold text-[#123D3A]">
                                    {{ $trajet->villeDepart->nom }}
                                </h2>

                                <div class="my-2 flex items-center gap-2 text-[#168B78]">
                                    <div class="h-2 w-2 rounded-full bg-[#168B78]"></div>
                                    <div class="h-7 border-l-2 border-dashed border-[#A7D9CC]"></div>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                                    </svg>
                                </div>

                                <h2 class="text-lg font-bold text-[#123D3A]">
                                    {{ $trajet->villeArrivee->nom }}
                                </h2>
                            </div>

                            <div class="space-y-4 border-t border-gray-100 pt-5 text-sm text-gray-600">

                                <div class="flex items-center gap-3">
                                    <svg class="h-5 w-5 shrink-0 text-[#168B78]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                                    </svg>
                                    <span>Départ : <strong class="text-gray-800">{{ $trajet->date_depart->format('d/m/Y à H:i') }}</strong></span>
                                </div>

                                <div class="flex items-center gap-3">
                                    <svg class="h-5 w-5 shrink-0 text-[#168B78]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                                        <path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18"/>
                                    </svg>
                                    <span>Arrivée Estimée : <strong class="text-gray-800">{{ $trajet->date_arrivee->format('d/m/Y à H:i') }}</strong></span>
                                </div>

                                <div class="flex items-center gap-3">
                                    <svg class="h-5 w-5 shrink-0 text-[#168B78]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14l1-5-2-5H6l-2 5 1 5Z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 12h16"/>
                                        <circle cx="7.5" cy="15" r="1"/>
                                        <circle cx="16.5" cy="15" r="1"/>
                                    </svg>
                                    <span>{{ $trajet->vehicule->marque }} {{ $trajet->vehicule->modele }}</span>
                                </div>

                                <div class="flex items-center gap-3">
                                    <svg class="h-5 w-5 shrink-0 text-[#168B78]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                        <circle cx="9" cy="8" r="3"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 19v-1a6 6 0 0 1 12 0v1M16 5a3 3 0 0 1 0 6m2 2a5 5 0 0 1 3 5v1"/>
                                    </svg>
                                    <span>Places disponibles : <strong class="text-gray-800">{{ $trajet->places_disponibles }} / {{ $trajet->nombre_places }}</strong></span>
                                </div>

                                <div class="flex items-center gap-3">
                                    <svg class="h-5 w-5 shrink-0 text-[#168B78]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 2v20m5-15H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                                    </svg>
                                    <span>Prix par place : <strong class="text-gray-800">{{ number_format($trajet->prix, 2) }} DT</strong></span>
                                </div>

                            </div>

                            @if ($trajet->description)
                                <p class="mt-4 border-t border-gray-100 pt-4 text-sm text-gray-500">
                                    {{ $trajet->description }}
                                </p>
                            @endif
                            <div class="mt-6 border-t border-gray-100 pt-5">
                        @if ($trajet->reservations()->exists())
                        <a href="{{ route('conducteur.trajets.show', $trajet) }}"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#123D3A] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#168B78]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z"/>
                            </svg>
                            Voir les détails et les passagers
                        </a>
                        @endif

                        @if (in_array($trajet->statut, ['en_attente', 'refuse']) && !$trajet->reservations()->where('statut', 'confirmee')->exists())
                            <div class="mt-3 flex gap-3">
                                <a href="{{ route('conducteur.trajets.edit', $trajet) }}" class="btn-secondary flex-1">
                                    Modifier
                                </a>

                                <form action="{{ route('conducteur.trajets.destroy', $trajet) }}" method="POST" class="flex-1"
                                    onsubmit="return confirm('Voulez-vous vraiment supprimer ce trajet ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger w-full">
                                        Supprimer
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>

                        </div>
                    @endforeach
                </div>
                
                    {{ $trajets->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
