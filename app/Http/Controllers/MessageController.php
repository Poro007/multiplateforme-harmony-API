<?php

namespace App\Http\Controllers;

use App\Events\MessageEnvoye;
use App\Http\Resources\MessageCollection;
use App\Http\Resources\MessageResource;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(): MessageCollection
    {
        return new MessageCollection(Message::latest('date')->get());
    }

    public function store(Request $request)
    {
        $msg = Message::create([
            'dm_id'   => (int) $request->dm_id,
            'user_id' => (int) $request->user_id,
            'contenu' => (string) $request->contenu,
            'date'    => now(),
        ]);

        event(new MessageEnvoye($msg->toArray(), $msg->dm_id));

        return new MessageResource($msg);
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
}
