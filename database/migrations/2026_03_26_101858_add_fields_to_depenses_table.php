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
    Schema::table('depenses', function (Blueprint $table) {
        $table->string('beneficiaire_nom')->nullable();
        $table->string('type_aide')->nullable();
    });
}

public function down(): void
{
    Schema::table('depenses', function (Blueprint $table) {
        $table->dropColumn(['beneficiaire_nom', 'type_aide']);
    });
}
};
