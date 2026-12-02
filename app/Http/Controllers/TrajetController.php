<?php

namespace App\Http\Controllers;
use App\Models\Trajet;
use App\Models\Ville;
use App\Models\Favoris;
use Illuminate\Http\Request;
use App\Models\Vehicule;

class TrajetController extends Controller
{

    public function index(Request $request)//affiche les trajets
    {
        $request->validate([
            'ville_depart_id' => 'nullable|integer|exists:villes,id',
            'ville_arrivee_id' => 'nullable|integer|exists:villes,id',
            'date_depart' => 'nullable|date|after_or_equal:today',
        ]);

        $query = Trajet::with([
            'conducteur',
            'vehicule',
            'villeDepart',
            'villeArrivee',
        ])
        ->where('statut', 'approuve')
        ->where('date_depart', '>=', now())
        ->where('places_disponibles', '>', 0);

        if ($request->filled('ville_depart_id')) {
            $query->where('ville_depart_id', $request->ville_depart_id);
        }

        if ($request->filled('ville_arrivee_id')) {
            $query->where('ville_arrivee_id', $request->ville_arrivee_id);
        }

        if ($request->filled('date_depart')) {
            $query->whereDate('date_depart', $request->date_depart);
        }

        $trajets = $query->orderBy('date_depart')
            ->paginate(9)
            ->withQueryString();

        $villes = Ville::orderBy('nom')->get();

        return view('trajets.index', compact('trajets', 'villes'));
    }



public function show(Trajet $trajet) //affiche les détails d'un trajet
{
    abort_unless(auth()->user()->role === 'passager', 403);

    $trajet->load([
        'conducteur',
        'vehicule',
        'villeDepart',
        'villeArrivee',
    ]);

    abort_unless(
        $trajet->statut === 'approuve' &&
        $trajet->date_depart->isFuture(),
        404
    );

    $favori = Favoris::where('user_id', auth()->id())
        ->where('trajet_id', $trajet->id)
        ->first();

    return view('trajets.show', compact('trajet', 'favori'));
}


public function reserver(Request $request, Trajet $trajet)//permet de réserver un trajet
{
    abort_unless(auth()->user()->role === 'passager', 403);

    $validated = $request->validate([
        'nombre_places' => 'required|integer|min:1',
    ]);

    $reservation = \Illuminate\Support\Facades\DB::transaction(function () use ($trajet, $validated) {
        $trajet = Trajet::whereKey($trajet->id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($trajet->user_id === auth()->id()) {
            abort(403, 'Vous ne pouvez pas réserver votre propre trajet.');
        }

        if ($trajet->statut !== 'approuve' || $trajet->date_depart->isPast()) {
            abort(404, 'Ce trajet n’est plus disponible.');
        }

        $nombrePlaces = (int) $validated['nombre_places'];

        if ($nombrePlaces > $trajet->places_disponibles) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'nombre_places' => 'Le nombre de places demandé dépasse les places disponibles.',
            ]);
        }

        $prixUnitaire = (float) $trajet->prix;
        $prixTotal = round($prixUnitaire * $nombrePlaces, 2);

        $reservation = \App\Models\Reservation::create([
            'user_id' => auth()->id(),
            'trajet_id' => $trajet->id,
            'nombre_places' => $nombrePlaces,
            'prix_unitaire' => $prixUnitaire,
            'prix_total' => $prixTotal,
            'statut' => 'confirmee',
        ]);

        $trajet->decrement('places_disponibles', $nombrePlaces);

        return $reservation;
    });
    
    return redirect()
        ->route('trajets.show', $trajet)
        ->with('success', 'Votre réservation a été confirmée avec succès !');
}

public function create()//affiche le formulaire de création d'un trajet
{
    abort_unless(auth()->user()->role === 'conducteur', 403);

    $vehicules = Vehicule::where('user_id', auth()->id())->get();
    $villes = Ville::orderBy('nom')->get();

    if ($vehicules->isEmpty()) {
        return redirect()
            ->route('vehicules.index')
            ->with('error', 'Vous devez ajouter un véhicule avant de publier un trajet.');
    }

    return view('trajets.create', compact('vehicules', 'villes'));
}

