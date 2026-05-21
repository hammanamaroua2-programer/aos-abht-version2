<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vote_reponses', function (Blueprint $table) {
    $table->id();
    $table->foreignId('vote_id')->constrained()->onDelete('cascade');
    $table->foreignId('adherent_id')->constrained()->onDelete('cascade');
    $table->string('choix');
    $table->unique(['vote_id', 'adherent_id']); 
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vote_responses');
    }
};
