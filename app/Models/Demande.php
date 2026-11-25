<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Demande extends Model
{
    use HasFactory;
    //HasFactory est un trait fourni par Laravel qui permet de générer facilement des instances de modèles pour les tests et le peuplement de la base de données.
    //  Il fournit une interface fluide pour créer des modèles avec des données factices.

    protected $fillable = [
        'user_id',
        'type',
        'description',
        'statut',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}