<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Redis;
use App\Events\MessageEnvoye; // Event Laravel qui implémente ShouldBroadcastNow

class RedisPubSub extends Command
{
    protected $signature = 'bridge:pubsub-reverb {--pattern=*}';
    protected $description = 'PSUBSCRIBE Redis et rebroadcast vers Reverb';

    public function handle(): int
    {
        $patterns = $this->option('pattern') === '*'
            ? ['dm.*', 'salon.*']
            : (array) $this->option('pattern');

        $this->info('PSUBSCRIBE: '.implode(', ', $patterns));

        Redis::psubscribe($patterns, function (...$args) {
            $channel = null;
            $message = null;

            if (count($args) === 4) {
                [, , $channel, $message] = $args;
            } elseif (count($args) === 3) {
                [, $channel, $message] = $args;
            } elseif (count($args) === 2) {
                [$message, $channel] = $args;
            } else {
                return;
            }

            // JSON → array
            $payload = is_string($message) ? json_decode($message, true) : $message;
            if (!is_array($payload)) {
                return;
            }

            event(new MessageEnvoye($payload, $channel));
        });

        return self::SUCCESS;
    }
}
