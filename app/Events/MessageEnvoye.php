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
    public int $dm_id;

    public function __construct(array $message, int $dm_id)
    {
        $this->message = $message;
        $this->dm_id   = $dm_id;
    }

    public function broadcastOn(): Channel
    {

        return new Channel("dm.{$this->dm_id}");
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    public function broadcastWith(): array
    {
        return ['message' => $this->message, 'dm_id' => $this->dm_id];
    }
}
