<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reclamations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('user_concerne_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('trajet_id')->nullable()->constrained('trajets')->onDelete('set null');
            $table->string('sujet');
            $table->text('message');
            $table->enum('statut', ['en_attente', 'traitee', 'rejetee'])->default('en_attente');
            $table->text('reponse')->nullable();
            $table->timestamp('date_traitement')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reclamations');
    }
};