
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Wassalni') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F5F8F7] font-sans antialiased" x-data="{ sidebarOpen: false }">

    @php
        $user = Auth::user();
        $role = $user->role;

        $menuClass = 'flex items-center gap-3 rounded-xl px-4 py-3 text-emerald-50/80 transition hover:bg-white/10 hover:text-white';

        $activeClass = 'bg-white/15 text-white font-bold';
    @endphp

    <div class="min-h-screen">
        <div
            x-show="sidebarOpen"
            x-cloak
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-black/40 lg:hidden">
        </div>

        <aside
            class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col bg-[#123D3A] text-white transition-transform duration-300 lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

            <div class="flex h-20 items-center justify-between border-b border-white/10 px-7">

                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-2xl font-extrabold text-[#168B78]">
                        W
                    </span>

                    <span class="text-2xl font-extrabold tracking-tight">
                        Wassalni
                    </span>
                </a>

                <button
                    type="button"
                    @click="sidebarOpen = false"
                    class="text-white/70 hover:text-white lg:hidden">

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto px-6 py-7">

                <p class="mb-4 text-xs font-bold uppercase tracking-widest text-emerald-200/60">
                    Menu principal
                </p>

                <nav class="space-y-2">

                    <!-- Tableau de bord -->
                    <a
                        href="{{ route('dashboard') }}"
                        class="{{ $menuClass }} {{ request()->routeIs('dashboard') ? $activeClass : '' }}">

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V10Z"/>
                        </svg>

                        Tableau de bord
                    </a>
                    @if($role === 'passager')

                        <a
                            href="{{ route('trajets.index') }}"
                            class="{{ $menuClass }} {{ request()->routeIs('trajets.index') ? $activeClass : '' }}">

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <circle cx="10.5" cy="10.5" r="6.5"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16 16 5 5"/>
                            </svg>

                            Rechercher un trajet
                        </a>

                        <a
                            href="{{ route('reservations.index') }}"
                            class="{{ $menuClass }} {{ request()->routeIs('reservations.*') ? $activeClass : '' }}">

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="5" width="18" height="16" rx="2"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 3v4M8 3v4M3 10h18"/>
                            </svg>

                            Mes réservations
                        </a>

                        <a
                            href="{{ route('favoris.index') }}"
                            class="{{ $menuClass }} {{ request()->routeIs('favoris.*') ? $activeClass : '' }}">

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3Z"/>
                            </svg>

                            Mes favoris
                        </a>

                        <a
                            href="{{ route('reclamations.index') }}"
                            class="{{ $menuClass }} {{ request()->routeIs('reclamations.*') ? $activeClass : '' }}">

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z"/>
                            </svg>

                            Mes réclamations
                        </a>

                    @endif
                    @if($role === 'conducteur')

                        <a
                            href="{{ route('vehicules.index') }}"
                            class="{{ $menuClass }} {{ request()->routeIs('vehicules.*') ? $activeClass : '' }}">

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14l1-5-2-5H6l-2 5 1 5Z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17v2m10-2v2M4 12h16M7 7l1-3h8l1 3"/>
                                <circle cx="7.5" cy="16" r="1"/>
                                <circle cx="16.5" cy="16" r="1"/>
                            </svg>

                            Mes véhicules
                        </a>

                        <a
                            href="{{ route('trajets.create') }}"
                            class="{{ $menuClass }} {{ request()->routeIs('trajets.create') ? $activeClass : '' }}">

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/>
                                <circle cx="12" cy="12" r="9"/>
                            </svg>

                            Publier un trajet
                        </a>

                        <a
                            href="{{ route('conducteur.trajets.index') }}"
                            class="{{ $menuClass }} {{ request()->routeIs('conducteur.trajets.*') ? $activeClass : '' }}">

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                            </svg>

                            Mes trajets
                        </a>

                        <a
                            href="{{ route('conducteur.reservations.index') }}"
                            class="{{ $menuClass }} {{ request()->routeIs('conducteur.reservations.*') ? $activeClass : '' }}">

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <rect x="3" y="5" width="18" height="16" rx="2"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 3v4M8 3v4M3 10h18"/>
                            </svg>

                            Réservations reçues
                        </a>

                        <a
                            href="{{ route('reclamations.index') }}"
                            class="{{ $menuClass }} {{ request()->routeIs('reclamations.*') ? $activeClass : '' }}">

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z"/>
                            </svg>

                            Mes réclamations
                        </a>

                        <a
                            href="{{ route('conducteur.avis.index') }}"
                            class="{{ $menuClass }} {{ request()->routeIs('conducteur.avis.*') ? $activeClass : '' }}">

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/>
                            </svg>

                            Avis reçus
                        </a>

                    @endif
                    @if($role === 'admin')

                        <a
                            href="{{ route('admin.trajets.index') }}"
                            class="{{ $menuClass }} {{ request()->routeIs('admin.trajets.*') ? $activeClass : '' }}">

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14l1-5-2-5H6l-2 5 1 5Z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17v2m10-2v2M4 12h16"/>
                                <circle cx="7.5" cy="16" r="1"/>
                                <circle cx="16.5" cy="16" r="1"/>
                            </svg>

                            Gestion des trajets
                        </a>

                        <a
                            href="{{ route('admin.utilisateurs.index') }}"
                            class="{{ $menuClass }} {{ request()->routeIs('admin.utilisateurs.*') ? $activeClass : '' }}">

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/>
                                <circle cx="12" cy="12" r="9"/>
                            </svg>

                            Gestion des utilisateurs
                        </a>

                        <a
                            href="{{ route('admin.reclamations.index') }}"
                            class="{{ $menuClass }} {{ request()->routeIs('admin.reclamations.*') ? $activeClass : '' }}">

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.5 8.5 0 0 1-12.9 7.3L3 21l2.2-5.1A8.5 8.5 0 1 1 21 11.5Z"/>
                            </svg>

                            Gestion des réclamations
                        </a>

                    @endif

                    <a
                        href="{{ route('profile.edit') }}"
                        class="{{ $menuClass }} {{ request()->routeIs('profile.*') ? $activeClass : '' }}">

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="8" r="4"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 21a7 7 0 0 1 14 0"/>
                        </svg>

                        Mon profil
                    </a>

                </nav>
            </div>
            <div class="border-t border-white/10 p-6">

                <div class="mb-5 flex items-center gap-3">

                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-[#168B78] text-lg font-bold">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>

                    <div class="min-w-0">
                        <p class="truncate font-bold">
                            {{ $user->name }}
                        </p>

                        <p class="text-xs text-emerald-200/70">
                            {{ ucfirst($role) }}
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        type="submit"
                        class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-red-200 transition hover:bg-red-500/10 hover:text-red-100">

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
                        </svg>

                        Déconnexion
                    </button>
                </form>
            </div>

        </aside>

        <!-- Contenu principal -->
        <div class="min-h-screen lg:pl-72">

            <!-- Header -->
            <header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-gray-100 bg-white/95 px-5 backdrop-blur sm:px-8">

                <div class="flex items-center gap-4">

                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        class="rounded-lg p-2 text-gray-600 hover:bg-gray-100 lg:hidden">

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <div>
                        <p class="text-sm text-gray-400">
                            Bienvenue sur Wassalni
                        </p>

                        <h1 class="text-lg font-bold text-[#123D3A]">
                            {{ $user->name }}
                        </h1>
                    </div>
                </div>

                <div class="flex items-center gap-3">

                    <div class="hidden text-right sm:block">
                        <p class="text-sm font-bold text-[#123D3A]">
                            {{ $user->name }}
                        </p>

                        <p class="text-xs text-gray-400">
                            {{ ucfirst($role) }}
                        </p>
                    </div>

                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#DDF3EC] font-bold text-[#168B78]">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                </div>
            </header>
            @isset($header)
                <div class="border-b border-gray-100 bg-white px-5 py-5 sm:px-8">
                    {{ $header }}
                </div>
            @endisset

            <main class="min-h-[calc(100vh-80px)]">
                {{ $slot }}
            </main>
            <footer class="border-t border-gray-100 bg-white px-5 py-5 text-center text-xs text-gray-400">
                © {{ date('Y') }} Wassalni. Tous droits réservés.
            </footer>

        </div>
    </div>

</body>
</html>
