<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('aide_beneficiaires', function (Blueprint $table) {
            if(!Schema::hasColumn('aide_beneficiaires', 'mode_paiement'))
                $table->string('mode_paiement')->default('especes')->after('nb_cheques');
            if(!Schema::hasColumn('aide_beneficiaires', 'numero_cheque'))
                $table->string('numero_cheque')->nullable()->after('mode_paiement');
        });
    }
    public function down(): void {}
};
