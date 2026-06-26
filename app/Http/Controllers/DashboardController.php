<?php

namespace App\Http\Controllers;

use App\Models\Sensor;
use App\Models\SensorLog;
use App\Models\Device;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the dashboard view.
     */
    public function index()
    {
        $stats = [
            'total' => Sensor::count(),
            'online' => Sensor::where('status', 'online')->count(),
            'offline' => Sensor::where('status', 'offline')->count(),
            'avg_value' => Sensor::whereNotNull('nilai_sensor')
                ->where('nilai_sensor', '>', 0)
                ->avg('nilai_sensor') ?: 0,
        ];

        $chartData = SensorLog::with('sensor')
            ->whereNotNull('nilai_sensor')
            ->latest()
            ->limit(20)
            ->get()
            ->map(function ($log) {
                return [
                    'time' => $log->recorded_at->format('H:i:s'),
                    'value' => (float) $log->nilai_sensor,
                    'sensor' => $log->sensor?->nama_sensor ?? 'Unknown',
                ];
            });

        return view('dashboard', compact('stats', 'chartData'));
    }

    public function apiStats()
    {
        $stats = [
            'total' => Sensor::count(),
            'online' => Sensor::where('status', 'online')->count(),
            'offline' => Sensor::where('status', 'offline')->count(),
            'avg_value' => Sensor::whereNotNull('nilai_sensor')
                ->where('nilai_sensor', '>', 0)
                ->avg('nilai_sensor') ?: 0,
        ];

        $chartData = SensorLog::with('sensor')
            ->whereNotNull('nilai_sensor')
            ->latest()
            ->limit(20)
            ->get()
            ->map(function ($log) {
                return [
                    'time' => $log->recorded_at->format('H:i:s'),
                    'value' => (float) $log->nilai_sensor,
                    'sensor' => $log->sensor?->nama_sensor ?? 'Unknown',
                ];
            });

        return response()->json([
            'stats' => $stats,
            'chart_data' => $chartData,
        ], 200);
    }

    public function showDevice(Device $device)
    {
        $device->load(['sensors' => fn($q) => $q->where('is_active', true)]);
        return view('dashboard', compact('device'));
    }
}
