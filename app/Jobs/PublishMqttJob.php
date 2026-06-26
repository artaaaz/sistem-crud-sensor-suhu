<?php

namespace App\Jobs;
use App\Http\Controllers\MqttController; 
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\MqttSubscriberService;

class PublishMqttJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public string $topic;
    public string $message;

    public function __construct(string $topic, string $message)
    {
        $this->topic = $topic;
        $this->message = $message;
    }

    public function handle(): void
    {
        $mqtt = new MqttSubscriberService();
        $mqtt->connect();
        $mqtt->publish($this->topic, $this->message);
        $mqtt->disconnect();
    }
}
