<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesertas', function (Blueprint $table) {
            if (Schema::hasColumn('pesertas', 'NIK') && ! Schema::hasColumn('pesertas', 'nip')) {
                $table->renameColumn('NIK', 'nip');
            }

            if (Schema::hasColumn('pesertas', 'posisi') && ! Schema::hasColumn('pesertas', 'jabatan')) {
                $table->renameColumn('posisi', 'jabatan');
            }

            if (! Schema::hasColumn('pesertas', 'unit_kerja')) {
                $table->string('unit_kerja')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pesertas', function (Blueprint $table) {
            if (Schema::hasColumn('pesertas', 'unit_kerja')) {
                $table->dropColumn('unit_kerja');
            }

            if (Schema::hasColumn('pesertas', 'jabatan') && ! Schema::hasColumn('pesertas', 'posisi')) {
                $table->renameColumn('jabatan', 'posisi');
            }

            if (Schema::hasColumn('pesertas', 'nip') && ! Schema::hasColumn('pesertas', 'NIK')) {
                $table->renameColumn('nip', 'NIK');
            }
        });
    }
};