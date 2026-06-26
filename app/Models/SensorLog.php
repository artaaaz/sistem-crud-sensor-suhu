<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

/**
 * @property int $id
 * @property int $sensor_id
 * @property float $nilai_sensor
 * @property string|null $unit
 * @property \Illuminate\Support\Carbon $recorded_at
 * @property array|null $metadata
 * @property-read \App\Models\Sensor $sensor
 */
class SensorLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'sensor_id',
        'nilai_sensor',
        'unit',
        'recorded_at',
        'metadata',
    ];

    protected $casts = [
        'nilai_sensor' => 'decimal:2',
        'recorded_at' => 'datetime',
        'metadata' => 'array',
    ];

    // Disable updated_at if not needed
    public const UPDATED_AT = null;

    // ===== RELATIONSHIPS =====
    public function sensor(): BelongsTo
    {
        return $this->belongsTo(Sensor::class);
    }

    // ===== SCOPES =====
    public function scopeBetween(Builder $query, Carbon $start, Carbon $end): Builder
    {
        return $query->whereBetween('recorded_at', [$start, $end]);
    }

    public function scopeLatestBySensor(Builder $query, int $sensorId, int $limit = 100): Builder
    {
        return $query->where('sensor_id', $sensorId)
            ->orderBy('recorded_at', 'desc')
            ->limit($limit);
    }

    public function scopeByPeriod(Builder $query, string $period): Builder
    {
        return match ($period) {
            'hourly' => $query->where('recorded_at', '>=', now()->subHour()),
            'daily' => $query->whereDate('recorded_at', today()),
            'weekly' => $query->whereBetween('recorded_at', [now()->startOfWeek(), now()->endOfWeek()]),
            'monthly' => $query->whereMonth('recorded_at', now()->month)
                ->whereYear('recorded_at', now()->year),
            default => $query,
        };
    }
}
