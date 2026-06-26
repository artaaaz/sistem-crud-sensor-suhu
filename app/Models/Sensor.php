<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

/**
 * @property int $id
 * @property int|null $device_id
 * @property string $nama_sensor
 * @property string|null $lokasi
 * @property float|null $nilai_sensor
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $last_seen
 * @property bool $is_active
 * @property-read \App\Models\Device|null $device
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SensorLog> $logs
 */
class Sensor extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'nama_sensor',
        'type',          
        'lokasi',
        'nilai_sensor',
        'status',
        'last_seen',
        'is_active',
        'last_reading_at',
        'metadata',
    ];

    // Tambah di $casts kalau perlu
    protected $casts = [
        'nilai_sensor' => 'decimal:2',
        'is_active' => 'boolean',
        'last_seen' => 'datetime',
        'last_reading_at' => 'datetime',
        'metadata' => 'array',
    ];

    // ===== RELATIONSHIPS =====
    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(SensorLog::class)->orderBy('recorded_at', 'desc');
    }

    public function recentLogs(int $limit = 100): HasMany
    {
        return $this->logs()
            ->where('recorded_at', '>=', now()->subHours(24))
            ->limit($limit);
    }

    // ===== SCOPES =====
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOnline(Builder $query): Builder
    {
        return $query->where('status', 'online');
    }

    public function scopeByLocation(Builder $query, string $location): Builder
    {
        return $query->where('lokasi', $location);
    }

    public function scopeSearch(Builder $query, string $search): Builder
    {
        return $query->where(function (Builder $q) use ($search) {
            $q->where('nama_sensor', 'LIKE', "%{$search}%")
                ->orWhere('lokasi', 'LIKE', "%{$search}%");
        });
    }

    // ===== HELPERS =====
    public function getFormattedValue(): string
    {
        $value = $this->nilai_sensor ?? 0;
        return number_format((float) $value, 2);
    }

    public function isStale(int $minutes = 5): bool
    {
        return $this->last_seen?->lt(now()->subMinutes($minutes)) ?? true;
    }

    public function markOnline(): void
    {
        $this->update([
            'status' => 'online',
            'last_seen' => now(),
        ]);
    }

    public function markOffline(): void
    {
        $this->update(['status' => 'offline']);
    }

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
