<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            // Ajout de la colonne user_id (clé étrangère vers users)
            $table->foreignId('user_id')
                ->after('id')
                ->constrained()
                ->onDelete('cascade');

            // Ajout de la colonne voiture_id (clé étrangère vers voitures)
            $table->foreignId('voiture_id')
                ->after('user_id')
                ->constrained()
                ->onDelete('cascade');

            // Ajout de la colonne statut_reservation
            $table->enum('statut_reservation', ['en_attente', 'confirmee', 'annulee', 'terminee'])
                ->after('heure_reservation')
                ->default('en_attente');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['voiture_id']);
            $table->dropColumn(['user_id', 'voiture_id', 'statut_reservation']);
        });
    }
};
