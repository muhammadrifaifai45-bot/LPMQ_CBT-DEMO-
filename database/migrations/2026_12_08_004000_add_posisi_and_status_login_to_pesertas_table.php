<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesertas', function (Blueprint $table) {
            if (! Schema::hasColumn('pesertas', 'posisi')) {
                $table->string('posisi')->nullable()->after('nama');
            }

            if (! Schema::hasColumn('pesertas', 'status_login')) {
                $table->enum('status_login', ['aktif', 'nonaktif', 'done'])
                    ->default('nonaktif')
                    ->after('jenis_kelamin');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pesertas', function (Blueprint $table) {
            $columnsToDrop = [];

            if (Schema::hasColumn('pesertas', 'posisi')) {
                $columnsToDrop[] = 'posisi';
            }

            if (Schema::hasColumn('pesertas', 'status_login')) {
                $columnsToDrop[] = 'status_login';
            }

            if ($columnsToDrop !== []) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};