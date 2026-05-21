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
        Schema::create('votes', function (Blueprint $table) {
    $table->id();
    $table->string('question');
    $table->json('options');
    $table->enum('visible_pour', ['bureau', 'tous'])->default('bureau');
    $table->date('date_fin')->nullable();
    $table->enum('statut', ['ouvert', 'ferme'])->default('ouvert');
    $table->foreignId('created_by')->constrained('adherents')->onDelete('cascade');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};
