<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('agent_tracabilites', function (Blueprint $table) {
            if(!Schema::hasColumn('agent_tracabilites', 'prenom'))
                $table->string('prenom')->nullable()->after('nom');
            if(!Schema::hasColumn('agent_tracabilites', 'email'))
                $table->string('email')->nullable()->after('matricule');
            if(!Schema::hasColumn('agent_tracabilites', 'telephone'))
                $table->string('telephone')->nullable()->after('email');
            if(!Schema::hasColumn('agent_tracabilites', 'adresse'))
                $table->string('adresse')->nullable()->after('telephone');
        });
    }
    public function down(): void {}
};
