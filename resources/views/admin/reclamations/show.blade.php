
<x-app-layout>
    <div class="min-h-screen bg-[#F5F8F7]">
        <div class="mx-auto max-w-5xl space-y-7 px-4 py-8 sm:px-6 lg:px-8">

            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
                <div>
                    <div class="flex items-center gap-2 text-sm font-semibold text-[#168B78]">
                        <a href="{{ route('admin.reclamations.index') }}" class="transition hover:text-[#123D3A]">
                            Réclamations
                        </a>
                        <span class="text-gray-300">/</span>
                        <span class="text-gray-500">Détails</span>
                    </div>
                    <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-[#123D3A]">
                        Détails de la réclamation
                    </h1>
                    <p class="mt-2 text-sm text-gray-500">
                        Consultez les informations et gérez le traitement de cette demande.
                    </p>
                </div>

                <a href="{{ route('admin.reclamations.index') }}"
                   class="inline-flex w-fit items-center gap-2 rounded-xl border border-[#DCE7E2] bg-white px-5 py-3 text-sm font-semibold text-gray-600 shadow-sm transition hover:border-[#168B78] hover:text-[#168B78]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Retour aux réclamations
                </a>
            </div>

            @if(session('success'))
                <div class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 12 4 4L19 6"/>
                    </svg>
                    <p class="font-medium">{{ session('success') }}</p>
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                    <p class="font-bold">Veuillez corriger les erreurs suivantes :</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl border border-[#E7EEEB] bg-white shadow-sm">
                <div class="border-b border-[#E7EEEB] bg-[#FAFCFB] px-6 py-6 sm:px-8">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-[#168B78]">
                                Réclamation N° {{ $reclamation->id }}
                            </p>
                            <h2 class="mt-2 text-xl font-extrabold text-[#123D3A] sm:text-2xl">
                                {{ $reclamation->sujet }}
                            </h2>
                        </div>

                        <div>
                            @if($reclamation->statut === 'en_attente')
                                <span class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-4 py-2 text-xs font-bold text-amber-700">
                                    <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                                    En attente
                                </span>
                            @elseif($reclamation->statut === 'traitee')
                                <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-xs font-bold text-emerald-700">
                                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                    Traitée
                                </span>
                            @else
                                <span class="inline-flex items-center gap-2 rounded-full bg-red-50 px-4 py-2 text-xs font-bold text-red-700">
                                    <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                    Rejetée
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    <div>
                        <h3 class="text-sm font-bold uppercase tracking-wider text-gray-400">
                            Informations générales
                        </h3>

                        <div class="mt-5 grid gap-6 sm:grid-cols-2">
                            <div class="rounded-xl border border-[#E7EEEB] bg-[#FAFCFB] p-4">
                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Déposée par</p>
                                <p class="mt-2 font-bold text-[#123D3A]">{{ $reclamation->user->name ?? 'Utilisateur supprimé' }}</p>
                                <p class="mt-1 break-all text-sm text-gray-500">{{ $reclamation->user->email ?? 'E-mail indisponible' }}</p>
                            </div>

                            <div class="rounded-xl border border-[#E7EEEB] bg-[#FAFCFB] p-4">
                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Date de dépôt</p>
                                <p class="mt-2 font-bold text-[#123D3A]">{{ $reclamation->created_at?->format('d/m/Y') ?? 'Non disponible' }}</p>
                                <p class="mt-1 text-sm text-gray-500">{{ $reclamation->created_at?->format('H:i') ?? '' }}</p>
                            </div>

                            <div class="rounded-xl border border-[#E7EEEB] bg-[#FAFCFB] p-4">
                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Personne concernée</p>
                                <p class="mt-2 font-bold text-[#123D3A]">{{ $reclamation->userConcerne->name ?? 'Aucun utilisateur concerné' }}</p>
                            </div>

                            <div class="rounded-xl border border-[#E7EEEB] bg-[#FAFCFB] p-4">
                                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Trajet concerné</p>
                                @if($reclamation->trajet)
                                    <p class="mt-2 font-bold text-[#123D3A]">
                                        {{ $reclamation->trajet->villeDepart->nom ?? 'Départ inconnu' }}
                                        <span class="mx-1 text-[#168B78]">→</span>
                                        {{ $reclamation->trajet->villeArrivee->nom ?? 'Arrivée inconnue' }}
                                    </p>
                                @else
                                    <p class="mt-2 text-sm font-medium text-gray-500">Aucun trajet associé</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 border-t border-[#E7EEEB] pt-7">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#E8F5F1] text-[#168B78]">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 10h8M8 14h5m-9 6 3-3h9a4 4 0 0 0 4-4V7a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-[#123D3A]">Message de l'utilisateur</h3>
                                <p class="text-xs text-gray-400">Contenu de la réclamation</p>
                            </div>
                        </div>

                        <div class="mt-4 whitespace-pre-line break-words rounded-xl border border-[#E7EEEB] bg-[#FAFCFB] p-5 text-sm leading-7 text-gray-700">{{ $reclamation->message }}</div>
                    </div>

                    @if($reclamation->reponse)
                        <div class="mt-8 border-t border-[#E7EEEB] pt-7">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 8h10M7 12h6m-9 8 3-3h9a4 4 0 0 0 4-4V7a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-[#123D3A]">Réponse de l'administration</h3>
                                    <p class="text-xs text-gray-400">Réponse enregistrée</p>
                                </div>
                            </div>

                            <div class="mt-4 whitespace-pre-line break-words rounded-xl border border-emerald-100 bg-emerald-50/70 p-5 text-sm leading-7 text-emerald-900">{{ $reclamation->reponse }}</div>

                            @if($reclamation->date_traitement)
                                <p class="mt-3 text-xs text-gray-400">
                                    Date de traitement :
                                    {{ $reclamation->date_traitement->format('d/m/Y à H:i') }}
                                </p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-[#E7EEEB] bg-white shadow-sm">
                <div class="border-b border-[#E7EEEB] px-6 py-6 sm:px-8">
                    <h2 class="text-xl font-extrabold text-[#123D3A]">Traitement de la réclamation</h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Modifiez le statut et rédigez une réponse destinée à l'utilisateur.
                    </p>
                </div>

                <form action="{{ route('admin.reclamations.update', $reclamation) }}" method="POST" class="space-y-6 p-6 sm:p-8" id="reclamation-form">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="statut" class="mb-2 block text-sm font-bold text-gray-700">
                            Statut de la réclamation <span class="text-red-500">*</span>
                        </label>

                        <select id="statut" name="statut" required
                                class="w-full rounded-xl border-[#DCE7E2] bg-white px-4 py-3 text-sm text-gray-700 focus:border-[#168B78] focus:ring-[#168B78] @error('statut') border-red-500 @enderror">
                            <option value="en_attente" @selected(old('statut', $reclamation->statut) === 'en_attente')>
                                En attente
                            </option>
                            <option value="traitee" @selected(old('statut', $reclamation->statut) === 'traitee')>
                                Traitée
                            </option>
                            <option value="rejetee" @selected(old('statut', $reclamation->statut) === 'rejetee')>
                                Rejetée
                            </option>
                        </select>

                        @error('statut')
                            <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="reponse" class="mb-2 block text-sm font-bold text-gray-700">
                            Réponse de l'administration
                            <span id="required-star" class="text-red-500">*</span>
                        </label>

                        <textarea id="reponse" name="reponse" rows="6"
                                  minlength="10"
                                  maxlength="2000"
                                  placeholder="Rédigez une réponse claire et professionnelle à l'utilisateur..."
                                  class="w-full rounded-xl border-[#DCE7E2] bg-white px-4 py-3 text-sm leading-6 text-gray-700 placeholder:text-gray-400 focus:border-[#168B78] focus:ring-[#168B78] @error('reponse') border-red-500 @enderror">{{ old('reponse', $reclamation->reponse) }}</textarea>

                        <div class="mt-2 flex flex-wrap justify-between gap-2">
                            <p id="reponse-help" class="text-xs text-gray-400">
                                La réponse doit contenir entre 10 et 2000 caractères.
                            </p>
                            <p class="text-xs font-medium text-gray-400">
                                <span id="char-count">0</span>/2000
                            </p>
                        </div>
                        @error('reponse')
                            <p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-[#E7EEEB] pt-6 sm:flex-row sm:justify-end">
                        <a href="{{ route('admin.reclamations.index') }}"
                           class="inline-flex items-center justify-center rounded-xl border border-[#DCE7E2] px-6 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                            Annuler
                        </a>

                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#168B78] px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#123D3A]">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7 7 7-7 7"/>
                            </svg>
                            Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const statut = document.getElementById('statut');
            const reponse = document.getElementById('reponse');
            const compteur = document.getElementById('char-count');
            const aide = document.getElementById('reponse-help');
            const etoile = document.getElementById('required-star');

            function actualiserFormulaire() {
                const enAttente = statut.value === 'en_attente';

                reponse.required = !enAttente;
                reponse.disabled = enAttente;
                reponse.classList.toggle('bg-gray-100', enAttente);

                etoile.style.display = enAttente ? 'none' : 'inline';
                aide.textContent = enAttente
                    ? 'Aucune réponse obligatoire lorsque la réclamation est en attente.'
                    : 'La réponse doit contenir entre 10 et 2000 caractères.';

                actualiserCompteur();
            }

            function actualiserCompteur() {
                compteur.textContent = reponse.value.length;
            }

            statut.addEventListener('change', actualiserFormulaire);
            reponse.addEventListener('input', actualiserCompteur);

            actualiserFormulaire();
        });
    </script>
</x-app-layout>
