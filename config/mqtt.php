<?php

return [
    /*
    |--------------------------------------------------------------------------
    | MQTT Broker Configuration
    |--------------------------------------------------------------------------
    */
    'host' => env('MQTT_HOST', 'akhir.cloud.shiftr.io'),
    'port' => env('MQTT_PORT', 1883),
    'username' => env('MQTT_USERNAME', 'akhir'),
    'password' => env('MQTT_PASSWORD', 'MPThljOfDGijktK9'),
    'client_id' => env('MQTT_CLIENT_ID', 'laravel-' . uniqid()),

    /*
    |--------------------------------------------------------------------------
    | MQTT Topics
    |--------------------------------------------------------------------------
    */
    'topics' => [
        // Sensor Topics
        'temperature' => 'iot/sensor/suhu',
        'humidity'    => 'iot/sensor/kelembapan',

        // Control Topics
        'servo_control'  => 'iot/servo/control',
        'lcd_message'    => 'iot/lcd/message',
        'device_control' => 'iot/control',

        // Status Topics
        'device_status' => 'iot/device/status',

        // Wildcard Subscribe
        'subscribe' => 'iot/#',
    ],

    /*
    |--------------------------------------------------------------------------
    | QoS Settings
    |--------------------------------------------------------------------------
    */
    'qos' => env('MQTT_QOS', 0),
];
