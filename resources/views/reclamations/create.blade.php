
<x-app-layout>
    <div class="min-h-screen bg-[#F7F9F8] py-12">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8 flex items-center justify-between">
                <a href="{{ route('reclamations.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-[#168B78]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m7 7-7-7 7-7"/>
                    </svg>
                    Mes réclamations
                </a>
                <span class="text-xs font-semibold tracking-wide text-slate-400">WASSALNI / ASSISTANCE</span>
            </div>

            <div class="mb-8">
                <h1 class="text-3xl font-extrabold tracking-tight text-[#123D3A] sm:text-4xl">
                    Déposer une réclamation
                </h1>
                <p class="mt-3 text-sm leading-6 text-slate-500">
                    Un problème avec votre expérience Wassalni ? Faites-nous part de votre situation.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">
                    <div class="flex items-start gap-3">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <path stroke-linecap="round" d="M12 8v4m0 4h.01"/>
                        </svg>
                        <div>
                            <p class="text-sm font-bold text-red-800">Certains champs nécessitent votre attention.</p>
                            <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-700">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                    <h2 class="text-base font-bold text-[#123D3A]">Informations de la réclamation</h2>
                    <p class="mt-1 text-xs text-slate-400">Les champs marqués d'un * sont obligatoires.</p>
                </div>

                <form method="POST" action="{{ route('reclamations.store') }}">
                    @csrf

                    <div class="space-y-7 px-6 py-7 sm:px-8">

                        <div>
                            <label for="sujet" class="mb-2 block text-sm font-semibold text-slate-700">
                                Sujet <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="sujet"
                                name="sujet"
                                value="{{ old('sujet') }}"
                                maxlength="255"
                                required
                                placeholder="Ex. : Problème avec une réservation"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-[#168B78] focus:ring-4 focus:ring-[#168B78]/10 @error('sujet') border-red-400 @enderror"
                            >
                            @error('sujet')
                                <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid gap-6 sm:grid-cols-2">
                            <div>
                                <label for="user_concerne_id" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Utilisateur concerné
                                </label>
                                <select
                                    id="user_concerne_id"
                                    name="user_concerne_id"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-700 outline-none transition hover:border-slate-300 focus:border-[#168B78] focus:ring-4 focus:ring-[#168B78]/10 @error('user_concerne_id') border-red-400 @enderror"
                                >
                                    <option value="">Aucun utilisateur</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}" @selected(old('user_concerne_id') == $user->id)>
                                            {{ $user->name }} ({{ ucfirst($user->role) }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_concerne_id')
                                    <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-2 text-xs text-slate-400">Optionnel</p>
                            </div>

                            <div>
                                <label for="trajet_id" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Trajet concerné
                                </label>
                                <select
                                    id="trajet_id"
                                    name="trajet_id"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-700 outline-none transition hover:border-slate-300 focus:border-[#168B78] focus:ring-4 focus:ring-[#168B78]/10 @error('trajet_id') border-red-400 @enderror"
                                >
                                    <option value="">Aucun trajet</option>
                                    @foreach ($trajets as $trajet)
                                        <option value="{{ $trajet->id }}" @selected(old('trajet_id') == $trajet->id)>
                                            {{ $trajet->villeDepart->nom }} → {{ $trajet->villeArrivee->nom }}
                                            ({{ $trajet->date_depart->format('d/m/Y H:i') }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('trajet_id')
                                    <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-2 text-xs text-slate-400">Optionnel</p>
                            </div>
                        </div>

                        <div>
                            <div class="mb-2 flex items-center justify-between gap-3">
                                <label for="message" class="block text-sm font-semibold text-slate-700">
                                    Description du problème <span class="text-red-500">*</span>
                                </label>
                                <span class="text-xs text-slate-400">10 caractères minimum</span>
                            </div>
                            <textarea
                                id="message"
                                name="message"
                                rows="8"
                                required
                                minlength="10"
                                placeholder="Décrivez votre problème, les circonstances et les informations qui pourraient nous aider..."
                                class="w-full resize-y rounded-xl border border-slate-200 bg-white px-4 py-4 text-sm leading-7 text-slate-700 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-[#168B78] focus:ring-4 focus:ring-[#168B78]/10 @error('message') border-red-400 @enderror"
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-start gap-3 rounded-xl bg-[#F3F8F6] p-4">
                            <svg class="mt-0.5 h-5 w-5 shrink-0 text-[#168B78]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                <circle cx="12" cy="12" r="10"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 11v5m0-8h.01"/>
                            </svg>
                            <p class="text-xs leading-6 text-slate-600">
                                Votre demande sera envoyée à l'administration de Wassalni. Vous pourrez suivre son traitement depuis votre espace personnel.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50/70 px-6 py-5 sm:flex-row sm:justify-end sm:px-8">
                        <a href="{{ route('reclamations.index') }}"
                           class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
                            Annuler
                        </a>
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#123D3A] px-7 py-3 text-sm font-bold text-white transition hover:bg-[#168B78] focus:outline-none focus:ring-4 focus:ring-[#168B78]/20">
                            Envoyer la réclamation
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M22 2 11 13"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m22 2-7 20-4-9-9-4Z"/>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

            <p class="mt-8 text-center text-xs text-slate-400">
                Wassalni — Votre satisfaction est notre priorité.
            </p>
        </div>
    </div>
</x-app-layout>
