<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adherents', function (Blueprint $table) {
            $table->id();

            // Informations personnelles
            $table->string('nom');
            $table->string('prenom');
            $table->string('cin')->unique();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('telephone')->nullable();
            $table->date('date_naissance')->nullable();
            $table->string('adresse')->nullable();

            // Informations professionnelles
            $table->string('matricule')->unique();
            $table->string('grade')->nullable();
            $table->integer('echelle')->default(1);
            $table->enum('type', ['statutaire', 'detache', 'retraite']);

            // Rôle dans l'application
            $table->enum('role', ['admin', 'comptable', 'membre'])->default('membre');

            // Statut
            $table->enum('statut', ['actif', 'inactif', 'en_attente'])->default('en_attente');
            $table->boolean('paiement_confirme')->default(false);

            // Dates important 
            $table->date('date_adhesion')->nullable();
            $table->date('date_renouvellement')->nullable();
            $table->date('date_derniere_aide')->nullable();


            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adherents');
    }
};
