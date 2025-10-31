<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageEnvoye implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public function __construct(public array $message) {}

    public function broadcastOn(): Channel
    {
        $dm    = $this->message->dm_id   ?? null;
        $salon = $this->message->salon_id ?? null;

        return $dm
            ? new Channel("dm.$dm")
            : new Channel("salon.$salon");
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
