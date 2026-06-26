<?php

namespace App\Http\Controllers\Api\V1; 

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreSensorRequest;
use App\Http\Requests\Api\V1\UpdateSensorRequest;
use App\Http\Resources\V1\SensorResource;
use App\Http\Resources\V1\SensorCollection;
use App\Models\Sensor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SensorController extends Controller
{
    // ===== CRUD METHODS =====

    // GET all sensors
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);

        $query = Sensor::query();

        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_sensor', 'LIKE', "%{$request->search}%")
                    ->orWhere('lokasi', 'LIKE', "%{$request->search}%");
            });
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('is_active')) {
            $query->where('is_active', filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN));
        }

        $sensors = $query->with('device')->paginate($perPage);

        return (new SensorCollection($sensors))->response();
    }

    // GET single sensor
    public function show(int $id): JsonResponse
    {
        $sensor = Sensor::with('device')->findOrFail($id);
        return (new SensorResource($sensor))->response();
    }

    // POST create sensor
    public function store(StoreSensorRequest $request): JsonResponse
    {
        try {
            $sensor = Sensor::create($request->validated());

            return response()->json([
                'status' => 'success',
                'code' => 201,
                'message' => 'Sensor berhasil dibuat',
                'data' => new SensorResource($sensor),
            ], 201);
        } catch (\Exception $e) {
            Log::error('Sensor creation failed: ' . $e->getMessage());

            return response()->json([
                'status' => 'failed',
                'code' => 500,
                'message' => 'Gagal membuat sensor',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    // PUT update sensor
    public function update(UpdateSensorRequest $request, int $id): JsonResponse
    {
        try {
            $sensor = Sensor::findOrFail($id);
            $sensor->update($request->validated());

            return response()->json([
                'status' => 'success',
                'code' => 200,
                'message' => 'Sensor berhasil diupdate',
                'data' => new SensorResource($sensor),
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status' => 'failed',
                'code' => 404,
                'message' => 'Sensor tidak ditemukan',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Sensor update failed: ' . $e->getMessage());

            return response()->json([
                'status' => 'failed',
                'code' => 500,
                'message' => 'Gagal mengupdate sensor',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    // DELETE sensor
    public function destroy(int $id): JsonResponse
    {
        try {
            $sensor = Sensor::findOrFail($id);
            $sensor->delete();

            return response()->json([
                'status' => 'success',
                'code' => 200,
                'message' => 'Sensor berhasil dihapus',
                'data' => null,
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status' => 'failed',
                'code' => 404,
                'message' => 'Sensor tidak ditemukan',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Sensor deletion failed: ' . $e->getMessage());

            return response()->json([
                'status' => 'failed',
                'code' => 500,
                'message' => 'Gagal menghapus sensor',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    // ===== ESP32 SPECIAL ENDPOINTS =====

    // ✅ Endpoint khusus ESP32: Kirim telemetry data
    public function telemetry(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'serial' => 'required|string|exists:devices,serial_number',
            'sensor_name' => 'required|string',
            'value' => 'required|numeric',
            'unit' => 'nullable|string|max:20',
            'timestamp' => 'nullable|integer',
        ]);

        try {
            // Find device by serial
            $device = \App\Models\Device::where('serial_number', $validated['serial'])->firstOrFail();

            // Find or create sensor
            $sensor = \App\Models\Sensor::firstOrCreate(
                [
                    'device_id' => $device->id,
                    'nama_sensor' => $validated['sensor_name'],
                ],
                [
                    'lokasi' => $device->location ?? null,
                    'is_active' => true,
                ]
            );

            // Update sensor value & status
            $sensor->update([
                'nilai_sensor' => $validated['value'],
                'unit' => $validated['unit'] ?? $sensor->unit,
                'status' => 'online',
                'last_seen' => now(),
            ]);

            // Save to sensor_logs
            \App\Models\SensorLog::create([
                'sensor_id' => $sensor->id,
                'nilai_sensor' => $validated['value'],
                'unit' => $validated['unit'] ?? null,
                'recorded_at' => $validated['timestamp']
                    ? now()->createFromTimestamp($validated['timestamp'])
                    : now(),
            ]);

            return response()->json([
                'status' => 'success',
                'code' => 200,
                'message' => 'Telemetry received',
                'data' => [
                    'sensor_id' => $sensor->id,
                    'recorded_at' => now()->toISOString(),
                ],
            ], 200);
        } catch (\Exception $e) {
            Log::error('Telemetry processing failed: ' . $e->getMessage());

            return response()->json([
                'status' => 'failed',
                'code' => 500,
                'message' => 'Failed to process telemetry',
            ], 500);
        }
    }

    // ✅ Endpoint khusus ESP32: Heartbeat untuk update status
    public function heartbeat(Request $request, string $serial): JsonResponse
    {
        $device = \App\Models\Device::where('serial_number', $serial)->first();

        if (!$device) {
            return response()->json([
                'status' => 'failed',
                'code' => 404,
                'message' => 'Device not found',
            ], 404);
        }

        $device->update([
            'status' => 'online',
            'last_seen' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'message' => 'Heartbeat received',
            'data' => [
                'device' => $device->serial_number,
                'status' => 'online',
                'last_seen' => now()->toISOString(),
            ],
        ], 200);
    }
}
