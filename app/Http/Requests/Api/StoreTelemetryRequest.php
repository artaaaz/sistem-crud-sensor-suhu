<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreTelemetryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Allow all IoT devices (add token auth later if needed)
    }

    public function rules(): array
    {
        return [
            'serial' => 'required|string|exists:devices,serial_number',
            'sensors' => 'required|array',
            'sensors.*.name' => 'required|string|max:255',
            'sensors.*.type' => 'required|string|in:temperature,humidity,pressure,light,actuator',
            'sensors.*.value' => 'required|numeric',
            'sensors.*.unit' => 'nullable|string|max:20',
            'sensors.*.timestamp' => 'nullable|integer', // Unix timestamp from device
            'metadata' => 'nullable|array',
        ];
    }

    public function messages(): array
    {
        return [
            'serial.exists' => 'Device not registered. Please register first.',
            'sensors.*.type.in' => 'Invalid sensor type.',
        ];
    }
}
