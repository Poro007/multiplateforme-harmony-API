<?php

namespace App\Http\Controllers;

use App\Events\MessageEnvoye;
use App\Events\TypingEvent;
use App\Http\Resources\MessageCollection;
use App\Http\Resources\MessageResource;
use App\Models\Dm;
use App\Models\Message;
use Illuminate\Http\Request;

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

        event(new MessageEnvoye($msg->toArray()));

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

    public function typing(Request $req)
    {
        event(new TypingEvent(
            userId: (int)$req->user()->id,
            channelName: $req->channel,
            typing: $req->typing,
        ));

        return response()->noContent(); // 204
    }
}
