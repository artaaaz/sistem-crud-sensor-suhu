<?php

namespace Database\Factories;

use App\Models\Device;
use App\Models\Sensor;
use Illuminate\Database\Eloquent\Factories\Factory;

class SensorFactory extends Factory
{
    protected $model = Sensor::class;

    public function definition(): array
    {
        return [
            'device_id' => Device::factory(),
            'nama_sensor' => fake()->randomElement([
                'Suhu',
                'Kelembapan',
                'Tekanan',
                'Cahaya',
                'Gas'
            ]),
            'lokasi' => fake()->randomElement([
                'Ruang Server',
                'Ruang Kontrol',
                'Outdoor',
                'Gudang'
            ]),
            'nilai_sensor' => fake()->randomFloat(2, 0, 100),
            'status' => fake()->randomElement(['online', 'offline']),
            'last_seen' => fake()->dateTimeBetween('-1 hour', 'now'),
            'is_active' => true,
        ];
    }

    // State: online sensor
    public function online(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'online',
            'last_seen' => now(),
        ]);
    }

    // State: offline sensor
    public function offline(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'offline',
            'last_seen' => now()->subHours(2),
        ]);
    }

    // State: specific type
    public function temperature(): static
    {
        return $this->state(fn(array $attributes) => [
            'nama_sensor' => 'Suhu',
            'nilai_sensor' => fake()->randomFloat(2, 20, 40),
        ]);
    }
}
