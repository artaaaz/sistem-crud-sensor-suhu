<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServoStatus extends Model
{
    use HasFactory;

    protected $table = 'servo_statuses'; // Pastikan nama tabel sesuai

    protected $fillable = [
        'device_id',
        'angle',
        'topic',
    ];

    protected $casts = [
        'angle' => 'integer',
        'created_at' => 'datetime',
    ];

    /**
     * Relasi ke Device.
     */
    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }
}
