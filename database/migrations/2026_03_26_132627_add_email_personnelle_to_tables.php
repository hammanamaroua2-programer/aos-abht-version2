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
    // التأكد من إضافة الحقل لجدول المشتركين فقط إذا لم يكن موجوداً
    if (Schema::hasTable('adherents')) {
        Schema::table('adherents', function (Blueprint $table) {
            if (!Schema::hasColumn('adherents', 'email_personnelle')) {
                $table->string('email_personnelle')->nullable()->after('email');
            }
        });
    }

    // حذف جدول الوكلاء إذا كان موجوداً لإعادة إنشائه نظيفاً
    Schema::dropIfExists('agents');

    Schema::create('agents', function (Blueprint $table) {
        $table->id();
        $table->string('nom');
        $table->string('prenom');
        $table->string('cin')->unique();
        $table->string('telephone');
        $table->string('email')->unique();
        $table->string('email_personnelle')->nullable();
        $table->string('adresse')->nullable();
        $table->timestamps();
    });
}


    public function down(): void
    {
        Schema::table('tables', function (Blueprint $table) {
            //
        });
    }
};
