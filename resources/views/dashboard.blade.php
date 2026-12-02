
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-extrabold text-[#123D3A]">Tableau de bord</h2>
            <p class="mt-1 text-sm text-gray-500">Bienvenue dans votre espace Wassalni.</p>
        </div>
    </x-slot>

    @php
        $user = Auth::user();
        $role = $user->role;

        $icons = [
            'search' => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>',
            'ticket' => '<path d="M2 9a3 3 0 0 0 0 6v4h20v-4a3 3 0 0 0 0-6V5H2z"/><path d="M13 5v2m0 4v2m0 4v2"/>',
            'star' => '<path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/>',
            'car' => '<path d="M5 17h14l1-6-2-5H6l-2 5 1 6z"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="16.5" cy="17.5" r="1.5"/>',
            'map-pin' => '<path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0z"/><circle cx="12" cy="10" r="2.5"/>',
            'list' => '<path d="M9 6h12M9 12h12M9 18h12"/><path d="M4 6h.01M4 12h.01M4 18h.01"/>',
            'users' => '<path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
            'route' => '<circle cx="6" cy="19" r="3"/><path d="M9 19h8a3 3 0 0 0 0-6h-2a3 3 0 0 1 0-6h3"/><circle cx="18" cy="4" r="3"/>',
            'message' => '<path d="M21 11.5a8.5 8.5 0 0 1-12.9 7.3L3 21l2.2-5.1A8.5 8.5 0 1 1 21 11.5z"/>',
        ];

        $dashboards = [
            'passager' => [
                'title' => 'Voyagez simplement avec Wassalni',
                'description' => 'Trouvez votre prochain trajet, réservez vos places et profitez du covoiturage.',
                'cards' => [
                    [
                        'icon' => 'search',
                        'title' => 'Rechercher un trajet',
                        'description' => 'Trouvez un conducteur et une destination qui vous conviennent.',
                        'action' => 'Rechercher maintenant',
                        'route' => 'trajets.index',
                    ],
                    [
                        'icon' => 'ticket',
                        'title' => 'Mes réservations',
                        'description' => 'Consultez et gérez vos réservations.',
                        'action' => 'Voir mes réservations',
                        'route' => 'reservations.index',
                    ],
                    [
                        'icon' => 'star',
                        'title' => 'Mes favoris',
                        'description' => 'Retrouvez les trajets que vous avez enregistrés.',
                        'action' => 'Voir mes favoris',
                        'route' => 'favoris.index',
                    ],
                    [
                        'icon' => 'message',
                        'title' => 'Mes réclamations',
                        'description' => 'Déposez une réclamation et suivez son traitement.',
                        'action' => 'Gérer mes réclamations',
                        'route' => 'reclamations.index',
                    ],
                ],
            ],

            'conducteur' => [
                'title' => 'Bienvenue dans votre espace conducteur',
                'description' => 'Proposez vos trajets, gérez vos véhicules et retrouvez vos passagers.',
                'cards' => [
                    [
                        'icon' => 'car',
                        'title' => 'Mes véhicules',
                        'description' => 'Ajoutez et gérez les informations de vos véhicules.',
                        'action' => 'Gérer mes véhicules',
                        'route' => 'vehicules.index',
                    ],
                    [
                        'icon' => 'map-pin',
                        'title' => 'Publier un trajet',
                        'description' => 'Proposez un nouveau trajet aux passagers.',
                        'action' => 'Publier maintenant',
                        'route' => 'trajets.create',
                    ],
                    [
                        'icon' => 'list',
                        'title' => 'Mes trajets',
                        'description' => 'Consultez et gérez vos trajets publiés.',
                        'action' => 'Gérer mes trajets',
                        'route' => 'conducteur.trajets.index',
                    ],
                    [
                        'icon' => 'ticket',
                        'title' => 'Réservations reçues',
                        'description' => 'Consultez les réservations effectuées pour vos trajets.',
                        'action' => 'Voir les réservations',
                        'route' => 'conducteur.reservations.index',
                    ],
                    [
                        'icon' => 'star',
                        'title' => 'Avis reçus',
                        'description' => 'Consultez les notes et commentaires de vos passagers.',
                        'action' => 'Voir les avis',
                        'route' => 'conducteur.avis.index',
                    ],
                    [
                        'icon' => 'message',
                        'title' => 'Mes réclamations',
                        'description' => 'Consultez et suivez vos réclamations.',
                        'action' => 'Gérer mes réclamations',
                        'route' => 'reclamations.index',
                    ],
                ],
            ],

            'admin' => [
                'title' => 'Espace administration',
                'description' => 'Gérez la plateforme Wassalni, les utilisateurs et les trajets.',
                'cards' => [
                    [
                        'icon' => 'users',
                        'title' => 'Utilisateurs',
                        'description' => 'Consultez et gérez les comptes des utilisateurs.',
                        'action' => 'Gérer les utilisateurs',
                        'route' => 'admin.utilisateurs.index',
                    ],
                    [
                        'icon' => 'route',
                        'title' => 'Trajets',
                        'description' => 'Consultez et validez les trajets proposés.',
                        'action' => 'Gérer les trajets',
                        'route' => 'admin.trajets.index',
                    ],
                    [
                        'icon' => 'message',
                        'title' => 'Réclamations',
                        'description' => 'Consultez et traitez les réclamations.',
                        'action' => 'Gérer les réclamations',
                        'route' => 'admin.reclamations.index',
                    ],
                ],
            ],
        ];

        $currentDashboard = $dashboards[$role] ?? $dashboards['passager'];
    @endphp

    <div class="min-h-screen bg-[#F5F8F7] py-8">
        <div class="mx-auto max-w-7xl space-y-9 px-4 sm:px-6 lg:px-8">

            <!-- Bannière de bienvenue -->
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#123D3A] to-[#168B78] p-8 text-white shadow-lg sm:p-10">
                <div class="relative z-10 max-w-2xl">
                    <span class="inline-flex rounded-full bg-white/15 px-4 py-2 text-xs font-bold uppercase tracking-wider">
                        Espace {{ ucfirst($role) }}
                    </span>

                    <h1 class="mt-6 text-3xl font-extrabold sm:text-4xl">
                        Bonjour, {{ $user->name }} !
                    </h1>

                    <h2 class="mt-3 text-xl font-semibold text-white/90">
                        {{ $currentDashboard['title'] }}
                    </h2>

                    <p class="mt-3 max-w-xl text-sm leading-6 text-white/75">
                        {{ $currentDashboard['description'] }}
                    </p>

                    <a href="{{ route('profile.edit') }}"
                       class="mt-7 inline-flex items-center rounded-xl bg-white px-5 py-3 text-sm font-bold text-[#123D3A] shadow-sm transition hover:bg-[#DDF3EC]">
                        Gérer mon profil
                        <svg class="ml-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7"/>
                        </svg>
                    </a>
                </div>

                <div class="pointer-events-none absolute -right-16 -top-20 h-72 w-72 rounded-full border-[35px] border-white/10"></div>
                <div class="pointer-events-none absolute -bottom-28 right-40 h-64 w-64 rounded-full border-[25px] border-white/10"></div>
            </div>
            @if ($role === 'conducteur' && isset($statsConducteur))
                <section>
                    <div class="mb-5">
                        <h2 class="text-xl font-extrabold text-[#123D3A]">Mes statistiques</h2>
                        <p class="mt-1 text-sm text-gray-500">Suivez vos activités sur Wassalni.</p>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                        <div class="rounded-2xl border border-[#E7EEEB] bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#DDF3EC] text-[#168B78]">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                                </svg>
                            </div>
                            <p class="mt-5 text-sm font-medium text-gray-500">Trajets publiés</p>
                            <p class="mt-2 text-3xl font-extrabold text-[#123D3A]">{{ $statsConducteur['trajetsPublies'] }}</p>
                        </div>

                        <div class="rounded-2xl border border-[#E7EEEB] bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#DDF3EC] text-[#168B78]">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14l1-5-2-5H6l-2 5 1 5Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17v2m10-2v2M4 12h16"/>
                                    <circle cx="7.5" cy="16" r="1"/>
                                    <circle cx="16.5" cy="16" r="1"/>
                                </svg>
                            </div>
                            <p class="mt-5 text-sm font-medium text-gray-500">Véhicules enregistrés</p>
                            <p class="mt-2 text-3xl font-extrabold text-[#123D3A]">{{ $statsConducteur['vehicules'] }}</p>
                        </div>

                        <div class="rounded-2xl border border-[#E7EEEB] bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#DDF3EC] text-[#168B78]">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                    <circle cx="10" cy="7" r="4"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 8v6m-3-3h6"/>
                                </svg>
                            </div>
                            <p class="mt-5 text-sm font-medium text-gray-500">Passagers transportés</p>
                            <p class="mt-2 text-3xl font-extrabold text-[#123D3A]">{{ $statsConducteur['passagersTransportes'] }}</p>
                        </div>

                        <div class="rounded-2xl border border-[#E7EEEB] bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#DDF3EC] text-[#168B78]">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                                </svg>
                            </div>
                            <p class="mt-5 text-sm font-medium text-gray-500">Trajets actifs</p>
                            <p class="mt-2 text-3xl font-extrabold text-[#123D3A]">{{ $statsConducteur['trajetsActifs'] }}</p>
                        </div>
                    </div>
                </section>
            @endif

            <!-- Accès rapides -->
            <section>
                <div class="mb-5">
                    <h2 class="text-xl font-extrabold text-[#123D3A]">Accès rapide</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Retrouvez les principales fonctionnalités de votre espace.
                    </p>
                </div>

                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($currentDashboard['cards'] as $card)
                        <a href="{{ route($card['route']) }}"
                           class="group flex h-full flex-col rounded-2xl border border-[#E7EEEB] bg-white p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-[#B8DDD2] hover:shadow-md">

                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#DDF3EC] text-[#168B78] transition group-hover:bg-[#168B78] group-hover:text-white">
                                <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    {!! $icons[$card['icon']] ?? '' !!}
                                </svg>
                            </div>

                            <h3 class="mt-5 text-lg font-bold text-[#123D3A]">
                                {{ $card['title'] }}
                            </h3>

                            <p class="mt-2 flex-1 text-sm leading-6 text-gray-500">
                                {{ $card['description'] }}
                            </p>

                            <div class="mt-5 flex items-center justify-between border-t border-gray-100 pt-4">
                                <span class="text-xs font-semibold text-[#168B78]">
                                    {{ $card['action'] }}
                                </span>
                                <svg class="h-4 w-4 text-[#168B78] transition group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7"/>
                                </svg>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
            <section class="rounded-2xl border border-[#DCEAE5] bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="font-bold text-[#123D3A]">État de votre compte</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Consultez le statut actuel de votre compte Wassalni.
                        </p>
                    </div>

                    @php
                        $statut = $user->statut_compte;
                    @endphp

                    <span class="inline-flex w-fit items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold
                        {{ $statut === 'actif' ? 'bg-[#DDF3EC] text-[#168B78]' : ($statut === 'bloque' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                        <span class="h-2 w-2 rounded-full
                            {{ $statut === 'actif' ? 'bg-[#168B78]' : ($statut === 'bloque' ? 'bg-red-600' : 'bg-amber-500') }}">
                        </span>
                        {{ ucfirst(str_replace('_', ' ', $statut)) }}
                    </span>
                </div>
            </section>

            <div class="pb-4 text-center">
                <p class="text-xs text-gray-400">
                    Wassalni — Voyagez ensemble, simplement.
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
