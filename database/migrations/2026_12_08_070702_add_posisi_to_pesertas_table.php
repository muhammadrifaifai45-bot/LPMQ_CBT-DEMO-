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
                $table->string('posisi')->nullable()->after('email');
            }
            $table->string('nama')->nullable()->change();
            $table->string('NIK')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('pesertas', function (Blueprint $table) {
            if (Schema::hasColumn('pesertas', 'posisi')) {
                $table->dropColumn('posisi');
            }
        });
    }
};