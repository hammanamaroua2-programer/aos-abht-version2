<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('commission_reunions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commission_id')
                  ->constrained('commissions')->onDelete('cascade');
            $table->string('titre');
            $table->date('date_reunion');
            $table->time('heure')->nullable();
            $table->string('lieu')->nullable();
            $table->text('ordre_du_jour')->nullable();
            $table->text('compte_rendu')->nullable();
            $table->enum('statut', ['planifiee', 'terminee', 'annulee'])->default('planifiee');
            $table->foreignId('created_by')
                  ->constrained('adherents')->onDelete('cascade');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('commission_reunions'); }
};
