
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('telephone')->nullable()->after('email');
            $table->enum('role', ['passager', 'conducteur', 'admin'])->default('passager')->after('telephone');
            $table->enum('statut_compte', ['en_attente', 'actif', 'bloque'])->default('en_attente')->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['telephone', 'role', 'statut_compte']);
        });
    }
};
