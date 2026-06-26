<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\ServoStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;

class ServoController extends Controller
{
    protected $servoTopic;

    public function __construct()
    {
        // ✅ AMBIL TOPIC DARI CONFIG
        $this->servoTopic = config('mqtt.topics.servo_control', 'iot/servo/control');
    }

    public function index()
    {
        // Cari device servo pakai topic dari config
        $servoDevice = Device::where('mqtt_topic', $this->servoTopic)->first();

        $latestServo = $servoDevice?->servoStatuses()->latest()->first();

        $servoHistory = ServoStatus::where('device_id', $servoDevice?->id ?? 0)
            ->latest()
            ->take(30)
            ->get();

        return view('dashboard.servo', compact('latestServo', 'servoHistory', 'servoDevice'));
    }

    public function control(Request $request)
    {
        $validated = $request->validate([
            'angle' => 'required|integer|min:0|max:180',
        ]);

        $angle = $validated['angle'];
        $topic = $this->servoTopic; // ✅ PAKAI TOPIC DARI CONFIG
        $message = (string) $angle;

        try {
            $mqtt = new MqttClient(
                config('mqtt.host'),
                (int) config('mqtt.port'),
                config('mqtt.client_id', 'web-servo-' . uniqid())
            );

            $settings = (new ConnectionSettings())
                ->setUsername(config('mqtt.username'))
                ->setPassword(config('mqtt.password'));

            $mqtt->connect($settings, true);
            $mqtt->publish($topic, $message, config('mqtt.qos', 0));
            $mqtt->disconnect();

            // Simpan ke database
            $device = Device::where('mqtt_topic', $topic)->first();
            if ($device) {
                ServoStatus::create([
                    'device_id' => $device->id,
                    'angle'     => $angle,
                    'topic'     => $topic,
                ]);
            }

            Log::info("Servo command sent: {$angle}° to {$topic}");

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "✅ Servo moved to {$angle}°",
                    'topic'   => $topic
                ]);
            }

            return back()->with('success', "Sudut servo berhasil diubah ke {$angle}°!");
        } catch (\Exception $e) {
            Log::error('Servo MQTT Error: ' . $e->getMessage());

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error: ' . $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Gagal mengirim perintah ke servo.');
        }
    }
}
