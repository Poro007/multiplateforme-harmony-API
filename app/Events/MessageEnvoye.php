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

    public function __construct(
        public array $message,
        public int $dm_id
    ) {}

    public function broadcastOn(): array
    {
        $channels = [ new Channel("dm.{$this->dm_id}") ];

        if ($dm = Dm::find($this->dm_id)) {
            $lo = min($dm->user1_id, $dm->user2_id);
            $hi = max($dm->user1_id, $dm->user2_id);
            $channels[] = new Channel("dm.pair.$lo.$hi");
        }

        return $channels;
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
