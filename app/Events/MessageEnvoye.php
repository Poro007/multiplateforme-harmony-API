<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageEnvoye implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    public $message;
    public $salonId;

    public function __construct($message, $salonId)
    {
        $this->message = $message;
        $this->salonId = $salonId;
    }

    public function broadcastOn()
    {
        return [new PrivateChannel('salon.' . $this->salonId)];
    }
}
