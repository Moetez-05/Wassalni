
<x-app-layout>
    <div class="py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8">
                <a href="{{ route('vehicules.index') }}" class="text-sm font-semibold text-[#168B78] hover:underline">
                    ← Retour à mes véhicules
                </a>
                <h1 class="mt-4 text-3xl font-bold text-[#123D3A]">Modifier un véhicule</h1>
                <p class="mt-2 text-sm text-gray-500">Modifiez les informations de votre véhicule.</p>
            </div>

            <div class="rounded-2xl border border-[#E7EEEB] bg-white p-6 shadow-sm sm:p-8">

                <form action="{{ route('vehicules.update', $vehicule) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                        <div>
                            <label for="marque" class="form-label">Marque</label>
                            <input type="text" name="marque" id="marque"
                                   value="{{ old('marque', $vehicule->marque) }}"
                                   class="form-input" required>
                            @error('marque')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="modele" class="form-label">Modèle</label>
                            <input type="text" name="modele" id="modele"
                                   value="{{ old('modele', $vehicule->modele) }}"
                                   class="form-input" required>
                            @error('modele')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="immatriculation" class="form-label">Immatriculation</label>
                            <input type="text" name="immatriculation" id="immatriculation"
                                   value="{{ old('immatriculation', $vehicule->immatriculation) }}"
                                   class="form-input" required>
                            @error('immatriculation')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="nombre_places" class="form-label">Nombre de places</label>
                            <input type="number" name="nombre_places" id="nombre_places"
                                   value="{{ old('nombre_places', $vehicule->nombre_places) }}"
                                   min="1" class="form-input" required>
                            @error('nombre_places')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="couleur" class="form-label">Couleur</label>
                            <input type="text" name="couleur" id="couleur"
                                   value="{{ old('couleur', $vehicule->couleur) }}"
                                   class="form-input" required>
                            @error('couleur')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <div class="mt-8 flex flex-col-reverse justify-end gap-3 sm:flex-row">
                        <a href="{{ route('vehicules.index') }}" class="btn-secondary">
                            Annuler
                        </a>
                        <button type="submit" class="btn-primary">
                            Enregistrer les modifications
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
