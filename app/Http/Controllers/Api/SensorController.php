<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sensor;
use Illuminate\Http\Request;

class SensorController extends Controller
{
    public function index(Request $request)
    {
        $query = Sensor::with('device');

        // Filter by type
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        // Filter by device
        if ($request->has('device_id')) {
            $query->where('device_id', $request->device_id);
        }

        // Search
        if ($request->has('search')) {
            $query->where('nama_sensor', 'LIKE', "%{$request->search}%");
        }

        return $query->paginate(15);
    }

    public function show(Sensor $sensor)
    {
        return $sensor->load(['device', 'recentLogs']);
    }

    // Add store/update/destroy as needed
}
