<?php

namespace App\Repositories;

use App\Models\SensorLog;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class SensorLogRepository
{
    public function getBySensorId(int $sensorId, string $period = 'daily'): Collection
    {
        $query = SensorLog::where('sensor_id', $sensorId);

        return match ($period) {
            'today' => $query->whereDate('created_at', today())->orderBy('created_at')->get(),
            '7days' => $query->where('created_at', '>=', now()->subDays(7))->orderBy('created_at')->get(),
            '30days' => $query->where('created_at', '>=', now()->subDays(30))->orderBy('created_at')->get(),
            default => $query->latest()->take(100)->get(),
        };
    }

    // ✅ TAMBAHKAN METHOD INI (yang dipanggil TelemetryService)
    public function createLog(int $sensorId, float $nilaiSensor): SensorLog
    {
        return SensorLog::create([
            'sensor_id' => $sensorId,
            'nilai_sensor' => $nilaiSensor,
        ]);
    }
}
