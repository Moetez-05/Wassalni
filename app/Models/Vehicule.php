<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicule extends Model
{
    protected $fillable = [
        'user_id',
        'marque',
        'modele',
        'immatriculation',
        'nombre_places',
        'couleur',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function trajets(): HasMany
    {
        return $this->hasMany(Trajet::class);
    }
}
