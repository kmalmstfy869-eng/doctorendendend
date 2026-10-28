<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->string('whatsapp')->nullable()->change();
            $table->string('qualification')->nullable()->change();

            $table->enum('experience', [
                'أقل من سنة',
                'من سنة إلى 3 سنوات',
                'من 3 إلى 5 سنوات',
                'أكثر من 5 سنوات',
            ])->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->string('whatsapp')->nullable(false)->change();
            $table->string('qualification')->nullable(false)->change();

            $table->enum('experience', [
                'أقل من سنة',
                'من سنة إلى 3 سنوات',
                'من 3 إلى 5 سنوات',
                'أكثر من 5 سنوات',
            ])->nullable(false)->change();
        });
    }
};
