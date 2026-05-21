<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aide_beneficiaires', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aide_id')
                  ->constrained('aides')
                  ->onDelete('cascade');
            $table->foreignId('adherent_id')
                  ->constrained('adherents')
                  ->onDelete('cascade');
            $table->decimal('montant_accorde', 10, 2)->default(0);
            $table->integer('nb_cheques')->default(1);
            $table->enum('statut', [
                'en_attente',
                'approuve',
                'refuse'
            ])->default('en_attente');
            $table->text('note')->nullable();
            $table->date('date_traitement')->nullable();
            $table->timestamps();
            $table->unique(['aide_id', 'adherent_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aide_beneficiaires');
    }
};
