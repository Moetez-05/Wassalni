<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vehicule;
use Illuminate\Database\Seeder;

class VehiculeSeeder extends Seeder
{
    public function run(): void
    {
        $ahmed = User::where('email', 'ahmed@wassalni.tn')->first();
        $mohamed = User::where('email', 'mohamed@wassalni.tn')->first();

        $vehicules = [
            [
                'user_id' => $ahmed->id,
                'marque' => 'Renault',
                'modele' => 'Clio 4',
                'immatriculation' => '123 TUN 4567',
                'nombre_places' => 4,
                'couleur' => 'Blanc',
            ],
            [
                'user_id' => $ahmed->id,
                'marque' => 'Peugeot',
                'modele' => '208',
                'immatriculation' => '234 TUN 5678',
                'nombre_places' => 4,
                'couleur' => 'Gris',
            ],
            [
                'user_id' => $mohamed->id,
                'marque' => 'Volkswagen',
                'modele' => 'Golf 7',
                'immatriculation' => '345 TUN 6789',
                'nombre_places' => 4,
                'couleur' => 'Noir',
            ],
            [
                'user_id' => $mohamed->id,
                'marque' => 'Hyundai',
                'modele' => 'i20',
                'immatriculation' => '456 TUN 7890',
                'nombre_places' => 4,
                'couleur' => 'Rouge',
            ],
        ];

        foreach ($vehicules as $vehicule) {
            Vehicule::updateOrCreate(
                ['immatriculation' => $vehicule['immatriculation']],
                $vehicule
            );
        }
    }
}
