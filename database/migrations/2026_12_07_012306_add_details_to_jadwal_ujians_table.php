
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_ujians', function (Blueprint $table) {
            $table->string('kategori_soal')->nullable();
            $table->string('kode_akses')->nullable()->unique();
            $table->integer('jumlah_soal')->nullable();
            $table->integer('passing_grade')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_ujians', function (Blueprint $table) {
            $table->dropUnique(['kode_akses']);

            $table->dropColumn([
                'kategori_soal',
                'kode_akses',
                'jumlah_soal',
                'passing_grade',
            ]);
        });
    }
};
