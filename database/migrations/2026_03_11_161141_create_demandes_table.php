<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demandes', function (Blueprint $table) {
            $table->id();

            // Adhérent qui fait la demande
            $table->foreignId('adherent_id')
                  ->constrained('adherents')
                  ->onDelete('cascade');

            // Type de demande
            $table->enum('type', [
                'entree_scolaire',
                'centre_information',
                'hajj',
                'naissance',
                'deces',
                'mariage',
                'panier_ramadan',
                'renouvellement'
            ]);

            // Informations de la demande
            $table->text('description')->nullable();
            $table->decimal('montant_demande', 10, 2)->default(0);
            $table->decimal('montant_accorde', 10, 2)->default(0);

            // Statut
            $table->enum('statut', [
                'en_attente',
                'approuvee',
                'refusee'
            ])->default('en_attente');

            // Commentaire admin
            $table->text('commentaire_admin')->nullable();

            // Pièces jointes
            $table->string('fichier_joint')->nullable();

            // Dates
            $table->date('date_evenement')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demandes');
    }
};
