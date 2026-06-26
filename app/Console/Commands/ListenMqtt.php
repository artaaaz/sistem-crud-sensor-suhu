<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;
use App\Models\Sensor;
use App\Models\SensorLog;
use App\Models\Device;
use Illuminate\Support\Facades\DB;

class ListenMqtt extends Command
{
    protected $signature = 'mqtt:listen {--topic=}';
    protected $description = 'Listen to MQTT messages and save to database';

    public function handle()
    {
        $this->info('📡 Starting MQTT Subscriber...');

        $host = config('mqtt.host', 'akhir.cloud.shiftr.io');
        $port = (int) config('mqtt.port', 1883);
        $clientId = config('mqtt.client_id', 'laravel-' . uniqid());
        $username = config('mqtt.username');
        $password = config('mqtt.password');

        try {
            $this->info("🔗 Connecting to {$host}:{$port}...");

            $mqtt = new MqttClient($host, $port, $clientId);

            $settings = (new ConnectionSettings())
                ->setUsername($username)
                ->setPassword($password)
                ->setKeepAliveInterval(60);

            $mqtt->connect($settings, true);
            $this->info('✅ Connected to MQTT broker!');

            // Subscribe to topics
            $mqtt->subscribe('iot/sensor/suhu', function ($topic, $message) {
                $this->processTemperature($message);
            }, 0);

            $mqtt->subscribe('iot/sensor/kelembapan', function ($topic, $message) {
                $this->processHumidity($message);
            }, 0);

            $mqtt->subscribe('iot/device/status', function ($topic, $message) {
                $this->processDeviceStatus($message);
            }, 0);

            $this->info('📥 Subscribed to topics');
            $this->info('🎧 Listening... Press Ctrl+C to stop');

            $mqtt->loop();
        } catch (\Exception $e) {
            $this->error('❌ Error: ' . $e->getMessage());
            Log::error('MQTT Error: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }

    protected function processTemperature($message): void
    {
        $this->info("📩 Raw message: " . $message);

        $data = json_decode($message, true);
        $value = null;

        if (json_last_error() === JSON_ERROR_NONE && is_array($data)) {
            $value = $data['value'] ?? $data['temperature'] ?? null;
            $this->info("✅ Parsed JSON value: " . $value);
        } elseif (is_numeric($message)) {
            $value = $message;
            $this->info("✅ Using plain text value: " . $value);
        } else {
            $this->warn("❌ Invalid value: {$message}");
            return;
        }

        if ($value === null || !is_numeric($value)) {
            $this->warn("❌ Value is not numeric: {$value}");
            return;
        }

        DB::transaction(function () use ($value) {
            $sensor = Sensor::firstOrCreate(
                ['nama_sensor' => 'Suhu Ruangan', 'type' => 'temperature'],
                ['lokasi' => 'Wokwi', 'unit' => '°C', 'is_active' => true]
            );

            $sensor->update([
                'nilai_sensor' => (float)$value,
                'status' => 'online',
                'last_seen' => now(),
            ]);

            SensorLog::create([
                'sensor_id' => $sensor->id,
                'nilai_sensor' => (float)$value,
                'unit' => '°C',
                'recorded_at' => now(),
            ]);

            $this->info("✅ Saved to DB: {$value}°C");
        });
    }

    protected function processHumidity($message): void
    {
        $this->info("📩 Raw message: " . $message);

        $data = json_decode($message, true);
        $value = null;

        if (json_last_error() === JSON_ERROR_NONE && is_array($data)) {
            $value = $data['value'] ?? $data['humidity'] ?? null;
            $this->info("✅ Parsed JSON value: " . $value);
        } elseif (is_numeric($message)) {
            $value = $message;
            $this->info("✅ Using plain text value: " . $value);
        } else {
            $this->warn("❌ Invalid value: {$message}");
            return;
        }

        if ($value === null || !is_numeric($value)) {
            $this->warn("❌ Value is not numeric: {$value}");
            return;
        }

        DB::transaction(function () use ($value) {
            $sensor = Sensor::firstOrCreate(
                ['nama_sensor' => 'Kelembapan', 'type' => 'humidity'],
                ['lokasi' => 'Wokwi', 'unit' => '%', 'is_active' => true]
            );

            $sensor->update([
                'nilai_sensor' => (float)$value,
                'status' => 'online',
                'last_seen' => now(),
            ]);

            SensorLog::create([
                'sensor_id' => $sensor->id,
                'nilai_sensor' => (float)$value,
                'unit' => '%',
                'recorded_at' => now(),
            ]);

                $this->info("✅ Saved to DB: {$value}%");
            });
    }

    protected function processDeviceStatus($message): void
    {
        $data = json_decode($message, true) ?? [];
        $deviceId = $data['device_id'] ?? 'ESP32-001';
        $status = $data['status'] ?? 'online';

        Device::updateOrCreate(
            ['serial_number' => $deviceId],
            [
                'name' => 'ESP32 Wokwi',
                'status' => $status,
                'last_seen' => now(),
                'connection_type' => 'mqtt',
                'mqtt_topic' => 'iot/device/status',
            ]
        );

        $this->info("📡 Device {$deviceId}: {$status}");
    }
}
