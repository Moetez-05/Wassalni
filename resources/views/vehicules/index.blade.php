
<x-app-layout>
    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                
                <div>
                    <h1 class="text-3xl font-bold text-[#123D3A]">Mes véhicules</h1>
                    <p class="mt-2 text-sm text-gray-500">Gérez les véhicules utilisés pour vos trajets.</p>
                </div>
                <a href="{{ route('vehicules.create') }}" class="btn-primary">
                    + Ajouter un véhicule
                </a>
            </div>

            @if(session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @if($vehicules->isEmpty())
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-16 text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#DDF3EC]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9 text-[#123D3A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14l1-5-2-5H6l-2 5 1 5Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 12h16M7 17v2m10-2v2M7 9l1-2h8l1 2"/>
                            <circle cx="7.5" cy="15" r="1"/>
                            <circle cx="16.5" cy="15" r="1"/>
                        </svg>
                    </div>
                    <h2 class="mt-5 text-xl font-bold text-[#123D3A]">Aucun véhicule enregistré</h2>
                    <p class="mt-2 text-sm text-gray-500">Ajoutez votre premier véhicule pour pouvoir publier des trajets.</p>
                    <a href="{{ route('vehicules.create') }}" class="btn-primary mt-6">
                        Ajouter mon premier véhicule
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($vehicules as $vehicule)
                        <div class="overflow-hidden rounded-2xl border border-[#E7EEEB] bg-white shadow-sm">
                            <div class="bg-[#123D3A] p-6 text-white">
                                <div class="flex items-center justify-between">
                                    <span class="rounded-full bg-white/15 px-3 py-1 text-xs font-semibold">
                                        {{ $vehicule->immatriculation }}
                                    </span>
                                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/10">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 17h14l1-5-2-5H6l-2 5 1 5Z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 12h16M7 17v2m10-2v2"/>
                                            <circle cx="7.5" cy="15" r="1"/>
                                            <circle cx="16.5" cy="15" r="1"/>
                                        </svg>
                                    </div>
                                </div>
                                <h2 class="mt-5 text-xl font-bold">
                                    {{ $vehicule->marque }} {{ $vehicule->modele }}
                                </h2>
                                <p class="mt-1 text-sm text-white/70">
                                    {{ $vehicule->couleur }}
                                </p>
                            </div>

                            <div class="p-6">
                                <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                                    <span class="text-sm text-gray-500">Nombre de places</span>
                                    <span class="font-bold text-[#123D3A]">{{ $vehicule->nombre_places }}</span>
                                </div>

                                <div class="mt-5 flex gap-3">
                                    <a href="{{ route('vehicules.edit', $vehicule) }}" class="btn-secondary flex-1">
                                        Modifier
                                    </a>

                                    <form action="{{ route('vehicules.destroy', $vehicule) }}" method="POST"
                                          onsubmit="return confirm('Voulez-vous vraiment supprimer ce véhicule ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger">
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $vehicules->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
