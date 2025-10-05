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
        $data = $request->validate([
                'dm_id'      => ['nullable','integer','exists:dms,id'],
                'user_id'    => ['required','integer','exists:users,id'],   // expéditeur
                'to_user_id' => ['required','integer','exists:users,id'],   // destinataire
                'contenu'    => ['required','string','max:1000'],
            ]);

            // 2) DM auto si dm_id manquant
            $dmId = $data['dm_id'] ?? null;
            if (!$dmId) {
                $lo = min($data['user_id'], $data['to_user_id']);
                $hi = max($data['user_id'], $data['to_user_id']);
                $dm   = Dm::firstOrCreate(['user1_id' => $lo, 'user2_id' => $hi]);
                $dmId = $dm->id;
            }

            // 3) création message
            $msg = Message::create([
                'dm_id'   => $dmId,
                'salon_id'=> null,
                'user_id' => $data['user_id'],
                'contenu' => $data['contenu'],
                'date'    => now(),
            ]);

        event(new MessageEnvoye($msg->toArray(), $dmId));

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
