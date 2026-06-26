<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('sensors', function (Blueprint $table) {
            // Tambah kolom is_active kalau belum ada
            if (!Schema::hasColumn('sensors', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('nilai_sensor');
            }

            // Tambah kolom last_reading_at kalau belum ada
            if (!Schema::hasColumn('sensors', 'last_reading_at')) {
                $table->timestamp('last_reading_at')->nullable()->after('is_active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sensors', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'last_reading_at']);
        });
    }
};

