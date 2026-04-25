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
        Schema::create('personal_access_tokens', function (Blueprint $table) {
            $table->id();

            // العلاقة (user أو أي model)
            $table->morphs('tokenable');

            // اسم التوكن
            $table->string('name');

            // التوكن نفسه
            $table->string('token', 64)->unique();

            // الصلاحيات
            $table->text('abilities')->nullable();

            // آخر استخدام
            $table->timestamp('last_used_at')->nullable();

            // تاريخ الانتهاء
            $table->timestamp('expires_at')->nullable();

            // timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personal_access_tokens');
    }
};