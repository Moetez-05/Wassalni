
<x-app-layout>
    <div class="py-10">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8">
                <a href="{{ route('conducteur.trajets.index') }}" class="text-sm font-semibold text-[#168B78] hover:underline">
                    ← Retour à mes trajets
                </a>
                <h1 class="mt-4 text-3xl font-bold text-[#123D3A]">Modifier mon trajet</h1>
                <p class="mt-2 text-sm text-gray-500">Modifiez les informations de votre trajet.</p>
            </div>

            <div class="rounded-2xl border border-[#E7EEEB] bg-white p-6 shadow-sm sm:p-8">

                <form action="{{ route('conducteur.trajets.update', $trajet) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-8">
                        <h2 class="mb-5 text-lg font-bold text-[#123D3A]">Informations du véhicule</h2>

                        <label for="vehicule_id" class="form-label">Choisir un véhicule</label>
                        <select name="vehicule_id" id="vehicule_id" class="form-input" required>
                            <option value="">Sélectionnez votre véhicule</option>
                            @foreach($vehicules as $vehicule)
                                <option value="{{ $vehicule->id }}" data-places="{{ $vehicule->nombre_places }}" @selected(old('vehicule_id', $trajet->vehicule_id) == $vehicule->id)>
                                    {{ $vehicule->marque }} {{ $vehicule->modele }} - {{ $vehicule->immatriculation }} ({{ $vehicule->nombre_places }} places)
                                </option>
                            @endforeach
                        </select>
                        @error('vehicule_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-8 border-t border-gray-100 pt-7">
                        <h2 class="mb-5 text-lg font-bold text-[#123D3A]">Itinéraire</h2>

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <label for="ville_depart_id" class="form-label">Ville de départ</label>
                                <select name="ville_depart_id" id="ville_depart_id" class="form-input" required>
                                    <option value="">Choisir une ville</option>
                                    @foreach($villes as $ville)
                                        <option value="{{ $ville->id }}" @selected(old('ville_depart_id', $trajet->ville_depart_id) == $ville->id)>
                                            {{ $ville->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('ville_depart_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="ville_arrivee_id" class="form-label">Ville d'arrivée</label>
                                <select name="ville_arrivee_id" id="ville_arrivee_id" class="form-input" required>
                                    <option value="">Choisir une ville</option>
                                    @foreach($villes as $ville)
                                        <option value="{{ $ville->id }}" @selected(old('ville_arrivee_id', $trajet->ville_arrivee_id) == $ville->id)>
                                            {{ $ville->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('ville_arrivee_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-8 border-t border-gray-100 pt-7">
                        <h2 class="mb-5 text-lg font-bold text-[#123D3A]">Date et horaires</h2>

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <label for="date_depart" class="form-label">Date et heure de départ</label>
                                <input type="datetime-local" name="date_depart" id="date_depart"
                                       value="{{ old('date_depart', $trajet->date_depart->format('Y-m-d\TH:i')) }}"
                                       class="form-input" required>
                                @error('date_depart')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="date_arrivee" class="form-label">Date et heure d'arrivée</label>
                                <input type="datetime-local" name="date_arrivee" id="date_arrivee"
                                       value="{{ old('date_arrivee', $trajet->date_arrivee->format('Y-m-d\TH:i')) }}"
                                       class="form-input" required>
                                @error('date_arrivee')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-8 border-t border-gray-100 pt-7">
                        <h2 class="mb-5 text-lg font-bold text-[#123D3A]">Prix et places</h2>

                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <div>
                                <label for="prix" class="form-label">Prix par place (DT)</label>
                                <input type="number" name="prix" id="prix" value="{{ old('prix', $trajet->prix) }}"
                                       min="0.01" step="0.01" class="form-input" required>
                                @error('prix')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="nombre_places" class="form-label">Nombre de places proposées</label>
                                <input type="number" name="nombre_places" id="nombre_places"
                                       value="{{ old('nombre_places', $trajet->nombre_places) }}"
                                       min="1" class="form-input" required>
                                @error('nombre_places')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-8 border-t border-gray-100 pt-7">
                        <h2 class="mb-5 text-lg font-bold text-[#123D3A]">Description</h2>

                        <label for="description" class="form-label">Informations complémentaires (facultatif)</label>
                        <textarea name="description" id="description" rows="4" maxlength="1000"
                                  class="form-input">{{ old('description', $trajet->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                        Après modification, votre trajet sera de nouveau envoyé à l'administrateur pour validation.
                    </div>

                    <div class="mt-8 flex flex-col-reverse justify-end gap-3 sm:flex-row">
                        <a href="{{ route('conducteur.trajets.index') }}" class="btn-secondary">Annuler</a>
                        <button type="submit" class="btn-primary">Enregistrer les modifications</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script>
        const vehiculeSelect = document.getElementById('vehicule_id');
        const placesInput = document.getElementById('nombre_places');

        function updatePlacesLimit() {
            const option = vehiculeSelect.options[vehiculeSelect.selectedIndex];
            const maxPlaces = option.dataset.places;

            placesInput.max = maxPlaces || '';

            if (maxPlaces && Number(placesInput.value) > Number(maxPlaces)) {
                placesInput.value = maxPlaces;
            }
        }

        vehiculeSelect.addEventListener('change', updatePlacesLimit);
        updatePlacesLimit();
    </script>
</x-app-layout>
