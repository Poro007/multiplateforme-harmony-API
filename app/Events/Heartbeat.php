<?php

namespace App\Events;

use App\Models\Dm;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class HeartBeat implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public array $message;

    public function __construct(array $message)
    {
        $this->message = $message;
    }

    public function broadcastOn(): Channel
    {
       return new Channel($this->message['channel']);
    }

    public function broadcastAs(): string
    {
        return 'heartbeat.sent';
    }

    public function broadcastWith(): array
    {
        return $this->message;
    }
}
