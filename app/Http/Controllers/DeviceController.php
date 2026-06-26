<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\Sensor;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $devices = Device::with('sensors')->latest()->paginate(10);
        $stats = [
            'total' => Device::count(),
            'online' => Device::where('status', 'online')->count(),
            'offline' => Device::where('status', 'offline')->count(),
        ];

        return view('devices.index', compact('devices', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('devices.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'serial_number' => 'required|string|unique:devices,serial_number',
            'connection_type' => 'required|in:mqtt,http,websocket',
            'mqtt_topic' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        Device::create($validated);

        return redirect()->route('devices.index')
            ->with('success', 'Device berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Device $device)
    {
        $device->load(['sensors' => function ($query) {
            $query->latest()->limit(10);
        }]);

        return view('devices.show', compact('device'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Device $device)
    {
        return view('devices.edit', compact('device'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Device $device)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'serial_number' => 'required|string|unique:devices,serial_number,' . $device->id,
            'connection_type' => 'required|in:mqtt,http,websocket',
            'mqtt_topic' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:online,offline',
        ]);

        $device->update($validated);

        return redirect()->route('devices.index')
            ->with('success', 'Device berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Device $device)
    {
        $device->delete();

        return redirect()->route('devices.index')
            ->with('success', 'Device berhasil dihapus!');
    }
}
