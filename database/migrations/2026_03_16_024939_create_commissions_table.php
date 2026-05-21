<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('commissions', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->enum('type', [
                'sociale', 'culturelle', 'financiere',
                'sportive', 'autre'
            ]);
            $table->string('autre_type')->nullable();
            $table->text('description')->nullable();
            $table->foreignId('president_id')
                  ->constrained('adherents')->onDelete('cascade');
            $table->enum('statut', ['active', 'inactive'])->default('active');
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('commissions'); }
};
