<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('commission_annonces', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commission_id')
                  ->constrained('commissions')->onDelete('cascade');
            $table->string('titre');
            $table->text('contenu');
            $table->enum('type', ['annonce', 'inscription_ouverte'])->default('annonce');
            $table->boolean('inscription_ouverte')->default(false);
            $table->integer('max_inscrits')->nullable();
            $table->date('date_limite')->nullable();
            $table->foreignId('created_by')
                  ->constrained('adherents')->onDelete('cascade');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('commission_annonces'); }
};
