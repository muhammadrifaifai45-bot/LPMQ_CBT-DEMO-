<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Perluas sementara agar data lama & baru sama-sama valid
        DB::statement("ALTER TABLE hasil_ujians MODIFY COLUMN status_seleksi ENUM('Proses', 'Lulus', 'Tidak Lulus', 'Selesai', 'Belum Selesai') NOT NULL DEFAULT 'Proses'");

        // 2. Pindahkan data lama ke nilai baru
        DB::table('hasil_ujians')
            ->whereIn('status_seleksi', ['Lulus', 'Tidak Lulus'])
            ->update(['status_seleksi' => 'Selesai']);

        // 3. Kunci ke enum final
        DB::statement("ALTER TABLE hasil_ujians MODIFY COLUMN status_seleksi ENUM('Proses', 'Selesai', 'Belum Selesai') NOT NULL DEFAULT 'Proses'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE hasil_ujians MODIFY COLUMN status_seleksi ENUM('Proses', 'Lulus', 'Tidak Lulus', 'Selesai', 'Belum Selesai') NOT NULL DEFAULT 'Proses'");

        DB::table('hasil_ujians')
            ->whereIn('status_seleksi', ['Selesai', 'Belum Selesai'])
            ->update(['status_seleksi' => 'Proses']);

        DB::statement("ALTER TABLE hasil_ujians MODIFY COLUMN status_seleksi ENUM('Proses', 'Lulus', 'Tidak Lulus') NOT NULL DEFAULT 'Proses'");
    }
};
