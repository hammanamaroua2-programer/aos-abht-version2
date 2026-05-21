<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('commission_votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commission_id')
                  ->constrained('commissions')->onDelete('cascade');
            $table->string('question');
            $table->json('options'); // ['Oui', 'Non', 'Abstention']
            $table->date('date_fin')->nullable();
            $table->enum('statut', ['ouvert', 'ferme'])->default('ouvert');
            $table->foreignId('created_by')
                  ->constrained('adherents')->onDelete('cascade');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('commission_votes'); }
};
