<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesertas', function (Blueprint $table) {
            if (Schema::hasColumn('pesertas', 'kategori_id')) {
                $table->dropConstrainedForeignId('kategori_id');
            }
            if(Schema::hasColumn('pesertas','tanggal_lahir')){
                $table->dropColumn('tanggal_lahir');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pesertas', function (Blueprint $table) {
            if (! Schema::hasColumn('pesertas', 'kategori_id')) {
                $table->foreignId('kategori_id')
                    ->nullable()
                    ->after('jabatan')
                    ->constrained('kategoris')
                    ->nullOnDelete();
            }
            if(! Schema::hasColumn('pesertas','tanggal_lahir')){
                $table->date('tanggal_lahir')->nullable();
            }
        });
    }
};
