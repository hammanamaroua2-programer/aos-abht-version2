<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('agent_tracabilites', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('matricule');
            $table->decimal('montant', 15, 2)->default(0);
            $table->string('type_operation')->nullable();
            $table->text('note')->nullable();
            $table->date('date_operation');
            $table->foreignId('created_by')
                  ->constrained('adherents')->onDelete('cascade');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('agent_tracabilites'); }
};
