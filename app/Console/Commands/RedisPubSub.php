<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Redis;
use App\Events\MessageEnvoye; // Event Laravel qui implémente ShouldBroadcastNow

class RedisPubSub extends Command
{
    protected $signature = 'bridge:pubsub-reverb {pattern=dm/salon.id}';
    protected $description = 'PSUBSCRIBE Redis et rebroadcast vers Reverb';

    public function handle(): int
    {
        $pattern = $this->argument('pattern');
        $this->info("Subscribing to RedisPubSub pattern: {$pattern}");

        // PSUBSCRIBE
        Redis::psubscribe([$pattern], function (array $message, string $channel) {
            event(new MessageEnvoye($message, $channel));
        });

        return self::SUCCESS;
    }
}