public function store(Request $request)
{
    abort_unless(auth()->user()->role === 'conducteur', 403);

   $validated = $request->validate([
    'vehicule_id' => 'required|integer|exists:vehicules,id',
    'ville_depart_id' => 'required|integer|exists:villes,id',
    'ville_arrivee_id' => 'required|integer|different:ville_depart_id|exists:villes,id',
    'date_depart' => 'required|date|after:now',
    'date_arrivee' => 'required|date|after:date_depart',
    'prix' => 'required|numeric|gt:0',
    'nombre_places' => 'required|integer|min:1',
    'description' => 'nullable|string|max:1000',
], [
    'vehicule_id.required' => 'Veuillez sélectionner un véhicule.',
    'vehicule_id.exists' => 'Le véhicule sélectionné est invalide.',
    'ville_depart_id.required' => 'Veuillez choisir une ville de départ.',
    'ville_depart_id.exists' => 'La ville de départ sélectionnée est invalide.',
    'ville_arrivee_id.required' => 'Veuillez choisir une ville d’arrivée.',
    'ville_arrivee_id.different' => 'La ville de départ et la ville d’arrivée doivent être différentes.',
    'ville_arrivee_id.exists' => 'La ville d’arrivée sélectionnée est invalide.',
    'date_depart.required' => 'Veuillez indiquer la date et l’heure de départ.',
    'date_depart.date' => 'La date de départ est invalide.',
    'date_depart.after' => 'La date de départ doit être ultérieure à la date et à l’heure actuelles.',
    'date_arrivee.required' => 'Veuillez indiquer la date et l’heure d’arrivée.',
    'date_arrivee.date' => 'La date d’arrivée est invalide.',
    'date_arrivee.after' => 'La date d’arrivée doit être postérieure à la date de départ.',
    'prix.required' => 'Veuillez indiquer le prix par place.',
    'prix.numeric' => 'Le prix doit être un nombre valide.',
    'prix.gt' => 'Le prix doit être supérieur à zéro.',
    'nombre_places.required' => 'Veuillez indiquer le nombre de places.',
    'nombre_places.integer' => 'Le nombre de places doit être un nombre entier.',
    'nombre_places.min' => 'Vous devez proposer au moins une place.',
    'description.max' => 'La description ne doit pas dépasser 1000 caractères.',
]);

    $vehicule = Vehicule::where('user_id', auth()->id())
        ->findOrFail($validated['vehicule_id']);

    if ($validated['nombre_places'] > $vehicule->nombre_places) {
        return back()
            ->withInput()
            ->withErrors([
                'nombre_places' => 'Le nombre de places ne peut pas dépasser la capacité du véhicule.',
            ]);
    }

    Trajet::create([
        'user_id' => auth()->id(),
        'vehicule_id' => $vehicule->id,
        'ville_depart_id' => $validated['ville_depart_id'],
        'ville_arrivee_id' => $validated['ville_arrivee_id'],
        'date_depart' => $validated['date_depart'],
        'date_arrivee' => $validated['date_arrivee'],
        'prix' => $validated['prix'],
        'nombre_places' => $validated['nombre_places'],
        'places_disponibles' => $validated['nombre_places'],
        'description' => $validated['description'] ?? null,
        'statut' => 'en_attente',
    ]);

    return redirect()
        ->route('conducteur.trajets.index')
        ->with('success', 'Votre trajet a été publié et envoyé à l’administrateur pour validation.');
}

public function mesTrajets()
{
    abort_unless(auth()->user()->role==='conducteur', 403);
    $trajets = Trajet::with([
        'vehicule',
        'villeDepart',
        'villeArrivee',
    ])
    ->where('user_id', auth()->id())
    ->latest()
    ->paginate(9);
    return view('trajets.mes-trajets', compact('trajets'));
}
public function edit(Trajet $trajet)//affiche le formaulaire de modification trajet
{
    abort_unless(auth()->user()->role === 'conducteur', 403);
    abort_unless($trajet->user_id === auth()->id(), 403);

    if (!in_array($trajet->statut, ['en_attente', 'refuse']) ||
        $trajet->reservations()->where('statut', 'confirmee')->exists()) {
        return redirect()->route('conducteur.trajets.index')
            ->with('error', 'Ce trajet ne peut plus être modifié.');
    }

    $vehicules = Vehicule::where('user_id', auth()->id())->get();
    $villes = Ville::orderBy('nom')->get();

    return view('trajets.edit', compact('trajet', 'vehicules', 'villes'));
}

