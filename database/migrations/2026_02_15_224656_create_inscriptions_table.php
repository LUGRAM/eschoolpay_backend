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
        Schema::create('inscriptions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('eleve_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('classe_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('annee_scolaire_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->date('date_inscription');

            $table->decimal('frais_inscription', 10, 2);

            $table->timestamps();

            // Empêche un élève d’être inscrit 2 fois la même année
            $table->unique(['eleve_id', 'annee_scolaire_id']);
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscriptions');
    }
};
