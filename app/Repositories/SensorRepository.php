<?php

namespace App\Repositories;

use App\Models\Sensor;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class SensorRepository
{
    public function getPaginated(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Sensor::query()->with('device');

        // Search
        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('nama_sensor', 'LIKE', "%{$filters['search']}%")
                    ->orWhere('lokasi', 'LIKE', "%{$filters['search']}%");
            });
        }

        // Filter Status
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Filter Lokasi
        if (!empty($filters['lokasi'])) {
            $query->where('lokasi', $filters['lokasi']);
        }

        // Sorting
        $sortField = $filters['sort_field'] ?? 'updated_at';
        $sortDir = $filters['sort_dir'] ?? 'desc';
        $query->orderBy($sortField, $sortDir);

        return $query->paginate($perPage);
    }

    public function getDashboardStats(): array
    {
        return [
            'total' => Sensor::count(),
            'online' => Sensor::where('status', 'online')->count(),
            'offline' => Sensor::where('status', 'offline')->count(),
            'avg_value' => Sensor::avg('nilai_sensor') ?? 0,
            'last_updated' => Sensor::latest('updated_at')->first(),
        ];
    }

    public function findById(int $id): ?Sensor
    {
        return Sensor::with(['device', 'logs' => fn($q) => $q->latest()->limit(50)])->find($id);
    }

    public function create(array $data): Sensor
    {
        return Sensor::create($data);
    }

    public function update(int $id, array $data): bool
    {
        return Sensor::where('id', $id)->update($data) > 0;
    }

    public function delete(int $id): bool
    {
        return Sensor::destroy($id) > 0;
    }

    // ✅ TAMBAHKAN METHOD INI (yang dipanggil TelemetryService)
    public function updateOrCreateSensor(array $payload): Sensor
    {
        return Sensor::updateOrCreate(
            [
                'device_id' => $payload['device_id'] ?? null,
                'nama_sensor' => $payload['nama_sensor'],
            ],
            [
                'nilai_sensor' => $payload['nilai_sensor'],
                'status' => 'online',
                'last_seen' => now(),
            ]
        );
    }
}
