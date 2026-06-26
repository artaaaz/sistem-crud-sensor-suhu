<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SensorDataController;
use App\Http\Controllers\Api\DeviceController;
use App\Http\Controllers\Api\V1\SensorController;
use App\Http\Controllers\Api\MqttController;



// Public routes for ESP32 (no auth needed for IoT devices)
Route::prefix('v1')->name('api.v1.')->group(function () {

    // ESP32 sends sensor data
    Route::post('/telemetry', [SensorDataController::class, 'store'])
        ->name('telemetry.store');

    // ESP32 checks for commands
    Route::get('/device/{serial}/commands', [DeviceController::class, 'getCommands'])
        ->name('device.commands');

    // ESP32 updates status
    Route::post('/device/{serial}/heartbeat', [DeviceController::class, 'heartbeat'])
        ->name('device.heartbeat');

    Route::post('/lcd/send', [MqttController::class, 'sendLcdMessage'])
        ->name('lcd.send');

    // Control servo via MQTT
    Route::post('/servo/control', [MqttController::class, 'controlServo'])
        ->name('servo.control');

});

// Protected routes for mobile/web apps
//Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    //Route::apiResource('sensors', \App\Http\Controllers\Api\SensorController::class);
    //Route::apiResource('devices', \App\Http\Controllers\Api\DeviceController::class);
//});

Route::prefix('v1')->name('api.v1.')->group(function () {

    // Public routes (no auth for now - add Sanctum later)
    Route::apiResource('sensors', SensorController::class)
        ->only(['index', 'show', 'store', 'update', 'destroy']);

    // Custom endpoints for ESP32 (Priority #7)
    Route::post('telemetry', [SensorController::class, 'telemetry'])
        ->name('telemetry.store');

    Route::post('device/{serial}/heartbeat', [SensorController::class, 'heartbeat'])
        ->name('device.heartbeat');
});
