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
            if (! Schema::hasColumn('pesertas', 'kategori_id')) {
                $table->foreignId('kategori_id')->nullable()
                    ->after('jabatan')
                    ->constrained('kategoris')->nullOnDelete();
            }
        });

        Schema::table('soals', function (Blueprint $table) {
            if (! Schema::hasColumn('soals', 'kategori_id')) {
                $table->foreignId('kategori_id')->nullable()
                    ->after('kategori')
                    ->constrained('kategoris')->nullOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pesertas', function (Blueprint $table) {
            if (Schema::hasColumn('pesertas', 'kategori_id')) {
                $table->dropConstrainedForeignId('kategori_id');
            }
        });

        Schema::table('soals', function (Blueprint $table) {
            if (Schema::hasColumn('soals', 'kategori_id')) {
                $table->dropConstrainedForeignId('kategori_id');
            }
        });
    }
};
