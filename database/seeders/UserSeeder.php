<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@wassalni.tn'],
            [
                'name' => 'Administrateur',
                'telephone' => '20111222',
                'role' => 'admin',
                'statut_compte' => 'actif',
                'email_verified_at' => now(),
                'password' => 'Admin@123',
            ]
        );

        User::updateOrCreate(
            ['email' => 'ahmed@wassalni.tn'],
            [
                'name' => 'Ahmed Ben Ali',
                'telephone' => '22111222',
                'role' => 'conducteur',
                'statut_compte' => 'actif',
                'email_verified_at' => now(),
                'password' => 'Ahmed@123',
            ]
        );

        User::updateOrCreate(
            ['email' => 'mohamed@wassalni.tn'],
            [
                'name' => 'Mohamed Trabelsi',
                'telephone' => '23111222',
                'role' => 'conducteur',
                'statut_compte' => 'actif',
                'email_verified_at' => now(),
                'password' => 'Mohamed@123',
            ]
        );

        User::updateOrCreate(
            ['email' => 'sara@wassalni.tn'],
            [
                'name' => 'Sara Mansour',
                'telephone' => '24111222',
                'role' => 'passager',
                'statut_compte' => 'actif',
                'email_verified_at' => now(),
                'password' => 'Sara@123',
            ]
        );

        User::updateOrCreate(
            ['email' => 'ali@wassalni.tn'],
            [
                'name' => 'Ali Gharbi',
                'telephone' => '25111222',
                'role' => 'passager',
                'statut_compte' => 'actif',
                'email_verified_at' => now(),
                'password' => 'Ali@123',
            ]
        );

        User::updateOrCreate(
            ['email' => 'moetez.lajili@isimg.tn'],
            [
                'name' => 'Moetez Ben Amor',
                'telephone' => '26111222',
                'role' => 'passager',
                'statut_compte' => 'actif',
                'email_verified_at' => now(),
                'password' => 'Moetez@123',
            ]
        );
    }
}
