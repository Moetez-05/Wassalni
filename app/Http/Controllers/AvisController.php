<?php

namespace App\Http\Controllers;

use App\Models\Avis;
use App\Models\Reservation;
use App\Models\Trajet;
use Illuminate\Http\Request;

class AvisController extends Controller
{
    public function store(Request $request, Trajet $trajet)
    {
        abort_unless(auth()->user()->role === 'passager', 403);

        $validated = $request->validate([
            'note' => 'required|integer|min:1|max:5',
            'commentaire' => 'nullable|string|max:1000',
        ]);

        if ($trajet->date_arrivee->isFuture()) {
            abort(403, 'Vous pourrez évaluer ce trajet après son arrivée.');
        }

        $reservation = Reservation::where('user_id', auth()->id())
            ->where('trajet_id', $trajet->id)
            ->where('statut', 'confirmee')
            ->exists();

        abort_unless($reservation, 403, 'Vous devez avoir effectué ce trajet pour donner un avis.');

        $avisExiste = Avis::where('passager_id', auth()->id())
            ->where('trajet_id', $trajet->id)
            ->exists();

        if ($avisExiste) {
            return redirect()
                ->route('reservations.index')
                ->with('error', 'Vous avez déjà évalué ce trajet.');
        }

        Avis::create([
            'trajet_id' => $trajet->id,
            'passager_id' => auth()->id(),
            'conducteur_id' => $trajet->user_id,
            'note' => $validated['note'],
            'commentaire' => $validated['commentaire'] ?? null,
        ]);

        return redirect()
            ->route('reservations.index')
            ->with('success', 'Merci ! Votre avis a été enregistré.');
    }
    public function recus()
{
    abort_unless(auth()->user()->role === 'conducteur', 403);

    $avis = \App\Models\Avis::with([
        'passager',
        'trajet.villeDepart',
        'trajet.villeArrivee',
    ])
    ->where('conducteur_id', auth()->id())
    ->latest()
    ->paginate(10);

    $moyenne = auth()->user()->avisRecus()->avg('note');
    $totalAvis = auth()->user()->avisRecus()->count();

    return view('conducteur.avis.index', compact(
        'avis',
        'moyenne',
        'totalAvis'
    ));
}
}
