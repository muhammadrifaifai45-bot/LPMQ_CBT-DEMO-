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
        Schema::create('soal_essays', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peserta_id')->nullable()->constrained('pesertas')->cascadeOnDelete();
            $table->foreignId('jadwal_ujian_id')->nullable()->constrained('jadwal_ujians')->cascadeOnDelete();
            $table->string('kategori')->nullable();
            $table->string('pertanyaan');
            $table->longText('jawaban')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('soal_essays');
    }
};
