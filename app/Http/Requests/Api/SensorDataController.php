<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreTelemetryRequest;
use App\Models\Device;
use App\Models\Sensor;
use App\Models\SensorLog;
use App\Services\SensorDataService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class SensorDataController extends Controller
{
    public function __construct(
        protected SensorDataService $sensorDataService
    ) {}

    public function store(StoreTelemetryRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();

            // Process via Service Layer (clean controller)
            $result = $this->sensorDataService->processTelemetry(
                serial: $data['serial'],
                sensors: $data['sensors'],
                metadata: $data['metadata'] ?? []
            );

            return response()->json([
                'success' => true,
                'message' => 'Data received',
                'processed' => $result['processed'],
                'errors' => $result['errors'] ?? []
            ], 200);
        } catch (\Exception $e) {
            Log::error('Telemetry processing failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Internal server error'
            ], 500);
        }
    }
}
