<?php

namespace App\Events;

use App\Models\Dm;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageEnvoye implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public array $message;
    public int $channel_id;
    public bool $estDm;

    public function __construct(array $message, int $channel_id, bool $estDm)
    {
        $this->message = $message;
        $this->channel_id   = $channel_id;
        $this->estDm   = $estDm;
    }

    public function broadcastOn(): Channel
    {
        if ($this->estDm) {
            return new Channel("dm.{$this->channel_id}");
        }
        return new Channel("salon.{$this->channel_id}");
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    public function broadcastWith(): array
    {
        return ['message' => $this->message, 'channel_id' => $this->channel_id];
    }
}
