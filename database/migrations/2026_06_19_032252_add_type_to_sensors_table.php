<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('sensors', function (Blueprint $table) {
            // Tambah kolom type kalau belum ada
            if (!Schema::hasColumn('sensors', 'type')) {
                $table->string('type', 50)->nullable()->after('nama_sensor');
                // Tambah index biar query orderBy lebih cepat
                $table->index('type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sensors', function (Blueprint $table) {
            $table->dropIndex(['type']);
            $table->dropColumn('type');
        });
    }
};
