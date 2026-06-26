<?php

namespace App\Services;

use App\Repositories\SensorRepository;
use App\Repositories\SensorLogRepository;
use Illuminate\Support\Facades\Cache;

class SensorService
{
    public function __construct(
        protected SensorRepository $sensorRepo,
        protected SensorLogRepository $logRepo
    ) {}

    // Dashboard
    public function getDashboardData(): array
    {
        return Cache::remember('iot.dashboard.stats', 60, function () {
            return [
                'total' => \App\Models\Sensor::count(),
                'online' => \App\Models\Sensor::where('status', 'online')->count(),
                'offline' => \App\Models\Sensor::where('status', 'offline')->count(),
                'avg_value' => \App\Models\Sensor::avg('nilai_sensor') ?? 0,
                'last_updated' => \App\Models\Sensor::latest('updated_at')->value('updated_at')?->diffForHumans() ?? 'Never',
            ];
        });
    }

    // List & Filter
    public function getSensorsList(array $filters): mixed
    {
        return $this->sensorRepo->getPaginated(15, $filters);
    }

    // Detail
    public function getSensorDetail(int $id): mixed
    {
        return $this->sensorRepo->findById($id);
    }

    // ✅ TAMBAHKAN INI (Biar controller gak error)
    public function createSensor(array $data): mixed
    {
        return $this->sensorRepo->create($data);
    }

    public function updateSensor(int $id, array $data): bool
    {
        return $this->sensorRepo->update($id, $data);
    }

    public function deleteSensor(int $id): bool
    {
        return $this->sensorRepo->delete($id);
    }

    // Chart Data
    public function getChartData(int $sensorId, string $period = 'today'): array
    {
        $logs = $this->logRepo->getBySensorId($sensorId, $period);
        return [
            'labels' => $logs->pluck('created_at')->map(fn($d) => $d->format('H:i'))->toArray(),
            'values' => $logs->pluck('nilai_sensor')->map(fn($v) => (float) $v)->toArray(),
        ];
    }
}
