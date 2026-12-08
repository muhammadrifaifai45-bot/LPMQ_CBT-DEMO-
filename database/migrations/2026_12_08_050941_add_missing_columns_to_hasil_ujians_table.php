
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hasil_ujians', function (Blueprint $table) {
            if (!Schema::hasColumn('hasil_ujians', 'jadwal_ujian_id')) {
                $table->unsignedBigInteger('jadwal_ujian_id')->nullable();
            }

            if (!Schema::hasColumn('hasil_ujians', 'peserta_id')) {
                $table->unsignedBigInteger('peserta_id')->nullable();
            }

            if (!Schema::hasColumn('hasil_ujians', 'waktu_mulai')) {
                $table->dateTime('waktu_mulai')->nullable();
            }

            if (!Schema::hasColumn('hasil_ujians', 'waktu_selesai')) {
                $table->dateTime('waktu_selesai')->nullable();
            }

            if (!Schema::hasColumn('hasil_ujians', 'jumlah_benar')) {
                $table->integer('jumlah_benar')->default(0);
            }

            if (!Schema::hasColumn('hasil_ujians', 'jumlah_salah')) {
                $table->integer('jumlah_salah')->default(0);
            }

            if (!Schema::hasColumn('hasil_ujians', 'nilai')) {
                $table->integer('nilai')->default(0);
            }

            if (!Schema::hasColumn('hasil_ujians', 'status_selesksi')) {
                $table->enum('status_selesksi', [
                    'Proses',
                    'Lulus',
                    'Tidak Lulus'
                ])->default('Proses');
            }
        });
    }

    public function down(): void
    {
        Schema::table('hasil_ujians', function (Blueprint $table) {
            $table->dropColumn([
                'jadwal_ujian_id',
                'peserta_id',
                'waktu_mulai',
                'waktu_selesai',
                'jumlah_benar',
                'jumlah_salah',
                'nilai',
                'status_selesksi',
            ]);
        });
    }
};
