<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('avis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trajet_id')->constrained('trajets')->onDelete('cascade');
            $table->foreignId('passager_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('conducteur_id')->constrained('users')->onDelete('cascade');
            $table->unsignedTinyInteger('note');
            $table->text('commentaire')->nullable();
            $table->timestamps();

            $table->unique(['trajet_id', 'passager_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('avis');
    }
};