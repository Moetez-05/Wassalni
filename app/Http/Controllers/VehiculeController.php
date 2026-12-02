<?php

namespace App\Http\Controllers;

use App\Models\Vehicule;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VehiculeController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'conducteur', 403);

        $vehicules = Vehicule::where('user_id', auth()->id())
            ->latest()
            ->paginate(9);

        return view('vehicules.index', compact('vehicules'));
    }

    public function create()
    {
        abort_unless(auth()->user()->role === 'conducteur', 403);

        return view('vehicules.create');
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'conducteur', 403);

        $validated = $request->validate([
            'marque' => 'required|string|max:100',
            'modele' => 'required|string|max:100',
            'immatriculation' => 'required|string|max:50|unique:vehicules,immatriculation',
            'nombre_places' => 'required|integer|min:1',
            'couleur' => 'required|string|max:50',
        ], [
            'marque.required' => 'Veuillez saisir la marque du véhicule.',
            'marque.string' => 'La marque doit être un texte valide.',
            'marque.max' => 'La marque ne doit pas dépasser 100 caractères.',

            'modele.required' => 'Veuillez saisir le modèle du véhicule.',
            'modele.string' => 'Le modèle doit être un texte valide.',
            'modele.max' => 'Le modèle ne doit pas dépasser 100 caractères.',

            'immatriculation.required' => 'Veuillez saisir le numéro d’immatriculation.',
            'immatriculation.string' => 'Le numéro d’immatriculation est invalide.',
            'immatriculation.max' => 'Le numéro d’immatriculation ne doit pas dépasser 50 caractères.',
            'immatriculation.unique' => 'Ce numéro d’immatriculation est déjà utilisé.',

            'nombre_places.required' => 'Veuillez indiquer le nombre de places.',
            'nombre_places.integer' => 'Le nombre de places doit être un nombre entier.',
            'nombre_places.min' => 'Le véhicule doit avoir au moins une place.',

            'couleur.required' => 'Veuillez saisir la couleur du véhicule.',
            'couleur.string' => 'La couleur doit être un texte valide.',
            'couleur.max' => 'La couleur ne doit pas dépasser 50 caractères.',
        ]);

        $validated['user_id'] = auth()->id();

        Vehicule::create($validated);

        return redirect()
            ->route('vehicules.index')
            ->with('success', 'Votre véhicule a été ajouté avec succès.');
    }

    public function edit(Vehicule $vehicule)
    {
        abort_unless(auth()->user()->role === 'conducteur', 403);
        abort_unless($vehicule->user_id === auth()->id(), 403);

        return view('vehicules.edit', compact('vehicule'));
    }

    public function update(Request $request, Vehicule $vehicule)
    {
        abort_unless(auth()->user()->role === 'conducteur', 403);
        abort_unless($vehicule->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'marque' => 'required|string|max:100',
            'modele' => 'required|string|max:100',
            'immatriculation' => [
                'required',
                'string',
                'max:50',
                Rule::unique('vehicules', 'immatriculation')->ignore($vehicule->id),
            ],
            'nombre_places' => 'required|integer|min:1',
            'couleur' => 'required|string|max:50',
        ], [
            'marque.required' => 'Veuillez saisir la marque du véhicule.',
            'marque.string' => 'La marque doit être un texte valide.',
            'marque.max' => 'La marque ne doit pas dépasser 100 caractères.',

            'modele.required' => 'Veuillez saisir le modèle du véhicule.',
            'modele.string' => 'Le modèle doit être un texte valide.',
            'modele.max' => 'Le modèle ne doit pas dépasser 100 caractères.',

            'immatriculation.required' => 'Veuillez saisir le numéro d’immatriculation.',
            'immatriculation.string' => 'Le numéro d’immatriculation est invalide.',
            'immatriculation.max' => 'Le numéro d’immatriculation ne doit pas dépasser 50 caractères.',
            'immatriculation.unique' => 'Ce numéro d’immatriculation est déjà utilisé.',

            'nombre_places.required' => 'Veuillez indiquer le nombre de places.',
            'nombre_places.integer' => 'Le nombre de places doit être un nombre entier.',
            'nombre_places.min' => 'Le véhicule doit avoir au moins une place.',

            'couleur.required' => 'Veuillez saisir la couleur du véhicule.',
            'couleur.string' => 'La couleur doit être un texte valide.',
            'couleur.max' => 'La couleur ne doit pas dépasser 50 caractères.',
        ]);

        $vehicule->update($validated);

        return redirect()
            ->route('vehicules.index')
            ->with('success', 'Votre véhicule a été modifié avec succès.');
    }

    public function destroy(Vehicule $vehicule)
    {
        abort_unless(auth()->user()->role === 'conducteur', 403);
        abort_unless($vehicule->user_id === auth()->id(), 403);

        if ($vehicule->trajets()->exists()) {
            return redirect()
                ->route('vehicules.index')
                ->with('error', 'Impossible de supprimer ce véhicule : il est associé à un ou plusieurs trajets.');
        }

        $vehicule->delete();

        return redirect()
            ->route('vehicules.index')
            ->with('success', 'Votre véhicule a été supprimé avec succès.');
    }
}
