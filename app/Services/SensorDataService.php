<?php

namespace App\Services;

use App\Models\Device;
use App\Models\Sensor;
use App\Models\SensorLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SensorDataService
{
    public function processTelemetry(
        string $serial,
        array $sensors,
        array $metadata = []
    ): array {
        return DB::transaction(function () use ($serial, $sensors, $metadata) {
            $result = ['processed' => 0, 'errors' => []];

            // 1. Update device status
            $device = Device::where('serial_number', $serial)->first();
            if (!$device) {
                return ['processed' => 0, 'errors' => ['Device not found']];
            }

            $device->update([
                'status' => 'online',
                'last_seen' => now(),
                'metadata' => array_merge($device->metadata ?? [], $metadata),
            ]);

            // 2. Process each sensor reading
            foreach ($sensors as $sensorData) {
                try {
                    // Find or create sensor
                    $sensor = Sensor::firstOrCreate(
                        [
                            'device_id' => $device->id,
                            'nama_sensor' => $sensorData['name'],
                            'type' => $sensorData['type'],
                        ],
                        [
                            'unit' => $sensorData['unit'] ?? null,
                            'is_active' => true,
                        ]
                    );

                    // Update current value
                    $sensor->update([
                        'value' => $sensorData['value'],
                        'unit' => $sensorData['unit'] ?? $sensor->unit,
                        'last_reading_at' => now(),
                        'metadata' => $sensorData['metadata'] ?? null,
                    ]);

                    // Log historical data
                    SensorLog::create([
                        'sensor_id' => $sensor->id,
                        'value' => $sensorData['value'],
                        'unit' => $sensorData['unit'] ?? null,
                        'recorded_at' => $sensorData['timestamp']
                            ? now()->createFromTimestamp($sensorData['timestamp'])
                            : now(),
                        'metadata' => $sensorData['metadata'] ?? null,
                    ]);

                    $result['processed']++;
                } catch (\Exception $e) {
                    Log::warning("Failed to process sensor {$sensorData['name']}: {$e->getMessage()}");
                    $result['errors'][] = "Sensor {$sensorData['name']}: {$e->getMessage()}";
                }
            }

            return $result;
        });
    }

    public function markDeviceOffline(string $serial, int $timeoutMinutes = 10): void
    {
        Device::where('serial_number', $serial)
            ->where('last_seen', '<', now()->subMinutes($timeoutMinutes))
            ->update(['status' => 'offline']);
    }
}
