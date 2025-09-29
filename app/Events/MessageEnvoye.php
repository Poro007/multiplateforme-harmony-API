<?php

namespace App\Events;

use App\Models\Salon;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageEnvoye implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    public $message;
    public $dm_id;

    public function __construct($message, $dm_id)
    {
        $this->message = $message;
        $this->dm_id = $dm_id;
    }

    public function broadcastOn()
    {
        if (Salon::find($this->dm_id) === null) {
            return ["InvalidChannel" ];
        }
        return [new Channel( $this->dm_id)];
    }

    public function broadcastWith() {
        return ['message' => $this->message, 'dm_id' => $this->dm_id];
    }


}
