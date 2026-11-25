<?php

namespace App\Http\Controllers;

use App\Models\Reclamation;
use App\Models\Trajet;
use App\Models\User;
use Illuminate\Http\Request;

class ReclamationController extends Controller
{
    public function index()
    {
        abort_unless(
            in_array(auth()->user()->role, ['passager', 'conducteur']),
            403
        );

        $reclamations = Reclamation::with([
            'userConcerne',
            'trajet.villeDepart',
            'trajet.villeArrivee',
        ])
        ->where('user_id', auth()->id())
        ->latest()
        ->paginate(10);

        return view('reclamations.index', compact('reclamations'));
    }

    public function create()
    {
        abort_unless(
            in_array(auth()->user()->role, ['passager', 'conducteur']),
            403
        );

        $trajets = Trajet::where(function ($query) {
            $query->where('user_id', auth()->id())
                ->orWhereHas('reservations', function ($reservation) {
                    $reservation->where('user_id', auth()->id())
                        ->where('statut', 'confirmee');
                });
        })
        ->with(['villeDepart', 'villeArrivee'])
        ->latest()
        ->get();

        $users = User::where('role', '!=', 'admin')
            ->where('id', '!=', auth()->id())
            ->where('statut_compte', 'actif')
            ->orderBy('name')
            ->get();

        return view('reclamations.create', compact('trajets', 'users'));
    }

    public function store(Request $request)
    {
        abort_unless(
            in_array(auth()->user()->role, ['passager', 'conducteur']),
            403
        );

        $validated = $request->validate([
            'sujet' => 'required|string|max:255',
            'message' => 'required|string|min:10',
            'user_concerne_id' => 'nullable|integer|exists:users,id',
            'trajet_id' => 'nullable|integer|exists:trajets,id',
        ]);

        if (!empty($validated['user_concerne_id'])) {
            abort_if(
                $validated['user_concerne_id'] == auth()->id(),
                422,
                'Vous ne pouvez pas vous désigner comme utilisateur concerné.'
            );

            $userConcerne = User::findOrFail($validated['user_concerne_id']);

            abort_if($userConcerne->role === 'admin', 422);
        }

        if (!empty($validated['trajet_id'])) {
            $trajet = Trajet::findOrFail($validated['trajet_id']);

            $autorise = $trajet->user_id === auth()->id()
                || $trajet->reservations()
                    ->where('user_id', auth()->id())
                    ->where('statut', 'confirmee')
                    ->exists();

            abort_unless($autorise, 403);
        }

        Reclamation::create([
            'user_id' => auth()->id(),
            'user_concerne_id' => $validated['user_concerne_id'] ?? null,
            'trajet_id' => $validated['trajet_id'] ?? null,
            'sujet' => $validated['sujet'],
            'message' => $validated['message'],
            'statut' => 'en_attente',
        ]);

        return redirect()
            ->route('reclamations.index')
            ->with('success', 'Votre réclamation a été envoyée avec succès.');
    }
}
