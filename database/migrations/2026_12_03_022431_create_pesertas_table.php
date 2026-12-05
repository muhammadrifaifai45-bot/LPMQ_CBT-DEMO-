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
        Schema::create('pesertas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('no_peserta')->unique();
            $table->string('pin_peserta');
            $table->string('posisi');
            $table->string('NIK')->unique();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->enum('status_login', ['aktif','nonaktif','done'])->default('nonaktif');
            $table->string('tanggal_lahir')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesertas');
    }
};
