
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-2xl font-extrabold text-[#123D3A]">Mon profil</h2>
            <p class="mt-1 text-sm text-gray-500">Gérez vos informations personnelles et la sécurité de votre compte.</p>
        </div>
    </x-slot>
    <div class="min-h-screen bg-[#F5F8F7] py-8">
        <div class="mx-auto max-w-5xl space-y-8 px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-3xl bg-gradient-to-r from-[#123D3A] to-[#168B78] p-7 text-white shadow-lg sm:p-9">
                <div class="flex flex-col items-center gap-5 sm:flex-row">
                    <div class="flex h-20 w-20 items-center justify-center rounded-full border-4 border-white/20 bg-white/15 text-3xl font-extrabold uppercase">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="text-center sm:text-left">
                        <p class="text-sm font-medium text-white/70">Bienvenue sur votre espace personnel</p>
                        <h1 class="mt-1 text-2xl font-extrabold">{{ Auth::user()->name }}</h1>
                        <p class="mt-1 text-sm text-white/80">{{ Auth::user()->email }}</p>
                        <div class="mt-3 flex flex-wrap justify-center gap-2 sm:justify-start">
                            <span class="rounded-full bg-white/15 px-3 py-1 text-xs font-semibold">
                                {{ ucfirst(Auth::user()->role) }}
                            </span>
                            <span class="rounded-full bg-white/15 px-3 py-1 text-xs font-semibold">
                                Compte {{ Auth::user()->statut_compte === 'actif' ? 'actif' : 'en attente' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <div class="mb-5">
                    <h3 class="text-xl font-bold text-[#123D3A]">Informations personnelles</h3>
                    <p class="mt-1 text-sm text-gray-500">Modifiez votre nom et votre adresse e-mail.</p>
                </div>
                <div class="form-card">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div>
                <div class="mb-5">
                    <h3 class="text-xl font-bold text-[#123D3A]">Sécurité du compte</h3>
                    <p class="mt-1 text-sm text-gray-500">Mettez à jour votre mot de passe pour protéger votre compte.</p>
                </div>
                <div class="form-card">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div>
                <div class="mb-5">
                    <h3 class="text-xl font-bold text-red-700">Zone de danger</h3>
                    <p class="mt-1 text-sm text-gray-500">La suppression du compte est définitive.</p>
                </div>
                @include('profile.partials.delete-user-form')
            </div>

        </div>
    </div>
</x-app-layout>
