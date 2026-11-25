
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-extrabold text-[#123D3A]">Mes avis reçus</h2>
            <p class="mt-1 text-sm text-gray-500">Consultez les évaluations laissées par vos passagers.</p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#F5F8F7] py-8">
        <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="grid gap-5 sm:grid-cols-2">
                <div class="rounded-2xl border border-[#E7EEEB] bg-white p-6 shadow-sm">
                    <p class="text-sm font-semibold text-gray-500">Note moyenne</p>
                    <div class="mt-3 flex items-center gap-3">
                        <span class="text-4xl font-extrabold text-[#123D3A]">
                            {{ $totalAvis > 0 ? number_format($moyenne, 1) : '0.0' }}
                        </span>
                        <div>
                            <div class="flex items-center gap-1 text-amber-400">
                                @for ($i = 1; $i <= 5; $i++)
                                    <svg class="h-5 w-5" fill="{{ $i <= round($moyenne ?? 0) ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/>
                                    </svg>
                                @endfor
                            </div>
                            <p class="mt-1 text-xs text-gray-400">Sur 5 étoiles</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-[#E7EEEB] bg-white p-6 shadow-sm">
                    <p class="text-sm font-semibold text-gray-500">Nombre total d'avis</p>
                    <p class="mt-3 text-4xl font-extrabold text-[#123D3A]">{{ $totalAvis }}</p>
                    <p class="mt-1 text-xs text-gray-400">Évaluations reçues de vos passagers</p>
                </div>
            </div>

            <div>
                <div class="mb-5">
                    <h3 class="text-xl font-extrabold text-[#123D3A]">Tous les avis</h3>
                    <p class="mt-1 text-sm text-gray-500">Les commentaires et les notes de vos passagers.</p>
                </div>

                @forelse ($avis as $item)
                    <div class="mb-4 rounded-2xl border border-[#E7EEEB] bg-white p-6 shadow-sm">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <h4 class="font-bold text-[#123D3A]">
                                    {{ $item->passager->name ?? 'Passager inconnu' }}
                                </h4>

                                <p class="mt-1 text-sm text-gray-500">
                                    {{ $item->trajet->villeDepart->nom ?? 'Départ inconnu' }}
                                    →
                                    {{ $item->trajet->villeArrivee->nom ?? 'Arrivée inconnue' }}
                                </p>
                            </div>

                            <div class="sm:text-right">
                                <div class="flex items-center gap-1 text-amber-400 sm:justify-end">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg class="h-5 w-5" fill="{{ $i <= $item->note ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/>
                                        </svg>
                                    @endfor
                                </div>
                                <p class="mt-1 text-xs text-gray-400">
                                    {{ $item->created_at->format('d/m/Y à H:i') }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-5 rounded-xl bg-[#F5F8F7] p-4">
                            <p class="text-sm leading-6 text-gray-600">
                                {{ $item->commentaire ?: 'Aucun commentaire laissé.' }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-[#E7EEEB] bg-white px-6 py-12 text-center">
                        <h3 class="text-lg font-bold text-[#123D3A]">Aucun avis reçu</h3>
                        <p class="mt-2 text-sm text-gray-500">
                            Les avis de vos passagers apparaîtront ici après leurs évaluations.
                        </p>
                    </div>
                @endforelse

                <div class="mt-6">
                    {{ $avis->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
