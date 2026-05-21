<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aides', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->enum('type', [
                'entree_scolaire',
                'hajj',
                'naissance',
                'mariage',
                'deces',
                'panier_ramadan',
                'pret',
                'autre'
            ]);
            $table->text('description')->nullable();
            $table->string('autre_description')->nullable();
            $table->decimal('montant_fixe', 10, 2)->default(0);
            $table->integer('nb_cheques')->default(1);
            $table->enum('mode', ['annonce', 'directe'])->default('annonce');
            $table->enum('statut', ['ouvert', 'ferme'])->default('ouvert');
            $table->date('date_limite')->nullable();
            $table->integer('max_beneficiaires')->nullable();
            $table->foreignId('created_by')
                  ->constrained('adherents')
                  ->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aides');
    }
};
