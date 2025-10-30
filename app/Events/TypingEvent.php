<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Queue\SerializesModels;

class TypingEvent implements ShouldBroadcastNow
{
    use SerializesModels;

    public function __construct(
        public int $userId,
        public string $channelName, // "dm.{id}" ou "salon.{id}"
        public bool $typing,
    ) {}

    public function broadcastOn(): Channel    { return new Channel($this->channelName); }
    public function broadcastAs(): string     { return 'typing'; }
    public function broadcastWith(): array    {
        return [
            'user_id' => $this->userId,
            'channel_name' => $this->channelName,
            'typing'  => $this->typing,
        ];
    }
}
