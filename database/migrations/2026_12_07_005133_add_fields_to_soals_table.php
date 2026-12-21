<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('soals', function (Blueprint $table) {
            if (Schema::hasColumn('soals', 'kunci_jawaban')) {
                $table->string('kunci_jawaban', 20)->nullable()->change();
            }

            foreach (['opsi_a', 'opsi_b', 'opsi_c', 'opsi_d'] as $opsi) {
                if (Schema::hasColumn('soals', $opsi)) {
                    $table->text($opsi)->nullable()->change();
                }
            }

            if (! Schema::hasColumn('soals', 'tipe')) {
                $table->string('tipe', 10)->nullable()->default('pg');
            }

            if (! Schema::hasColumn('soals', 'kategori_id')) {
                $table->foreignId('kategori_id')
                    ->nullable()
                    ->constrained('kategoris')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('soals', 'batch_import')) {
                $table->string('batch_import')->nullable()->index();
            }

            if (! Schema::hasColumn('soals', 'used_in_jadwal_id')) {
                $table->foreignId('used_in_jadwal_id')
                    ->nullable()
                    ->constrained('jadwal_ujians')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('soals', 'gambar')) {
                $table->string('gambar')->nullable();
            }

            if (! Schema::hasColumn('soals', 'deskripsi_gambar')) {
                $table->text('deskripsi_gambar')->nullable();
            }
        });

        Schema::table('soal_essays', function (Blueprint $table) {
            if (! Schema::hasColumn('soal_essays', 'kategori_id')) {
                $table->foreignId('kategori_id')
                    ->nullable()
                    ->constrained('kategoris')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('soal_essays', 'batch_import')) {
                $table->string('batch_import')->nullable()->index();
            }

            if (! Schema::hasColumn('soal_essays', 'used_in_jadwal_id')) {
                $table->foreignId('used_in_jadwal_id')
                    ->nullable()
                    ->constrained('jadwal_ujians')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('soal_essays', 'gambar')) {
                $table->string('gambar')->nullable();
            }

            if (! Schema::hasColumn('soal_essays', 'deskripsi_gambar')) {
                $table->text('deskripsi_gambar')->nullable();
            }

            if (! Schema::hasColumn('soal_essays', 'bobot_poin')) {
                $table->unsignedInteger('bobot_poin')->default(10);
            }
        });
    }

    public function down(): void
    {
        Schema::table('soals', function (Blueprint $table) {
            if (Schema::hasColumn('soals', 'used_in_jadwal_id')) {
                $table->dropConstrainedForeignId('used_in_jadwal_id');
            }

            if (Schema::hasColumn('soals', 'kategori_id')) {
                $table->dropConstrainedForeignId('kategori_id');
            }

            $columns = array_filter(
                ['tipe', 'batch_import', 'gambar', 'deskripsi_gambar'],
                fn ($col) => Schema::hasColumn('soals', $col)
            );
            if (! empty($columns)) {
                $table->dropColumn($columns);
            }

            if (Schema::hasColumn('soals', 'kunci_jawaban')) {
                $table->char('kunci_jawaban', 1)->nullable()->change();
            }

            foreach (['opsi_a', 'opsi_b', 'opsi_c', 'opsi_d'] as $opsi) {
                if (Schema::hasColumn('soals', $opsi)) {
                    $table->string($opsi, 255)->nullable()->change();
                }
            }
        });

        Schema::table('soal_essays', function (Blueprint $table) {
            if (Schema::hasColumn('soal_essays', 'used_in_jadwal_id')) {
                $table->dropConstrainedForeignId('used_in_jadwal_id');
            }

            if (Schema::hasColumn('soal_essays', 'kategori_id')) {
                $table->dropConstrainedForeignId('kategori_id');
            }

            $columns = array_filter(
                ['batch_import', 'gambar', 'deskripsi_gambar', 'bobot_poin'],
                fn ($col) => Schema::hasColumn('soal_essays', $col)
            );
            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
