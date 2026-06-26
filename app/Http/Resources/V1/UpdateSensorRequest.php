<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSensorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_sensor' => ['sometimes', 'string', 'min:2', 'max:255'],
            'lokasi' => ['nullable', 'string', 'max:100'],
            'nilai_sensor' => ['nullable', 'numeric'],
            'unit' => ['nullable', 'string', 'max:20'],
            'status' => ['nullable', 'in:online,offline'],
            'device_id' => ['nullable', 'exists:devices,id'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_sensor.min' => 'Nama sensor minimal 2 karakter',
            'nilai_sensor.numeric' => 'Nilai sensor harus berupa angka',
            'status.in' => 'Status hanya boleh online atau offline',
        ];
    }
}
