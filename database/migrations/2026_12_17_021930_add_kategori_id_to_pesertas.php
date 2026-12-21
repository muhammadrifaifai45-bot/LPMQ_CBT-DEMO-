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
        Schema::table('pesertas', function (Blueprint $table) {
            $table->foreignId('kategori_id')->nullable()
            ->after('posisi')
            ->constrained('kategoris')->nullOnDelete();
        });

        Schema::table('soals', function(Blueprint $table){
            $table->foreignId('soal_id')->nullable()
            ->after('kategori')
            ->constrained('kategoris')->nullOnDelete();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        
    }
};
