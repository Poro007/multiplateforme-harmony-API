<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use App\Events\MessageEnvoye; // implements ShouldBroadcastNow

class RedisPubSub extends Command
{
    /**
     * USAGE
     *  - Un canal :
     *      php artisan bridge:sub dm.1
     *  - Plusieurs canaux :
     *      php artisan bridge:sub dm.1 dm.2 salon.5
     *  - Sans argument → défaut = dm.1
     */
    protected $signature   = 'bridge:sub {channels* : Exact Redis channels to SUBSCRIBE (ex: dm.1 salon.2)}';
    protected $description = 'SUBSCRIBE to Redis channels and re-broadcast to Reverb with detailed logs';

    public function handle(): int
    {
        $channels = (array) $this->argument('channels');
        if (empty($channels)) {
            $channels = ['dm.1']; // défaut
        }

        $this->banner('SUBSCRIBE -> '.implode(', ', $channels));
        Log::info('[Bridge:SUB] start', ['channels' => $channels]);

        // Callback pour SUB (sous Laravel, on reçoit le plus souvent ($message, $channel))
        $callback = function (...$args) {
            [$channel, $message] = $this->normalizeSubArgs($args);


            $this->line(sprintf("→ [SUB] recv on %s | raw len=%s",
                $channel ?? '(unknown)',
                is_string($message) ? strlen($message) : (is_null($message) ? 'null' : 'n/a')
            ));
            Log::debug('[Bridge:SUB] recv', ['channel'=>$channel, 'raw'=>$message]);

            // Décode le payload (on attend un JSON)
            $payload = is_string($message) ? json_decode($message, true) : $message;
            if (!is_array($payload)) {
                $this->warn("⚠ payload non JSON sur {$channel}");
                Log::warning('[Bridge:SUB] Non-JSON payload', ['channel'=>$channel, 'raw'=>$message]);
                return;
            }

            // Normalisation : ton API publie {message:{...}, channel:"dm.X"} — on gère aussi le cas direct {...}
            $msg  = $payload['message'] ?? $payload;
            $chan = $payload['channel'] ?? $channel;

            if (!$chan || !is_array($msg)) {
                $this->warn("⚠ payload incomplet (chan/msg) sur {$channel}");
                Log::warning('[Bridge:SUB] Incomplete payload', compact('chan','msg','payload'));
                return;
            }

            // Aperçu
            $preview = substr(json_encode($msg, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 0, 140);
            $this->info("REBROADCAST {$chan} -> id=".($msg['id'] ?? 'n/a')." | {$preview}...");
            Log::info('[Bridge:SUB] Rebroadcast', ['channel'=>$chan, 'id'=>$msg['id'] ?? null]);

            event(new MessageEnvoye($msg, $chan));

        };

        // Process bloquant (long-running)
        Redis::subscribe($channels, $callback);

        return self::SUCCESS;
    }

    /**
     * Normalise les signatures possibles (selon driver)
     * Le plus courant avec SUB via la façade: ($message, $channel).
     * On retombe sur ($channel, $message) pour le reste du code.
     */
    private function normalizeSubArgs(array $args): array
    {
        $channel = null; $message = null;

        if (count($args) === 2) {
            // Cas Laravel le plus fréquent : ($message, $channel)
            if (is_string($args[1])) {
                [$message, $channel] = $args;
            } else {
                // Au cas où un driver inverserait
                [$channel, $message] = $args;
            }
        } elseif (count($args) === 3) {
            // Rare, mais on garde un filet
            [$redis, $channel, $message] = $args;
        } else {
            Log::warning('[Bridge:SUB] Unexpected callback args count', ['count'=>count($args), 'args'=>$args]);
        }

        return [$channel, $message];
    }

    private function banner(string $text): void
    {
        $bar = str_repeat('=', max(30, strlen($text) + 6));
        $this->line("\n<info>{$bar}</info>");
        $this->line("<info>  {$text}  </info>");
        $this->line("<info>{$bar}</info>\n");
    }
}
