<?php

namespace App\Http\Controllers;

use App\Http\Resources\MessageCollection;
use App\Http\Resources\MessageResource;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index() : MessageCollection
    {
        $messages = Message::all();
        return new MessageCollection($messages);
    }

    public function destroy(Message $message) : MessageResource
    {
        $message->delete();
        return new MessageResource($message);
    }
}
