<?php

namespace App\Services;

use App\Repositories\SensorRepository;
use App\Repositories\SensorLogRepository;
use Illuminate\Support\Facades\DB;

class TelemetryService
{
    public function __construct(
        protected SensorRepository $sensorRepo,
        protected SensorLogRepository $logRepo
    ) {}

    public function processTelemetry(array $payload): array
    {
        return DB::transaction(function () use ($payload) {
            // 1. Update/Create Sensor (pakai updateOrCreate bawaan Eloquent)
            $sensor = $this->sensorRepo->updateOrCreateSensor($payload);

            // 2. Simpan Histori
            $this->logRepo->createLog($sensor->id, $payload['nilai_sensor']);

            return [
                'success' => true,
                'message' => 'Telemetry received',
                'sensor_id' => $sensor->id
            ];
        });
    }
}
