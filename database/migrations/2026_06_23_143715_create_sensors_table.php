<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sensors', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sensor');
            $table->decimal('nilai_sensor', 8, 2)->default(0);
            $table->string('unit')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('mqtt_topic')->nullable();
            $table->enum('status', ['online', 'offline'])->default('offline');
            $table->foreignId('device_id')->nullable()->constrained('devices')->nullOnDelete();
            $table->timestamp('last_seen')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sensors');
    }
};
