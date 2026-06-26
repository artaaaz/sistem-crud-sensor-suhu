<?php

namespace Database\Factories;

use App\Models\Device;
use Illuminate\Database\Eloquent\Factories\Factory;

class DeviceFactory extends Factory
{
    protected $model = Device::class;

    public function definition(): array
    {
        return [
            'serial_number' => 'ESP32-' . fake()->unique()->numerify('####'),
            'name' => fake()->randomElement([
                'ESP32-RuangServer',
                'ESP32-Gudang',
                'ESP32-Outdoor',
                'ESP32-Kontrol'
            ]),
            'location' => fake()->randomElement([
                'Ruang Server',
                'Gudang A',
                'Outdoor',
                'Ruang Kontrol'
            ]),
            'connection_type' => fake()->randomElement(['http', 'mqtt']),
            'status' => fake()->randomElement(['online', 'offline']),
            'last_seen' => fake()->dateTimeBetween('-2 hours', 'now'),
            'metadata' => [
                'firmware' => '1.0.' . fake()->numberBetween(0, 9),
                'ip_address' => fake()->ipv4,
            ],
        ];
    }

    // State: online device
    public function online(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'online',
            'last_seen' => now(),
        ]);
    }

    // State: offline device
    public function offline(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'offline',
            'last_seen' => now()->subHours(2),
        ]);
    }
}
