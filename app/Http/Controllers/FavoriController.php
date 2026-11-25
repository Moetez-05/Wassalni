<?php

namespace App\Http\Controllers;

use App\Models\Favoris;
use App\Models\Trajet;
use Illuminate\Http\Request;

class FavoriController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'passager', 403);

        $favoris = Favoris::with([
            'trajet.conducteur',
            'trajet.vehicule',
            'trajet.villeDepart',
            'trajet.villeArrivee',
        ])
        ->where('user_id', auth()->id())
        ->latest()
        ->paginate(9);

        return view('favoris.index', compact('favoris'));
    }

    public function store(Trajet $trajet)
    {
        abort_unless(auth()->user()->role === 'passager', 403);

        Favoris::firstOrCreate([
            'user_id' => auth()->id(),
            'trajet_id' => $trajet->id,
        ]);

        return back()->with('success', 'Trajet ajouté à vos favoris.');
    }

 public function destroy(Favoris $favori)
{
    abort_unless(auth()->user()->role === 'passager', 403);
    abort_unless((int) $favori->user_id === (int) auth()->id(), 403);

    $favori->delete();

    return back()->with('success', 'Trajet retiré de vos favoris.');
}

}
