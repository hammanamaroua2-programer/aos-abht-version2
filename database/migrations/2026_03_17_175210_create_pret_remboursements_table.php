<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pret_remboursements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pret_id')
                  ->constrained('prets')->onDelete('cascade');
            $table->decimal('montant', 15, 2);
            $table->date('date_remboursement');
            $table->string('mode_paiement')->default('especes');
            $table->string('numero_cheque')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')
                  ->constrained('adherents')->onDelete('cascade');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('pret_remboursements'); }
};
