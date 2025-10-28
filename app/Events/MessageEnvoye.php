<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageEnvoye implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public array $message;
    public int $channel;

    public function __construct(array $message, int $channel)
    {
        $this->message = $message;
        $this->channel   = $channel;
    }

    public function broadcastOn(): Channel
    {
        return new Channel($this->channel);
        /*
        return $this->estDm
            ? new Channel("dm.{$this->channel_id}")
            : new Channel("salon.{$this->channel_id}");
        */

    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    public function broadcastWith(): array
    {
        return ['message' => $this->message, 'channel_id' => $this->channel];
    }
}
