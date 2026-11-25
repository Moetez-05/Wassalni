<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trajet extends Model
{
    //$fillable permet de définir les champs qui peuvent être remplis en masse (mass assignment) lors de la création ou de la mise à jour d'un modèle. 
    // Cela protège contre les attaques de type "mass assignment" en limitant les champs qui peuvent être assignés via des entrées utilisateur.
    protected $fillable = [
        'user_id',
        'vehicule_id',
        'ville_depart_id',
        'ville_arrivee_id',
        'date_depart',
        'date_arrivee',
        'prix',
        'nombre_places',
        'places_disponibles',
        'description',
        'statut',
        'est_effectue',
    ];

    protected function casts(): array
    {
        return [
            'date_depart' => 'datetime',
            'date_arrivee' => 'datetime',
            'prix' => 'decimal:2',
            'est_effectue' => 'boolean',
        ];
    }
    //casts permet de définir comment les attributs du modèle doivent être convertis lorsqu'ils sont accédés ou modifiés.

    public function conducteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function vehicule(): BelongsTo
    {
        return $this->belongsTo(Vehicule::class);
    }

    public function villeDepart(): BelongsTo
    {
        return $this->belongsTo(Ville::class, 'ville_depart_id');
    }

    public function villeArrivee(): BelongsTo
    {
        return $this->belongsTo(Ville::class, 'ville_arrivee_id');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function avis(): HasMany
    {
        return $this->hasMany(Avis::class);
    }

    public function favoris(): HasMany
    {
        return $this->hasMany(Favoris::class);
    }
}
