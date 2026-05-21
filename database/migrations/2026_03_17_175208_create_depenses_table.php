<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('depenses', function (Blueprint $table) {
            $table->id();
            $table->integer('annee');
            $table->string('titre');
            $table->decimal('montant', 15, 2);
            $table->enum('categorie', [
                'aide', 'evenement', 'achat',
                'salaire', 'loyer', 'autre'
            ])->default('autre');
            $table->enum('type', ['auto', 'manuelle'])->default('manuelle');
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->string('reference_type')->nullable();
            $table->date('date_depense');
            $table->text('description')->nullable();
            $table->foreignId('created_by')
                  ->constrained('adherents')->onDelete('cascade');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('depenses'); }
};
