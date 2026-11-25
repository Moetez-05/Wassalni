<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UtilisateurController extends Controller
{
    private function verifierAdmin(): void
    {
        abort_unless(auth()->check() && auth()->user()->role === 'admin', 403);
    }

    public function index(Request $request)
    {
        $this->verifierAdmin();

        $request->validate([
            'recherche' => 'nullable|string|max:255',
            'role' => 'nullable|in:passager,conducteur,admin',
            'statut' => 'nullable|in:en_attente,actif,bloque',
        ]);

        $query = User::query()->latest();

        if ($request->filled('recherche')) {
            $recherche = $request->recherche;

            $query->where(function ($q) use ($recherche) {
                $q->where('name', 'like', "%{$recherche}%")
                    ->orWhere('email', 'like', "%{$recherche}%")
                    ->orWhere('telephone', 'like', "%{$recherche}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('statut')) {
            $query->where('statut_compte', $request->statut);
        }

        $utilisateurs = $query->paginate(10)->withQueryString();

        $statistiques = [
            'total' => User::count(),
            'passagers' => User::where('role', 'passager')->count(),
            'conducteurs' => User::where('role', 'conducteur')->count(),
            'bloques' => User::where('statut_compte', 'bloque')->count(),
        ];

        return view('admin.utilisateurs.index', compact(
            'utilisateurs',
            'statistiques'
        ));
    }

    public function show(User $user)
    {
        $this->verifierAdmin();

        return view('admin.utilisateurs.show', compact('user'));
    }

    public function updateStatut(Request $request, User $user)
    {
        $this->verifierAdmin();

        abort_if($user->id === auth()->id(), 403, 'Vous ne pouvez pas modifier votre propre compte.');

        $validated = $request->validate([
            'statut_compte' => 'required|in:en_attente,actif,bloque',
        ]);

        $user->update([
            'statut_compte' => $validated['statut_compte'],
        ]);

        return redirect()
            ->route('admin.utilisateurs.show', $user)
            ->with('success', 'Le statut du compte a été modifié avec succès.');
    }
}
