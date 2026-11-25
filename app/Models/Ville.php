<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ville extends Model
{
    protected $fillable = ['nom'];
    //$fillable est un tableau qui définit les attributs pouvant être assignés en masse.
    //  Cela permet de protéger contre les attaques de type "mass assignment" en spécifiant explicitement quels champs peuvent être remplis via des méthodes comme create() ou update(). 
    // Dans ce cas, seul le champ 'nom' peut être assigné en masse.
    
}
