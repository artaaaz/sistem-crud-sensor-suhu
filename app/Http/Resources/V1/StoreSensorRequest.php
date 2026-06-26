<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreSensorRequest extends FormRequest
{
    public function authorize(): bool
    {
        // ✅ Allow all for now (add Sanctum auth later)
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_sensor' => ['required', 'string', 'min:2', 'max:255'],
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
            'nama_sensor.required' => 'Nama sensor wajib diisi',
            'nama_sensor.min' => 'Nama sensor minimal 2 karakter',
            'nama_sensor.max' => 'Nama sensor maksimal 255 karakter',
            'nilai_sensor.numeric' => 'Nilai sensor harus berupa angka',
            'status.in' => 'Status hanya boleh online atau offline',
            'device_id.exists' => 'Device tidak ditemukan',
        ];
    }
}
