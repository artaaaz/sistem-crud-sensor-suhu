<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class SensorCollection extends ResourceCollection
{
    public $collects = SensorResource::class;

    public function toArray(Request $request): array
    {
        return [
            'status' => 'success',
            'code' => 200,
            'message' => 'Data retrieved successfully',
            'data' => $this->collection,
            'meta' => [
                'total' => $this->collection->count(),
                'current_page' => $this->resource->currentPage() ?? 1,
                'per_page' => $this->resource->perPage() ?? 15,
            ],
        ];
    }
}
