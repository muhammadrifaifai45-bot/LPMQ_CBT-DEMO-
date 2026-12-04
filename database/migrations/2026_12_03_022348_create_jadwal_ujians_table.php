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
        Schema::create('jadwal_ujians', function (Blueprint $table) {
            $table->id();
            $table->varchar(100,'nama_ujian');
            $table->dateTime('tanggal_mulai');
            $table->integer('durasi_menit');
            $table->integer('jml_twk')->default(30);
            $table->integer('pg_twk')->default(65);
            $table->int('jml_tkp')->default(35);
            $table->integer('pg_tkp')->default(80);
            $table->int('jml_tpu')->default(45);
            $table->integer('pg_tpu')->default(166);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_ujians');
    }
};
