<?php

namespace Database\Seeders;

use App\Models\Device;
use App\Models\Sensor;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🌱 Starting database seeding...');

        // Create 3 devices (tanpa factory kalau factory belum ready)
        $devices = [
            [
                'serial_number' => 'ESP32-001',
                'name' => 'ESP32-RuangServer',
                'location' => 'Ruang Server',
                'connection_type' => 'http',
                'status' => 'online',
                'last_seen' => now(),
                'metadata' => ['firmware' => '1.0.0', 'ip' => '192.168.1.10'],
            ],
            [
                'serial_number' => 'ESP32-002',
                'name' => 'ESP32-Gudang',
                'location' => 'Gudang A',
                'connection_type' => 'http',
                'status' => 'offline',
                'last_seen' => now()->subHours(2),
                'metadata' => ['firmware' => '1.0.0', 'ip' => '192.168.1.11'],
            ],
            [
                'serial_number' => 'ESP32-003',
                'name' => 'ESP32-Outdoor',
                'location' => 'Outdoor',
                'connection_type' => 'mqtt',
                'status' => 'online',
                'last_seen' => now(),
                'metadata' => ['firmware' => '1.0.1', 'ip' => '192.168.1.12'],
            ],
        ];

        foreach ($devices as $deviceData) {
            $device = Device::create($deviceData);
            $this->command->info("✅ Created device: {$device->name}");

            // Create sensors for this device
            $sensors = [
                [
                    'nama_sensor' => 'Suhu',
                    'lokasi' => $device->location,
                    'nilai_sensor' => 28.5,
                    'status' => 'online',
                    'last_seen' => now(),
                    'is_active' => true,
                ],
                [
                    'nama_sensor' => 'Kelembapan',
                    'lokasi' => $device->location,
                    'nilai_sensor' => 65.2,
                    'status' => 'online',
                    'last_seen' => now(),
                    'is_active' => true,
                ],
            ];

            foreach ($sensors as $sensorData) {
                $sensor = $device->sensors()->create($sensorData);
                $this->command->info("   └─ Created sensor: {$sensor->nama_sensor}");

                // Create 5 historical logs
                for ($i = 0; $i < 5; $i++) {
                    \App\Models\SensorLog::create([
                        'sensor_id' => $sensor->id,
                        'nilai_sensor' => $sensorData['nilai_sensor'] + rand(-2, 2),
                        'unit' => $sensorData['nama_sensor'] === 'Suhu' ? '°C' : '%',
                        'recorded_at' => now()->subMinutes(rand(5, 120)),
                    ]);
                }
            }
        }

        $this->command->info('🎉 Database seeding completed!');
    }
}
