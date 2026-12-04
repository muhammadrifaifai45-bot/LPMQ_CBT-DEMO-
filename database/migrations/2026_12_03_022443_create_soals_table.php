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
        Schema::create('soals', function (Blueprint $table) {
            $table->id();
            $table->enum('kategori', ['TWK', 'TKP', 'TIU']);
            $table->text('pertanyaan');
            $table->text('opsi_a');
            $table->integer('skor_a')->default(0);
            $table->text('opsi_b');
            $table->integer('skor_b')->default(0);
            $table->text('opsi_c');
            $table->integer('skor_c')->default(0);
            $table->text('opsi_d');
            $table->integer('skor_d')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('soals');
    }
};
