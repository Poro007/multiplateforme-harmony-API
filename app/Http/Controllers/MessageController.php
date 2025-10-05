<?php

namespace App\Http\Controllers;

use App\Events\MessageEnvoye;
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
                'dm_id'      => ['nullable','integer','exists:dms,id'],
                'user_id'    => ['required','integer','exists:users,id'],
                'contenu'    => ['required','string','max:1000'],
            ]);

            // 3) création message
            $msg = Message::create([
                'dm_id'   => $request->dm_id,
                'salon_id'=> null,
                'user_id' => $request->user_id,
                'contenu' => $request->contenu,
                'date'    => $request->date ?? now(),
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
