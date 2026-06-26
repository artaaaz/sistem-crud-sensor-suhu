<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    // ESP32: Get pending commands
    public function getCommands(string $serial): JsonResponse
    {
        $device = Device::where('serial_number', $serial)->first();

        if (!$device) {
            return response()->json(['error' => 'Device not found'], 404);
        }

        // Update last seen
        $device->update(['last_seen' => now()]);

        // Return commands (example: empty array for now)
        return response()->json([
            'device' => $device->serial_number,
            'commands' => [] // Add command queue logic here later
        ]);
    }

    // ESP32: Send heartbeat
    public function heartbeat(Request $request, string $serial): JsonResponse
    {
        $device = Device::where('serial_number', $serial)->first();

        if ($device) {
            $device->update([
                'status' => 'online',
                'last_seen' => now(),
            ]);

            return response()->json(['success' => true, 'status' => 'online']);
        }

        return response()->json(['error' => 'Device not found'], 404);
    }

    // API Resource methods (for web/mobile apps)
    public function index()
    {
        return Device::with('sensors')->paginate(15);
    }

    public function show(Device $device)
    {
        return $device->load('sensors');
    }

    // Add store/update/destroy as needed
}
