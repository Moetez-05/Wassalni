<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ville;

class VilleSeeder extends Seeder
{
    public function run(): void
    {
        $villes = [
            'Tunis',
            'Sousse',
            'Sfax',
            'Gabès',
            'Monastir',
            'Mahdia',
            'Nabeul',
            'Bizerte',
            'Kairouan',
            'Gafsa',
            'Ariana',
            'Ben Arous',
            'Medenine',
            'Djerba',
            'Tozeur'
        ];

        foreach ($villes as $ville) {
            Ville::firstOrCreate(['nom' => $ville]);
        }
    }
}
