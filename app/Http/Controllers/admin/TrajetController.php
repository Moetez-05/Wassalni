<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trajet;
use Illuminate\Http\Request;

class TrajetController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $request->validate([
            'statut' => 'nullable|in:en_attente,approuve,refuse',
        ]);

        $query = Trajet::with([
            'conducteur',
            'vehicule',
            'villeDepart',
            'villeArrivee',
        ])->latest();

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $trajets = $query->paginate(10)->withQueryString();

        return view('admin.trajets.index', compact('trajets'));
    }

    public function approuver(Trajet $trajet)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        if ($trajet->statut !== 'en_attente') {
            return back()->with('error', 'Ce trajet ne peut pas être approuvé.');
        }

        $trajet->update([
            'statut' => 'approuve',
        ]);

        return back()->with('success', 'Le trajet a été approuvé avec succès.');
    }

    public function refuser(Trajet $trajet)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        if ($trajet->statut !== 'en_attente') {
            return back()->with('error', 'Ce trajet ne peut pas être refusé.');
        }

        $trajet->update([
            'statut' => 'refuse',
        ]);

        return back()->with('success', 'Le trajet a été refusé.');
    }

    public function destroy(Trajet $trajet)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        if ($trajet->reservations()->where('statut', 'confirmee')->exists()) {
            return back()->with(
                'error',
                'Impossible de supprimer ce trajet : il possède des réservations confirmées.'
            );
        }

        $trajet->delete();

        return back()->with('success', 'Le trajet a été supprimé avec succès.');
    }
    //fonction t3 trajet marquer comme terminé t3 conducteur 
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

    $trajet->update([
        'est_effectue' => true,
    ]);

    return back()->with('success', 'Le trajet a été marqué comme effectué.');
}
}
