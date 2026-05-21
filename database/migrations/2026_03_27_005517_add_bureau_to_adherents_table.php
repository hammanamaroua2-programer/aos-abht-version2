<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('adherents', function (Blueprint $table) {
            $table->boolean('is_bureau')->default(false)->after('role');
        });
    }
    public function down(): void {
        Schema::table('adherents', function (Blueprint $table) {
            $table->dropColumn('is_bureau');
        });
    }
};
