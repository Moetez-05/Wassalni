<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Trajet;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'passager', 403);

        $reservations = Reservation::with([
            'trajet.conducteur',
            'trajet.vehicule',
            'trajet.villeDepart',
            'trajet.villeArrivee',
            'trajet.avis',
        ])
        ->where('user_id', auth()->id())
        ->latest()
        ->paginate(10);

        return view('reservations.index', compact('reservations'));
    }

    public function annuler(Reservation $reservation)
    {
        abort_unless(auth()->user()->role === 'passager', 403);
        abort_unless($reservation->user_id === auth()->id(), 403);

        DB::transaction(function () use ($reservation) {
            $reservation = Reservation::whereKey($reservation->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($reservation->statut !== 'confirmee') {
                abort(403, 'Cette réservation ne peut plus être annulée car elle est déjà traitée.');
            }

            $trajet = Trajet::whereKey($reservation->trajet_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($trajet->date_depart->isPast()) {
                abort(403, 'Impossible d’annuler cette réservation : la date de départ est déjà passée.');
            }

            $reservation->update([
                'statut' => 'annulee',
            ]);

            $trajet->increment('places_disponibles', $reservation->nombre_places);
        });

        return redirect()
            ->route('reservations.index')
            ->with('success', 'Votre réservation a été annulée avec succès.');
    }

    public function recues()
    {
        abort_unless(auth()->user()->role === 'conducteur', 403);

        $reservations = Reservation::with([
            'user',
            'trajet.vehicule',
            'trajet.villeDepart',
            'trajet.villeArrivee',
        ])
        ->whereHas('trajet', function ($query) {
            $query->where('user_id', auth()->id());
        })
        ->latest()
        ->paginate(10);

        return view('conducteur.reservations.index', compact('reservations'));
    }
}
