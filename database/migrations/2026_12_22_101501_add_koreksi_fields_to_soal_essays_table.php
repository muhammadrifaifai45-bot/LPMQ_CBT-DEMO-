<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('soal_essays', function (Blueprint $table) {
            // null = belum dicek, true = benar, false = salah
            $table->boolean('is_benar')->nullable()->after('jawaban');
            $table->decimal('skor', 5, 2)->nullable()->after('is_benar');
        });
    }

    public function down(): void
    {
        Schema::table('soal_essays', function (Blueprint $table) {
            $table->dropColumn(['is_benar', 'skor']);
        });
    }
};
