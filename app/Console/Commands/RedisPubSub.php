<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use App\Events\MessageEnvoye; // ShouldBroadcastNow

class RedisPubSub extends Command
{
    /**
     * USAGE (patterns uniquement):
     *   php artisan bridge:sub dm.* salon.*
     */
    protected $signature   = 'bridge:sub {patterns* : Redis channel patterns (ex: dm.* salon.*)}';
    protected $description = 'PSUBSCRIBE to Redis patterns and re-broadcast to Reverb (no SUBSCRIBE, no wildcard detection)';

    public function handle(): int
    {
        $patterns = (array) $this->argument('patterns');
        if (empty($patterns)) {
            $this->warn('No patterns provided (ex: dm.* salon.*)');
            return self::SUCCESS;
        }

        $this->banner('PSUBSCRIBE -> '.implode(' ', $patterns));
        Log::info('[Bridge:SUB] start', ['patterns' => $patterns, 'mode' => 'psub']);

        while (true) {
            try {
                Redis::connection('pubsub')->psubscribe($patterns, function ($message, $channel) {
                    $this->handleMessage($channel, $message);
                });
            } catch (\Throwable $e) {
                $this->error('PubSub dropped: '.$e->getMessage());
                Log::error('[Bridge:SUB] dropped', ['err' => $e->getMessage()]);
                sleep(1);
            }
        }
    }

    private function handleMessage(?string $channel, $raw): void
    {
        $len = is_string($raw) ? strlen($raw) : (is_null($raw) ? 'null' : 'n/a');
        $this->line(sprintf("→ [SUB] recv on %s | raw len=%s", $channel ?? '(unknown)', $len));
        Log::debug('[Bridge:SUB] recv', ['channel' => $channel, 'raw' => is_string($raw) ? $raw : $len]);

        try {
            $payload = is_string($raw) ? json_decode($raw, true) : $raw;
            if (!is_array($payload)) {
                $this->warn("⚠ payload non JSON sur {$channel}");
                Log::warning('[Bridge:SUB] Non-JSON payload', ['channel' => $channel, 'raw' => $raw]);
                return;
            }

            $msg  = $payload['message'] ?? $payload;

            if (!is_array($msg)) {
                $this->warn("⚠ payload incomplet (message) sur {$channel}");
                Log::warning('[Bridge:SUB] Incomplete payload', compact('channel','payload'));
                return;
            }

            $preview = substr(json_encode($msg, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 0, 140);
            $this->info("REBROADCAST {$channel} -> id=".($msg['id'] ?? 'n/a')." | {$preview}...");
            Log::info('[Bridge:SUB] Rebroadcast', ['channel'=>$channel, 'id'=>$msg['id'] ?? null]);

            //event(new MessageEnvoye($msg));

        } catch (\Throwable $e) {
            $this->warn('Handler error: '.$e->getMessage());
            Log::error('[Bridge:SUB] handler error', ['err' => $e->getMessage()]);
        }
    }

    private function banner(string $text): void
    {
        $bar = str_repeat('=', max(30, strlen($text) + 6));
        $this->line("\n<info>{$bar}</info>");
        $this->line("<info>  {$text}  </info>");
        $this->line("<info>{$bar}</info>\n");
    }
}
