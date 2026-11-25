
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('villes', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 100)->unique();
            $table->timestamps();
            //Crée automatiquement deux colonnes: created_at et updated_at pour suivre la date de création et de mise à jour des enregistrements.
        });
    }
    //down permet de supprimer la table si jamais on veut revenir en arrière dans les migrations. Cela est utile pour annuler les modifications apportées à la base de données.
    public function down(): void
    {
        Schema::dropIfExists('villes');
    }
};
