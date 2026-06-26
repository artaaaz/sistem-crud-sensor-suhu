<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('sensors', function (Blueprint $table) {
            // 1. Tambah device_id (foreign key ke devices table)
            if (!Schema::hasColumn('sensors', 'device_id')) {
                $table->foreignId('device_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('devices')
                    ->onDelete('cascade');
            }

            // 2. Rename 'data' → 'nilai_sensor' (lebih deskriptif)
            if (Schema::hasColumn('sensors', 'data') && !Schema::hasColumn('sensors', 'nilai_sensor')) {
                $table->renameColumn('data', 'nilai_sensor');
            }

            // 3. Tambah kolom 'lokasi'
            if (!Schema::hasColumn('sensors', 'lokasi')) {
                $table->string('lokasi', 100)->nullable()->after('nama_sensor');
            }

            // 4. Update 'nilai_sensor' jadi numeric
            if (Schema::hasColumn('sensors', 'nilai_sensor')) {
                $table->decimal('nilai_sensor', 10, 2)->nullable()->change();
            }

            // 5. Tambah kolom 'status' (online/offline)
            if (!Schema::hasColumn('sensors', 'status')) {
                $table->enum('status', ['online', 'offline'])
                    ->default('offline')
                    ->after('nilai_sensor');
            }

            // 6. Tambah kolom 'last_seen'
            if (!Schema::hasColumn('sensors', 'last_seen')) {
                $table->timestamp('last_seen')->nullable()->after('status');
            }

            // 7. Tambah index untuk query cepat
            $table->index(['device_id', 'status']);
            $table->index('last_seen');
        });
    }

    public function down(): void
    {
        Schema::table('sensors', function (Blueprint $table) {
            $table->dropForeign(['device_id']);
            $table->dropColumn(['device_id', 'lokasi', 'status', 'last_seen']);

            // Rollback rename jika perlu
            if (Schema::hasColumn('sensors', 'nilai_sensor')) {
                $table->renameColumn('nilai_sensor', 'data');
            }
        });
    }
};
