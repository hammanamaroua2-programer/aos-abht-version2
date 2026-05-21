<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evenement_inscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evenement_id')
                  ->constrained('evenements')
                  ->onDelete('cascade');
            $table->foreignId('adherent_id')
                  ->constrained('adherents')
                  ->onDelete('cascade');
            $table->enum('statut', ['inscrit', 'annule'])->default('inscrit');
            $table->timestamps();

            // Un adhérent ne peut s'inscrire qu'une fois par événement
            $table->unique(['evenement_id', 'adherent_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evenement_inscriptions');
    }
};
