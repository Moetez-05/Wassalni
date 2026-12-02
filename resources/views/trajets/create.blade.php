
@if(session('success'))
    <div class="mx-auto mt-6 max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-700">
            {{ session('success') }}
        </div>
    </div>
@endif
<x-app-layout>
    <div class="py-10">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8">
                <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-[#168B78] hover:underline">
                    ← Retour au tableau de bord
                </a>
                <h1 class="mt-4 text-3xl font-bold text-[#123D3A]">Publier un trajet</h1>
                <p class="mt-2 text-sm text-gray-500">Proposez votre trajet et partagez les places disponibles avec les passagers.</p>
            </div>

            <div class="rounded-2xl border border-[#E7EEEB] bg-white p-6 shadow-sm sm:p-8">

                <form action="{{ route('trajets.store') }}" method="POST">
                    @csrf

                    <div class="mb-8">
                        <h2 class="mb-5 text-lg font-bold text-[#123D3A]">Informations du véhicule</h2>

                        <label for="vehicule_id" class="form-label">Choisir un véhicule</label>
                        <select name="vehicule_id" id="vehicule_id" class="form-input" required>
                            <option value="">Sélectionnez votre véhicule</option>
                            @foreach($vehicules as $vehicule)
                                <option value="{{ $vehicule->id }}" {{ old('vehicule_id') == $vehicule->id ? 'selected' : '' }}>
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
                                        <option value="{{ $ville->id }}" {{ old('ville_depart_id') == $ville->id ? 'selected' : '' }}>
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
                                        <option value="{{ $ville->id }}" {{ old('ville_arrivee_id') == $ville->id ? 'selected' : '' }}>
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
                                       value="{{ old('date_depart') }}" class="form-input" required>
                                @error('date_depart')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="date_arrivee" class="form-label">Date et heure d'arrivée</label>
                                <input type="datetime-local" name="date_arrivee" id="date_arrivee"
                                       value="{{ old('date_arrivee') }}" class="form-input" required>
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
                                <input type="number" name="prix" id="prix" value="{{ old('prix') }}"
                                       min="0.01" step="0.01" class="form-input" placeholder="Ex : 15.00" required>
                                @error('prix')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="nombre_places" class="form-label">Nombre de places proposées</label>
                                <input type="number" name="nombre_places" id="nombre_places"
                                       value="{{ old('nombre_places') }}" min="1"
                                       class="form-input" placeholder="Ex : 3" required>
                                @error('nombre_places')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-8 border-t border-gray-100 pt-7">
                        <h2 class="mb-5 text-lg font-bold text-[#123D3A]">Description</h2>

                        <label for="description" class="form-label">Informations complémentaires (facultatif)</label>
                        <textarea name="description" id="description" rows="4"
                                  class="form-input" placeholder="Ex : Départ à l'heure, bagages acceptés...">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                        Votre trajet sera envoyé à l'administrateur pour validation avant d'être visible par les passagers.
                    </div>

                    <div class="mt-8 flex flex-col-reverse justify-end gap-3 sm:flex-row">
                        <a href="{{ route('dashboard') }}" class="btn-secondary">Annuler</a>
                        <button type="submit" class="btn-primary">Publier mon trajet</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
