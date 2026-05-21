<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('aide_beneficiaires', function (Blueprint $table) {
            if(!Schema::hasColumn('aide_beneficiaires', 'estivage_type'))
                $table->string('estivage_type')->nullable()->after('note');
            if(!Schema::hasColumn('aide_beneficiaires', 'estivage_ville'))
                $table->string('estivage_ville')->nullable()->after('estivage_type');
            if(!Schema::hasColumn('aide_beneficiaires', 'estivage_mois'))
                $table->string('estivage_mois')->nullable()->after('estivage_ville');
            if(!Schema::hasColumn('aide_beneficiaires', 'choix_fait'))
                $table->boolean('choix_fait')->default(false)->after('estivage_mois');
        });
    }
    public function down(): void {}
};
