
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesertas', function (Blueprint $table) {
            $table->string('posisi')->after('nama');
            $table->enum('status_login', ['aktif', 'nonaktif', 'done'])
                ->default('nonaktif')
                ->after('jenis_kelamin');
        });
    }

    public function down(): void
    {
        Schema::table('pesertas', function (Blueprint $table) {
            $table->dropColumn(['posisi', 'status_login']);
        });
    }
};
