<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('budgets', function (Blueprint $table) {
            $table->id();
            $table->integer('annee');
            $table->decimal('montant_total', 15, 2)->default(0);
            $table->decimal('montant_restant', 15, 2)->default(0);
            $table->decimal('montant_depense', 15, 2)->default(0);
            $table->integer('alerte_seuil')->default(20); // % restant
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique('annee');
        });
    }
    public function down(): void { Schema::dropIfExists('budgets'); }
};
