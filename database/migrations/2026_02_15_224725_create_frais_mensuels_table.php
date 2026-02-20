<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('frais_mensuels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classe_id')->constrained()->cascadeOnDelete();
            $table->foreignId('annee_scolaire_id')->constrained()->cascadeOnDelete();

            $table->decimal('montant_1_mois', 10, 2);
            $table->decimal('montant_2_mois', 10, 2);
            $table->decimal('montant_3_mois', 10, 2);
            $table->decimal('montant_6_mois', 10, 2);

            $table->timestamps();

            // Contrainte anti-doublon
            $table->unique(['classe_id', 'annee_scolaire_id']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('frais_mensuels');
    }
};
