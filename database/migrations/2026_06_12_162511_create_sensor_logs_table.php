<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sensor_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sensor_id')
                ->constrained('sensors')
                ->onDelete('cascade');
            $table->decimal('nilai_sensor', 10, 2); // Nilai yang dicatat
            $table->string('unit', 20)->nullable(); // Unit: °C, %, lux, dll
            $table->timestamp('recorded_at'); // Waktu pembacaan dari device
            $table->json('metadata')->nullable(); // Extra data: {battery: 85}
            $table->timestamps();

            // Composite index untuk query time-series
            $table->index(['sensor_id', 'recorded_at']);
            $table->index('recorded_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sensor_logs');
    }
};
