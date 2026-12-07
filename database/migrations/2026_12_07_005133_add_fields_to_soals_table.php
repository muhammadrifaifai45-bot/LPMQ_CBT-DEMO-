
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('soals', function (Blueprint $table) {
            if (! Schema::hasColumn('soals', 'kategori')) {
                $table->string('kategori')->nullable()->index();
            }

            if (! Schema::hasColumn('soals', 'pertanyaan')) {
                $table->text('pertanyaan')->nullable();
            }

            if (! Schema::hasColumn('soals', 'opsi_a')) {
                $table->string('opsi_a')->nullable();
            }

            if (! Schema::hasColumn('soals', 'opsi_b')) {
                $table->string('opsi_b')->nullable();
            }

            if (! Schema::hasColumn('soals', 'opsi_c')) {
                $table->string('opsi_c')->nullable();
            }

            if (! Schema::hasColumn('soals', 'opsi_d')) {
                $table->string('opsi_d')->nullable();
            }

            if (! Schema::hasColumn('soals', 'kunci_jawaban')) {
                $table->char('kunci_jawaban', 1)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('soals', function (Blueprint $table) {
            $columns = [
                'kategori',
                'pertanyaan',
                'opsi_a',
                'opsi_b',
                'opsi_c',
                'opsi_d',
                'kunci_jawaban',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('soals', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
