<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('commission_membres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commission_id')
                  ->constrained('commissions')->onDelete('cascade');
            $table->foreignId('adherent_id')
                  ->constrained('adherents')->onDelete('cascade');
            $table->enum('role', ['president', 'membre'])->default('membre');
            $table->enum('statut', ['en_attente', 'accepte', 'refuse'])->default('en_attente');
            $table->text('note')->nullable();
            $table->timestamps();
            $table->unique(['commission_id', 'adherent_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('commission_membres'); }
};
