<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reclamation;
use Illuminate\Http\Request;

class ReclamationController extends Controller
{
    private function verifierAdmin(): void
    {
        abort_unless(auth()->check() && auth()->user()->role === 'admin', 403);
    }

    public function index(Request $request)
    {
        $this->verifierAdmin();

        $request->merge([
            'recherche' => is_string($request->recherche)
                ? trim($request->recherche)
                : $request->recherche,
        ]);

        $request->validate([
            'statut' => ['nullable', 'in:en_attente,traitee,rejetee'],
            'recherche' => ['nullable', 'string', 'min:2', 'max:100'],
        ], [
            'statut.in' => 'Le statut sélectionné est invalide.',
            'recherche.string' => 'La recherche doit être un texte valide.',
            'recherche.min' => 'La recherche doit contenir au moins 2 caractères.',
            'recherche.max' => 'La recherche ne doit pas dépasser 100 caractères.',
        ]);

        $query = Reclamation::with([
            'user',
            'userConcerne',
            'trajet.villeDepart',
            'trajet.villeArrivee',
        ])->latest();

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('recherche')) {
            $recherche = $request->recherche;

            $query->where(function ($q) use ($recherche) {
                $q->where('sujet', 'like', "%{$recherche}%")
                    ->orWhere('message', 'like', "%{$recherche}%")
                    ->orWhereHas('user', function ($user) use ($recherche) {
                        $user->where('name', 'like', "%{$recherche}%")
                            ->orWhere('email', 'like', "%{$recherche}%");
                    });
            });
        }

        $reclamations = $query->paginate(10)->withQueryString();

        $statistiques = [
            'total' => Reclamation::count(),
            'en_attente' => Reclamation::where('statut', 'en_attente')->count(),
            'traitee' => Reclamation::where('statut', 'traitee')->count(),
            'rejetee' => Reclamation::where('statut', 'rejetee')->count(),
        ];

        return view('admin.reclamations.index', compact('reclamations', 'statistiques'));
    }

    public function show(Reclamation $reclamation)
    {
        $this->verifierAdmin();

        $reclamation->load([
            'user',
            'userConcerne',
            'trajet.villeDepart',
            'trajet.villeArrivee',
        ]);

        return view('admin.reclamations.show', compact('reclamation'));
    }

    public function update(Request $request, Reclamation $reclamation)
    {
        $this->verifierAdmin();

        $request->merge([
            'reponse' => is_string($request->reponse)
                ? trim($request->reponse)
                : $request->reponse,
        ]);

        $validated = $request->validate([
            'statut' => [
                'bail',
                'required',
                'string',
                'in:en_attente,traitee,rejetee',
            ],
            'reponse' => [
                'nullable',
                'string',
                'required_if:statut,traitee,rejetee',
                'min:10',
                'max:2000',
            ],
        ], [
            'statut.required' => 'Veuillez sélectionner un statut.',
            'statut.string' => 'Le statut doit être valide.',
            'statut.in' => 'Le statut sélectionné est invalide.',
            'reponse.required_if' => 'Veuillez saisir une réponse avant de traiter ou rejeter cette réclamation.',
            'reponse.string' => 'La réponse doit contenir du texte valide.',
            'reponse.min' => 'La réponse doit contenir au moins 10 caractères.',
            'reponse.max' => 'La réponse ne doit pas dépasser 2000 caractères.',
        ]);

        $reclamation->update([
            'statut' => $validated['statut'],
            'reponse' => $validated['statut']==='en_attente'
                ? null
                : $validated['reponse'],
            'date_traitement' => $validated['statut']==='en_attente'
                ? null
                : now(),
        ]);
        return redirect()
            ->route('admin.reclamations.show', $reclamation)
            ->with('success', 'La réclamation a été mise à jour avec succès.');
    }
}
