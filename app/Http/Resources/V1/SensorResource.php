<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SensorResource extends JsonResource
{
    // ✅ Standardize JSON response format
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama_sensor' => $this->nama_sensor,
            'lokasi' => $this->lokasi,
            'nilai_sensor' => $this->nilai_sensor !== null ? (float) $this->nilai_sensor : null,
            'unit' => $this->unit,
            'status' => $this->status,
            'last_seen' => $this->last_seen?->toISOString(),
            'is_active' => (bool) $this->is_active,
            'device' => $this->whenLoaded('device', function () {
                return [
                    'id' => $this->device->id,
                    'serial_number' => $this->device->serial_number,
                    'name' => $this->device->name,
                ];
            }),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }

    // ✅ Custom response wrapper (optional tapi recommended)
    public function toResponse($request)
    {
        return response()->json([
            'status' => 'success',
            'code' => 200,
            'message' => 'Data retrieved successfully',
            'data' => $this->toArray($request),
        ], 200);
    }
}
