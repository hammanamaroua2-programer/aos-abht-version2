<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('commission_vote_reponses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vote_id')
                  ->constrained('commission_votes')->onDelete('cascade');
            $table->foreignId('adherent_id')
                  ->constrained('adherents')->onDelete('cascade');
            $table->string('choix');
            $table->timestamps();
            $table->unique(['vote_id', 'adherent_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('commission_vote_reponses'); }
};
