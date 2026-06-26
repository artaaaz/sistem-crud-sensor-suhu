<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use PhpMqtt\Client\MqttClient; // ✅ DIRECT CLASS
use PhpMqtt\Client\ConnectionSettings;
use Illuminate\Support\Facades\Log;

class MqttController extends Controller
{
    public function publish(Request $request): JsonResponse
    {
        $request->validate([
            'topic' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        try {
            // ✅ INSTANTIATE DIRECTLY
            $mqtt = new MqttClient(
                config('mqtt.host'),
                (int) config('mqtt.port'),
                config('mqtt.client_id', 'web-' . uniqid())
            );

            $settings = (new ConnectionSettings())
                ->setUsername(config('mqtt.username'))
                ->setPassword(config('mqtt.password'));

            $mqtt->connect($settings, true);
            $mqtt->publish($request->topic, $request->message, 0);
            $mqtt->disconnect();

            return response()->json(['success' => true, 'message' => '✅ Published!']);
        } catch (\Exception $e) {
            Log::error('MQTT Publish Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }
}
