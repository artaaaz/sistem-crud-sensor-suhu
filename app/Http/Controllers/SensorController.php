<?php

namespace App\Http\Controllers;

use App\Models\Sensor;
use App\Models\Device;
use Illuminate\Http\Request;

class SensorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sensors = Sensor::with('device')
            ->latest()
            ->paginate(10);

        $totalSensors = Sensor::count();
        $lastSensor = Sensor::latest()->first();

        return view('sensors.index', compact('sensors', 'totalSensors', 'lastSensor'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $devices = Device::all();
        return view('sensors.create', compact('devices'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // ✅ VALIDASI KONSISTEN (SAMA KAYA UPDATE)
        $validated = $request->validate([
            'nama_sensor' => 'required|string|min:3|max:255',
            'nilai_sensor' => 'nullable|numeric',
            'unit' => 'nullable|string|max:50',
            'serial_number' => 'nullable|string|max:100',
            'mqtt_topic' => 'nullable|string|max:255',
            'device_id' => 'nullable|exists:devices,id',
            'status' => 'required|in:online,offline',
        ]);

        // Auto-set is_active & last_seen
        $validated['is_active'] = true;
        $validated['last_seen'] = now();
        $validated['nilai_sensor'] = $validated['nilai_sensor'] ?? 0;

        Sensor::create($validated);

        return redirect()->route('sensors.index')
            ->with('success', '✅ Sensor berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Sensor $sensor)
    {
        $sensor->load(['device', 'logs' => fn($q) => $q->latest()->limit(50)]);
        return view('sensors.show', compact('sensor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sensor $sensor)
    {
        $devices = Device::all();
        return view('sensors.edit', compact('sensor', 'devices'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sensor $sensor)
    {
        // ✅ VALIDASI KONSISTEN (SAMA KAYA STORE)
        $validated = $request->validate([
            'nama_sensor' => 'required|string|min:3|max:255',
            'nilai_sensor' => 'nullable|numeric',
            'unit' => 'nullable|string|max:50',
            'serial_number' => 'nullable|string|max:100',
            'mqtt_topic' => 'nullable|string|max:255',
            'device_id' => 'nullable|exists:devices,id',
            'status' => 'required|in:online,offline',
        ]);

        // Handle checkbox is_active
        $validated['is_active'] = $request->has('is_active');

        $sensor->update($validated);

        return redirect()->route('sensors.index')
            ->with('success', '✅ Sensor berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sensor $sensor)
    {
        $sensor->delete();

        return redirect()->route('sensors.index')
            ->with('success', '🗑️ Sensor berhasil dihapus!');
    }
}
