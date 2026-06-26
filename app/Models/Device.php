<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

/**
 * @property int $id
 * @property string $serial_number
 * @property string|null $name
 * @property string|null $location
 * @property string $connection_type
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $last_seen
 * @property array|null $metadata
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Sensor> $sensors
 */
class Device extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'serial_number',
        'name',
        'location',
        'connection_type',
        'status',
        'last_seen',
        'metadata',
    ];

    protected $casts = [
        'last_seen' => 'datetime',
        'metadata' => 'array',
    ];

    // ===== RELATIONSHIPS =====
    public function sensors(): HasMany
    {
        return $this->hasMany(Sensor::class);
    }

    public function activeSensors(): HasMany
    {
        return $this->hasMany(Sensor::class)->where('is_active', true);
    }

    // ===== SCOPES =====
    public function scopeOnline(Builder $query): Builder
    {
        return $query->where('status', 'online');
    }

    public function scopeOffline(Builder $query): Builder
    {
        return $query->where('status', 'offline');
    }

    public function scopeWithRecentActivity(Builder $query, int $minutes = 10): Builder
    {
        return $query->where('last_seen', '>=', now()->subMinutes($minutes));
    }

    // ===== HELPERS =====
    public function isOnline(): bool
    {
        return $this->status === 'online';
    }

    public function getLastSeenHuman(): string
    {
        return $this->last_seen?->diffForHumans() ?? 'Never';
    }

    public function isStale(int $minutes = 10): bool
    {
        return $this->last_seen?->lt(now()->subMinutes($minutes)) ?? true;
    }
}
