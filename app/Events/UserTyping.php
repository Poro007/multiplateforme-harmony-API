<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class UserTyping implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public int $dmId;
    public int $userId;
    public bool $isTyping;

    public function __construct(int $dmId, int $userId, bool $isTyping)
    {
        $this->dmId     = $dmId;
        $this->userId   = $userId;
        $this->isTyping = $isTyping;
    }

    public function broadcastOn(): Channel
    {
        // même channel que les messages : dm.{id}
        return new Channel("dm.{$this->dmId}");
    }

    public function broadcastAs(): string
    {
        return 'typing.updated';
    }

    public function broadcastWith(): array
    {
        return [
            'dm_id'    => $this->dmId,
            'user_id'  => $this->userId,
            'isTyping' => $this->isTyping,
        ];
    }
}
