<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reclamation extends Model
{
    protected $fillable = [
        'user_id',
        'user_concerne_id',
        'trajet_id',
        'sujet',
        'message',
        'statut',
        'reponse',
        'date_traitement',
    ];

    protected function casts(): array
    {
        return [
            'date_traitement' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function userConcerne(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_concerne_id');
    }

    public function trajet(): BelongsTo
    {
        return $this->belongsTo(Trajet::class);
    }
}
