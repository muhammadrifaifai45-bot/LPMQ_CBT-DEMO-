<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('soals', function (Blueprint $table) {
            if (! Schema::hasColumn('soals', 'tingkat_kesulitan')) {
                $table->string('tingkat_kesulitan', 20)->default('sedang');
            }
        });

        Schema::table('soal_essays', function (Blueprint $table) {
            if (! Schema::hasColumn('soal_essays', 'tingkat_kesulitan')) {
                $table->string('tingkat_kesulitan', 20)->default('sedang');
            }
        });

        // Ubah FK soal_essays.used_in_jadwal_id dari cascadeOnDelete -> nullOnDelete
        if (Schema::hasColumn('soal_essays', 'used_in_jadwal_id')) {
            Schema::table('soal_essays', function (Blueprint $table) {
                $table->dropForeign(['used_in_jadwal_id']);
                $table->foreign('used_in_jadwal_id')
                    ->references('id')
                    ->on('jadwal_ujians')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::table('soals', function (Blueprint $table) {
            if (Schema::hasColumn('soals', 'tingkat_kesulitan')) {
                $table->dropColumn('tingkat_kesulitan');
            }
        });

        Schema::table('soal_essays', function (Blueprint $table) {
            if (Schema::hasColumn('soal_essays', 'tingkat_kesulitan')) {
                $table->dropColumn('tingkat_kesulitan');
            }
        });

        if (Schema::hasColumn('soal_essays', 'used_in_jadwal_id')) {
            Schema::table('soal_essays', function (Blueprint $table) {
                $table->dropForeign(['used_in_jadwal_id']);
                $table->foreign('used_in_jadwal_id')
                    ->references('id')
                    ->on('jadwal_ujians')
                    ->cascadeOnDelete();
            });
        }
    }
};
