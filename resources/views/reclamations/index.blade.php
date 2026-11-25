
<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="mx-auto max-w-6xl space-y-8 px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                
                <div>
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-[#168B78]">Espace assistance</span>
                    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                        Suivi de mes réclamations
                    </h1>
                    <p class="mt-2 text-sm text-slate-500">
                        Consultez vos demandes et les réponses de notre équipe.
                    </p>
                </div>
                <a href="{{ route('reclamations.create') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#168B78] px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-[#168B78]/20 transition hover:-translate-y-0.5 hover:bg-[#126F61]">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/>
                    </svg>
                    Nouvelle réclamation
                </a>
            </div>

            @if (session('success'))
                <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if ($reclamations->isEmpty())
                <div class="rounded-3xl border border-slate-200 bg-white px-6 py-20 text-center shadow-sm">
                    <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-[#E5F5EF] text-[#168B78]">
                        <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5m-8 7 3.5-3H19a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v16Z"/>
                        </svg>
                    </div>
                    <h2 class="mt-6 text-xl font-extrabold text-slate-900">Votre espace est encore vide</h2>
                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                        Vous n'avez envoyé aucune réclamation. Si vous rencontrez un problème, vous pouvez nous contacter en déposant une demande.
                    </p>
                    <a href="{{ route('reclamations.create') }}"
                       class="mt-7 inline-flex items-center gap-2 rounded-xl bg-[#168B78] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#126F61]">
                        Déposer ma première réclamation
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/>
                        </svg>
                    </a>
                </div>
            @else
                @php
                    $total = $reclamations->total();
                    $enAttente = $reclamations->getCollection()->where('statut', 'en_attente')->count();
                    $traitees = $reclamations->getCollection()->where('statut', 'traitee')->count();
                    $rejetees = $reclamations->getCollection()->where('statut', 'rejetee')->count();
                @endphp

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-slate-500">Total des demandes</span>
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                                </svg>
                            </span>
                        </div>
                        <p class="mt-4 text-3xl font-extrabold text-slate-900">{{ $total }}</p>
                    </div>

                    <div class="rounded-2xl border border-amber-100 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-slate-500">En attente</span>
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                                </svg>
                            </span>
                        </div>
                        <p class="mt-4 text-3xl font-extrabold text-amber-600">{{ $enAttente }}</p>
                    </div>

                    <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-slate-500">Traitées</span>
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                                </svg>
                            </span>
                        </div>
                        <p class="mt-4 text-3xl font-extrabold text-emerald-600">{{ $traitees }}</p>
                    </div>

                    <div class="rounded-2xl border border-red-100 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-slate-500">Rejetées</span>
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-50 text-red-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 9 6 6m0-6-6 6"/>
                                </svg>
                            </span>
                        </div>
                        <p class="mt-4 text-3xl font-extrabold text-red-600">{{ $rejetees }}</p>
                    </div>
                </div>

                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-xl font-extrabold text-slate-900">Historique des demandes</h2>
                        <p class="mt-1 text-sm text-slate-500">Vos réclamations les plus récentes apparaissent en premier.</p>
                    </div>
                    <span class="text-xs font-semibold text-slate-400">
                        {{ $reclamations->count() }} affichée(s) sur {{ $total }}
                    </span>
                </div>

                <div class="space-y-5">
                    @foreach ($reclamations as $reclamation)
                        <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:shadow-md">
                            <div class="p-5 sm:p-6">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-500">
                                                #{{ $reclamation->id }}
                                            </span>
                                            <span class="text-xs text-slate-400">
                                                {{ $reclamation->created_at->format('d/m/Y à H:i') }}
                                            </span>
                                        </div>
                                        <h3 class="mt-3 break-words text-lg font-extrabold text-slate-900">
                                            {{ $reclamation->sujet }}
                                        </h3>
                                    </div>

                                    @if ($reclamation->statut === 'en_attente')
                                        <span class="inline-flex w-fit shrink-0 items-center gap-2 rounded-lg bg-amber-50 px-3 py-2 text-xs font-bold text-amber-700">
                                            <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                                            En attente
                                        </span>
                                    @elseif ($reclamation->statut === 'traitee')
                                        <span class="inline-flex w-fit shrink-0 items-center gap-2 rounded-lg bg-emerald-50 px-3 py-2 text-xs font-bold text-emerald-700">
                                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                            Traitée
                                        </span>
                                    @else
                                        <span class="inline-flex w-fit shrink-0 items-center gap-2 rounded-lg bg-red-50 px-3 py-2 text-xs font-bold text-red-700">
                                            <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                            Rejetée
                                        </span>
                                    @endif
                                </div>

                                <div class="mt-5 border-t border-slate-100 pt-5">
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Votre message</p>
                                    <p class="mt-2 whitespace-pre-line break-words text-sm leading-7 text-slate-600">
                                        {{ $reclamation->message }}
                                    </p>
                                </div>

                                @if ($reclamation->userConcerne || $reclamation->trajet)
                                    <div class="mt-5 grid gap-3 sm:grid-cols-2">
                                        @if ($reclamation->userConcerne)
                                            <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-4">
                                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white text-slate-500 shadow-sm">
                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                                        <circle cx="12" cy="8" r="4"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                                                    </svg>
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Utilisateur concerné</p>
                                                    <p class="mt-1 truncate text-sm font-semibold text-slate-800">{{ $reclamation->userConcerne->name }}</p>
                                                </div>
                                            </div>
                                        @endif

                                        @if ($reclamation->trajet)
                                            <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-4">
                                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white text-slate-500 shadow-sm">
                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.5 7-12a7 7 0 1 0-14 0c0 6.5 7 12 7 12Z"/>
                                                        <circle cx="12" cy="9" r="2.5"/>
                                                    </svg>
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Trajet concerné</p>
                                                    <p class="mt-1 truncate text-sm font-semibold text-slate-800">
                                                        {{ $reclamation->trajet->villeDepart->nom }} → {{ $reclamation->trajet->villeArrivee->nom }}
                                                    </p>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endif

                                @if ($reclamation->reponse)
                                    <div class="mt-5 rounded-2xl border border-[#CDE9DC] bg-[#F1FAF5] p-5">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#DDF3EC] text-[#168B78]">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5m-8 7 3.5-3H19a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v16Z"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-sm font-extrabold text-[#126B55]">Réponse de l'administration</p>
                                                @if ($reclamation->date_traitement)
                                                    <p class="mt-1 text-xs text-[#568C77]">
                                                        Répondu le {{ $reclamation->date_traitement->format('d/m/Y à H:i') }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                        <p class="mt-4 whitespace-pre-line break-words text-sm leading-7 text-[#376B5C]">
                                            {{ $reclamation->reponse }}
                                        </p>
                                    </div>
                                @else
                                    <div class="mt-5 flex items-center gap-3 rounded-xl border border-amber-100 bg-amber-50/70 p-4">
                                        <svg class="h-5 w-5 shrink-0 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                            <circle cx="12" cy="12" r="10"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                                        </svg>
                                        <p class="text-xs leading-6 text-amber-800">
                                            Votre demande est en cours de suivi. Vous serez informé lorsque l'administration aura répondu.
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="pt-2">
                    {{ $reclamations->links() }}
                </div>
            @endif

            <p class="pt-2 text-center text-xs text-slate-400">
                Wassalni — Votre satisfaction est notre priorité.
            </p>
        </div>
    </div>
</x-app-layout>
