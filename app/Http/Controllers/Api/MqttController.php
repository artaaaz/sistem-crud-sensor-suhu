<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\MqttSubscriberService;
use Illuminate\Http\Request;

class MqttController extends Controller
{
    public function __construct(protected MqttSubscriberService $mqttService) {}

    // Send message to LCD display
    public function sendLcdMessage(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:32',
        ]);

        $topic = 'iot/lcd/message';
        $sent = $this->mqttService->publish($topic, $validated['message']);

        return response()->json([
            'success' => $sent,
            'message' => $sent ? 'Message sent to LCD' : 'Failed to send',
            'topic' => $topic,
        ], $sent ? 200 : 500);
    }

    // Control servo angle
    public function controlServo(Request $request)
    {
        $validated = $request->validate([
            'angle' => 'required|integer|min:0|max:180',
        ]);

        $topic = 'iot/servo/control';
        $sent = $this->mqttService->publish($topic, $validated['angle']);

        return response()->json([
            'success' => $sent,
            'message' => $sent ? "Servo set to {$validated['angle']}°" : 'Failed to send',
            'topic' => $topic,
            'angle' => $validated['angle'],
        ], $sent ? 200 : 500);
    }
}
