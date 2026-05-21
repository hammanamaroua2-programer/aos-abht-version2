<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('aides', function (Blueprint $table) {
        $table->string('modes')->nullable(); // nullable باش ما يعطيكش مشاكل
    });
}

public function down()
{
    Schema::table('aides', function (Blueprint $table) {
        $table->dropColumn('modes');
    });
}
};
