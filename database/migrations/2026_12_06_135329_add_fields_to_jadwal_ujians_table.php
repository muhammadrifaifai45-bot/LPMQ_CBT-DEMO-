
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_ujians', function (Blueprint $table) {
            $table->string('judul_ujian')->after('id');
            $table->date('tanggal_ujian')->after('judul_ujian');
            $table->time('waktu_mulai')->after('tanggal_ujian');
            $table->integer('durasi')->after('waktu_mulai');
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_ujians', function (Blueprint $table) {
            $table->dropColumn([
                'judul_ujian',
                'tanggal_ujian',
                'waktu_mulai',
                'durasi',
            ]);
        });
    }
};
