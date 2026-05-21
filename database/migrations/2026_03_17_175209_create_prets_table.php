<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('prets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('adherent_id')
                  ->constrained('adherents')->onDelete('cascade');
            $table->decimal('montant_total', 15, 2);
            $table->decimal('montant_rembourse', 15, 2)->default(0);
            $table->decimal('montant_restant', 15, 2);
            $table->integer('nb_echeances')->default(1);
            $table->decimal('montant_echeance', 15, 2)->default(0);
            $table->date('date_debut');
            $table->date('date_fin')->nullable();
            $table->enum('statut', [
                'en_cours', 'rembourse', 'en_retard'
            ])->default('en_cours');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')
                  ->constrained('adherents')->onDelete('cascade');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('prets'); }
};
