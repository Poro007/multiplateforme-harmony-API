<?php


namespace App\Events;

use Illuminate\Contracts\Broadcasting\ShouldBroadcast;


class HelloWorldEvent implements ShouldBroadcast
{
    public $message;

    public function __construct($message)
    {
        $this->message = $message;
    }

    public function broadcastOn()
    {
        return new Channel('hello-world');
    }

    public function broadcastAs()
    {
        return 'hello-world-message';
    }
}