public function update(Request $request, Trajet $trajet)
{
    abort_unless(auth()->user()->role==='conducteur', 403);
    abort_unless($trajet->user_id===auth()->id(), 403);
    if (!in_array($trajet->statut, ['en_attente', 'refuse']) ||
        $trajet->reservations()->where('statut', 'confirmee')->exists()) {
        return redirect()->route('conducteur.trajets.index')
            ->with('error', 'Ce trajet ne peut plus être modifié.');
    }

    $validated = $request->validate([
    'vehicule_id' => 'required|integer|exists:vehicules,id',
    'ville_depart_id' => 'required|integer|exists:villes,id',
    'ville_arrivee_id' => 'required|integer|different:ville_depart_id|exists:villes,id',
    'date_depart' => 'required|date|after:now',
    'date_arrivee' => 'required|date|after:date_depart',
    'prix' => 'required|numeric|gt:0',
    'nombre_places' => 'required|integer|min:1',
    'description' => 'nullable|string|max:1000',
], [
    'vehicule_id.required' => 'Veuillez sélectionner un véhicule.',
    'vehicule_id.exists' => 'Le véhicule sélectionné est invalide.',
    'ville_depart_id.required' => 'Veuillez choisir une ville de départ.',
    'ville_depart_id.exists' => 'La ville de départ sélectionnée est invalide.',
    'ville_arrivee_id.required' => 'Veuillez choisir une ville d’arrivée.',
    'ville_arrivee_id.different' => 'La ville de départ et la ville d’arrivée doivent être différentes.',
    'ville_arrivee_id.exists' => 'La ville d’arrivée sélectionnée est invalide.',
    'date_depart.required' => 'Veuillez indiquer la date et l’heure de départ.',
    'date_depart.date' => 'La date de départ est invalide.',
    'date_depart.after' => 'La date de départ doit être ultérieure à la date et à l’heure actuelles.',
    'date_arrivee.required' => 'Veuillez indiquer la date et l’heure d’arrivée.',
    'date_arrivee.date' => 'La date d’arrivée est invalide.',
    'date_arrivee.after' => 'La date d’arrivée doit être postérieure à la date de départ.',
    'prix.required' => 'Veuillez indiquer le prix par place.',
    'prix.numeric' => 'Le prix doit être un nombre valide.',
    'prix.gt' => 'Le prix doit être supérieur à zéro.',
    'nombre_places.required' => 'Veuillez indiquer le nombre de places.',
    'nombre_places.integer' => 'Le nombre de places doit être un nombre entier.',
    'nombre_places.min' => 'Vous devez proposer au moins une place.',
    'description.max' => 'La description ne doit pas dépasser 1000 caractères.',
]);

    $vehicule = Vehicule::where('user_id', auth()->id())
        ->findOrFail($validated['vehicule_id']);

    if ($validated['nombre_places'] > $vehicule->nombre_places) {
        return back()->withInput()->withErrors([
            'nombre_places' => 'Le nombre de places dépasse la capacité du véhicule.',
        ]);
    }

    $trajet->update([
        'vehicule_id' => $vehicule->id,
        'ville_depart_id' => $validated['ville_depart_id'],
        'ville_arrivee_id' => $validated['ville_arrivee_id'],
        'date_depart' => $validated['date_depart'],
        'date_arrivee' => $validated['date_arrivee'],
        'prix' => $validated['prix'],
        'nombre_places' => $validated['nombre_places'],
        'places_disponibles' => $validated['nombre_places'],
        'description' => $validated['description'] ?? null,
        'statut' => 'en_attente',
    ]);

    return redirect()->route('conducteur.trajets.index')
        ->with('success', 'Votre trajet a été modifié et envoyé à nouveau pour validation.');
}

public function destroy(Trajet $trajet)
{
    abort_unless(auth()->user()->role === 'conducteur', 403);
    abort_unless($trajet->user_id === auth()->id(), 403);

    if (!in_array($trajet->statut, ['en_attente', 'refuse']) ||
        $trajet->reservations()->where('statut', 'confirmee')->exists()) {
        return redirect()->route('conducteur.trajets.index')
            ->with('error', 'Ce trajet ne peut pas être supprimé.');
    }

    $trajet->delete();

    return redirect()->route('conducteur.trajets.index')
        ->with('success', 'Votre trajet a été supprimé avec succès.');
}
public function details(Trajet $trajet)//Consulter les détails de son trajet et ses réservations
{
    abort_unless(auth()->user()->role === 'conducteur', 403);
    abort_unless($trajet->user_id === auth()->id(), 403);

    $trajet->load([
        'vehicule',
        'villeDepart',
        'villeArrivee',
        'reservations.user',
    ]);

    return view('conducteur.trajets.show', compact('trajet'));
}

public function terminer(Trajet $trajet)
{
    abort_unless(auth()->user()->role === 'conducteur', 403);
    abort_unless($trajet->user_id === auth()->id(), 403);

    if ($trajet->statut !== 'approuve') {
        return back()->with('error', 'Ce trajet doit être approuvé avant de pouvoir être terminé.');
    }

    if ($trajet->date_depart->isFuture()) {
        return back()->with('error', 'Vous ne pouvez pas terminer un trajet qui n’a pas encore commencé.');
    }

    if ($trajet->est_effectue) {
        return back()->with('error', 'Ce trajet est déjà marqué comme effectué.');
    }

    $trajet->est_effectue = true;
    $trajet->save();

    return back()->with('success', 'Le trajet a été marqué comme effectué.');
}

}
