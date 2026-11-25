
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trajets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('vehicule_id')->constrained('vehicules')->onDelete('cascade');
            $table->foreignId('ville_depart_id')->constrained('villes')->onDelete('restrict');
            $table->foreignId('ville_arrivee_id')->constrained('villes')->onDelete('restrict');
            $table->dateTime('date_depart');
            $table->dateTime('date_arrivee');
            $table->decimal('prix', 8, 2);
            $table->integer('nombre_places');
            $table->integer('places_disponibles');
            $table->text('description')->nullable();
            $table->enum('statut', ['en_attente', 'approuve', 'refuse'])->default('en_attente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trajets');
    }
};
