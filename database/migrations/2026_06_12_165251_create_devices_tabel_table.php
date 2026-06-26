<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->string('serial_number')->unique(); // MAC Address / UUID ESP32
            $table->string('name')->nullable(); // Friendly name: "ESP32-RuangA"
            $table->string('location')->nullable(); // Lokasi device
            $table->enum('connection_type', ['mqtt', 'http', 'websocket'])->default('http');
            $table->enum('status', ['online', 'offline', 'error'])->default('offline');
            $table->timestamp('last_seen')->nullable(); // Terakhir kirim data
            $table->json('metadata')->nullable(); // {firmware: "1.0", ip: "192.168.1.10"}
            $table->softDeletes(); // Untuk soft delete
            $table->timestamps();

            // Index untuk query cepat
            $table->index(['status', 'last_seen']);
            $table->index('serial_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
