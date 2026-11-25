<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Ville;
use App\Models\Vehicule;
use App\Models\Trajet;
use Illuminate\Database\Seeder;

class TrajetSeeder extends Seeder
{
    public function run(): void
    {
        $ahmed = User::where('email', 'ahmed@wassalni.tn')->first();
        $mohamed = User::where('email', 'mohamed@wassalni.tn')->first();

        $clio = Vehicule::where('immatriculation', '123 TUN 4567')->first();
        $peugeot = Vehicule::where('immatriculation', '234 TUN 5678')->first();
        $golf = Vehicule::where('immatriculation', '345 TUN 6789')->first();
        $hyundai = Vehicule::where('immatriculation', '456 TUN 7890')->first();

        $trajets = [
            [
                'user_id' => $ahmed->id,
                'vehicule_id' => $clio->id,
                'ville_depart_id' => Ville::where('nom', 'Tunis')->first()->id,
                'ville_arrivee_id' => Ville::where('nom', 'Sousse')->first()->id,
                'date_depart' => now()->addDays(2)->setTime(8, 0),
                'date_arrivee' => now()->addDays(2)->setTime(10, 0),
                'prix' => 15,
                'nombre_places' => 4,
                'places_disponibles' => 4,
                'description' => 'Trajet confortable vers Sousse.',
                'statut' => 'approuve',
            ],
            [
                'user_id' => $ahmed->id,
                'vehicule_id' => $peugeot->id,
                'ville_depart_id' => Ville::where('nom', 'Sousse')->first()->id,
                'ville_arrivee_id' => Ville::where('nom', 'Monastir')->first()->id,
                'date_depart' => now()->addDays(3)->setTime(9, 0),
                'date_arrivee' => now()->addDays(3)->setTime(10, 0),
                'prix' => 8,
                'nombre_places' => 4,
                'places_disponibles' => 4,
                'description' => 'Départ le matin.',
                'statut' => 'approuve',
            ],
            [
                'user_id' => $mohamed->id,
                'vehicule_id' => $golf->id,
                'ville_depart_id' => Ville::where('nom', 'Tunis')->first()->id,
                'ville_arrivee_id' => Ville::where('nom', 'Sfax')->first()->id,
                'date_depart' => now()->addDays(4)->setTime(7, 0),
                'date_arrivee' => now()->addDays(4)->setTime(10, 30),
                'prix' => 25,
                'nombre_places' => 4,
                'places_disponibles' => 4,
                'description' => 'Voyage direct vers Sfax.',
                'statut' => 'approuve',
            ],
            [
                'user_id' => $mohamed->id,
                'vehicule_id' => $hyundai->id,
                'ville_depart_id' => Ville::where('nom', 'Gabès')->first()->id,
                'ville_arrivee_id' => Ville::where('nom', 'Sfax')->first()->id,
                'date_depart' => now()->addDays(5)->setTime(14, 0),
                'date_arrivee' => now()->addDays(5)->setTime(16, 0),
                'prix' => 12,
                'nombre_places' => 4,
                'places_disponibles' => 4,
                'description' => 'Trajet de Gabès vers Sfax.',
                'statut' => 'approuve',
            ],
            [
                'user_id' => $ahmed->id,
                'vehicule_id' => $clio->id,
                'ville_depart_id' => Ville::where('nom', 'Tunis')->first()->id,
                'ville_arrivee_id' => Ville::where('nom', 'Nabeul')->first()->id,
                'date_depart' => now()->addDays(6)->setTime(8, 30),
                'date_arrivee' => now()->addDays(6)->setTime(10, 0),
                'prix' => 10,
                'nombre_places' => 4,
                'places_disponibles' => 4,
                'description' => 'Départ de Tunis vers Nabeul.',
                'statut' => 'en_attente',
            ],
        ];

        foreach ($trajets as $trajet) {
            Trajet::updateOrCreate(
                [
                    'user_id' => $trajet['user_id'],
                    'vehicule_id' => $trajet['vehicule_id'],
                    'date_depart' => $trajet['date_depart'],
                ],
                $trajet
            );
        }
    }
}
