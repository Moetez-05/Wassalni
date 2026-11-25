
<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TrajetController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\AvisController;
use App\Http\Controllers\FavoriController;
use App\Http\Controllers\VehiculeController;
use App\Http\Controllers\admin\TrajetController as AdminTrajetController;
use App\Http\Controllers\ReclamationController;
use App\Http\Controllers\admin\ReclamationController as AdminReclamationController;
use App\Http\Controllers\admin\UtilisateurController as AdminUtilisateurController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

Route::middleware(['auth', 'verified', 'compte.actif'])->group(function () {

   
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'conducteur') {
        $statsConducteur = [
            'trajetsPublies' => $user->trajets()->count(),

            'vehicules' => $user->vehicules()->count(),

            'passagersTransportes' => \App\Models\Reservation::where('statut', 'confirmee')
                ->whereHas('trajet', function ($query) use ($user) {
                    $query->where('user_id', $user->id)
                        ->where('date_arrivee', '<=', now());
                })
                ->sum('nombre_places'),

            'trajetsActifs' => $user->trajets()
                ->where('statut', 'approuve')
                ->where('date_depart', '>', now())
                ->count(),
        ];

        return view('dashboard', compact('statsConducteur'));
    }

    return view('dashboard');
})->name('dashboard');


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/trajets', [TrajetController::class, 'index'])->name('trajets.index');
    Route::get('/trajets/creer', [TrajetController::class, 'create'])->name('trajets.create');
    Route::post('/trajets', [TrajetController::class, 'store'])->name('trajets.store');
    Route::get('/trajets/{trajet}', [TrajetController::class, 'show'])->name('trajets.show');
    Route::post('/trajets/{trajet}/reserver', [TrajetController::class, 'reserver'])->name('trajets.reserver');
    Route::post('/trajets/{trajet}/avis', [AvisController::class, 'store'])->name('avis.store');

    Route::get('/mes-trajets', [TrajetController::class, 'mesTrajets'])->name('conducteur.trajets.index');
    Route::get('/mes-trajets/{trajet}/details', [TrajetController::class, 'details'])->name('conducteur.trajets.show');
    Route::get('/mes-trajets/{trajet}/modifier', [TrajetController::class, 'edit'])->name('conducteur.trajets.edit');
    Route::put('/mes-trajets/{trajet}', [TrajetController::class, 'update'])->name('conducteur.trajets.update');
    Route::delete('/mes-trajets/{trajet}', [TrajetController::class, 'destroy'])->name('conducteur.trajets.destroy');

    Route::get('/mes-reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::patch('/reservations/{reservation}/annuler', [ReservationController::class, 'annuler'])->name('reservations.annuler');
    Route::get('/reservations-recues', [ReservationController::class, 'recues'])->name('conducteur.reservations.index');

    Route::get('/mes-avis', [AvisController::class, 'recus'])->name('conducteur.avis.index');

    Route::get('/mes-favoris', [FavoriController::class, 'index'])->name('favoris.index');
    Route::post('/trajets/{trajet}/favoris', [FavoriController::class, 'store'])->name('favoris.store');
    Route::delete('/favoris/{favori}', [FavoriController::class, 'destroy'])->name('favoris.destroy');

    Route::get('/mes-vehicules', [VehiculeController::class, 'index'])->name('vehicules.index');
    Route::get('/mes-vehicules/ajouter', [VehiculeController::class, 'create'])->name('vehicules.create');
    Route::post('/mes-vehicules', [VehiculeController::class, 'store'])->name('vehicules.store');
    Route::get('/mes-vehicules/{vehicule}/modifier', [VehiculeController::class, 'edit'])->name('vehicules.edit');
    Route::put('/mes-vehicules/{vehicule}', [VehiculeController::class, 'update'])->name('vehicules.update');
    Route::delete('/mes-vehicules/{vehicule}', [VehiculeController::class, 'destroy'])->name('vehicules.destroy');

    Route::get('/mes-reclamations', [ReclamationController::class, 'index'])->name('reclamations.index');
    Route::get('/reclamations/creer', [ReclamationController::class, 'create'])->name('reclamations.create');
    Route::post('/reclamations', [ReclamationController::class, 'store'])->name('reclamations.store');
    Route::patch('/mes-trajets/{trajet}/terminer', [TrajetController::class, 'terminer'])->name('conducteur.trajets.terminer');
});

Route::middleware(['auth', 'verified', 'compte.actif'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/trajets', [AdminTrajetController::class, 'index'])->name('trajets.index');
        Route::patch('/trajets/{trajet}/approuver', [AdminTrajetController::class, 'approuver'])->name('trajets.approuver');
        Route::patch('/trajets/{trajet}/refuser', [AdminTrajetController::class, 'refuser'])->name('trajets.refuser');
        Route::delete('/trajets/{trajet}', [AdminTrajetController::class, 'destroy'])->name('trajets.destroy');

        Route::get('/reclamations', [AdminReclamationController::class, 'index'])->name('reclamations.index');
        Route::get('/reclamations/{reclamation}', [AdminReclamationController::class, 'show'])->name('reclamations.show');
        Route::patch('/reclamations/{reclamation}', [AdminReclamationController::class, 'update'])->name('reclamations.update');

        Route::get('/utilisateurs', [AdminUtilisateurController::class, 'index'])->name('utilisateurs.index');
        Route::get('/utilisateurs/{user}', [AdminUtilisateurController::class, 'show'])->name('utilisateurs.show');
        Route::patch('/utilisateurs/{user}/statut', [AdminUtilisateurController::class, 'updateStatut'])->name('utilisateurs.statut');
    });

require __DIR__.'/auth.php';
