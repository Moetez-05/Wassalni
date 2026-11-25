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
