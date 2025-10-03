<?php

namespace App\Events;

use App\Models\Salon;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageEnvoye implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public array $message,
        public int $dm_id
    ) {}

    public function broadcastOn(): Channel
    {
        if (! Salon::query()->whereKey($this->dm_id)->exists()) {
            return new Channel('blackhole');
        }

        return new Channel("salon.$this->dm_id");
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    public function broadcastWith(): array
    {
        return ['message' => $this->message];
    }
}
