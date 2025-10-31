<?php

namespace App\Http\Controllers;

use App\Events\MessageEnvoye;
use App\Http\Resources\MessageCollection;
use App\Http\Resources\MessageResource;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

class MessageController extends Controller
{
    public function index(): MessageCollection
    {
        $messages = Message::all();
        return new MessageCollection($messages);
    }

    public function store(Request $request): MessageResource
    {

        $request->validate([
                'dm_id'      => ['nullable','integer'],
                'salon_id'   => ['nullable','integer'],
                'user_id'    => ['required','integer'],
                'contenu'    => ['required','string','max:1000'],
            ]);

        $msg = Message::create([
            'dm_id'   => $request->dm_id ?? null,
            'salon_id'=> $request->salon_id ?? null,
            'user_id' => $request->user_id,
            'contenu' => $request->contenu,
            'date'    => $request->date ?? now(),
        ]);

        $channel = $request->dm_id ? "dm.{$request->dm_id}" : "salon.{$request->salon_id}";

        $payload = json_encode([
            'message' => [
                'id'       => $msg->id,
                'dm_id'    => $msg->dm_id,
                'salon_id' => $msg->salon_id,
                'user_id'  => $msg->user_id,
                'contenu'  => $msg->contenu,
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        try {
            // Event public si tu utilises echo.channel('dm.X')
            event(new MessageEnvoye($msg->toArray()));
            Log::info('[API] Broadcast ok', ['id' => $msg->id]);
        } catch (\Throwable $e) {
            // on NE casse PAS la requête : on log seulement
            Log::error('[API] Broadcast failed', ['id' => $msg->id, 'err' => $e->getMessage()]);
        }

        /*
        try {
            Redis::publish($channel, $payload);

            Log::info('[API] Redis publish ok', ['channel' => $channel, 'id' => $msg->id]);
        } catch (\Throwable $e) {
            Log::error('[API] Redis publish failed', [
                'channel' => $channel,
                'id'      => $msg->id,
                'err'     => $e->getMessage(),
            ]);
        }
        */

        return new MessageResource($msg);
    }

    /**
     * Display the specified resource.
     */
    public function show(Message $message) : MessageResource
    {
        return new MessageResource($message);
    }

    public function update(Request $request, Message $message): MessageResource
    {
        $message->update(['contenu' => $request->contenu]);
        return new MessageResource($message);
    }

    public function destroy(Message $message): MessageResource
    {
        $message->delete();
        return new MessageResource($message);
    }

    /**
     * Show all the dms for the specified user.
     */
    public function message_dmId($dmId): MessageCollection
    {
        $message_dmId = Message::where('dm_id', $dmId)->get();
        return new MessageCollection($message_dmId);
    }

    /**
     * Show all the dms for the specified user.
     */
    public function message_salonId($salonId): MessageCollection
    {
        $message_salonId = Message::where('salon_id', $salonId)->get();
        return new MessageCollection($message_salonId);
    }
}
