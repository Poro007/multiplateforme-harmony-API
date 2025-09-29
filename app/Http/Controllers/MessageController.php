<?php

namespace App\Http\Controllers;

use App\Events\MessageEnvoye;
use App\Http\Resources\MessageCollection;
use App\Http\Resources\MessageResource;
use App\Http\Resources\SalonResource;
use App\Models\message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() : MessageCollection
    {
        $messages = Message::all();
        return new MessageCollection($messages);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // TODO validation
        $messages = Message::create([
            'dm_id' => $request->dm_id,
            'user_id' => $request->user_id,
            'contenu' => $request->contenu,
            'date' => now()
        ]);

        event(new MessageEnvoye($messages->contenu, $messages->dm_id));


        return response()->json(['status' => 'sent']);
    }

    /**
     * Display the specified resource.
     */
    public function show(Message $message): SalonResource
    {
        return new SalonResource($message);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Message $message)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Message $message): MessageResource
    {
        $message->update([
            'contenu' => $request->contenu
        ]);

        return new MessageResource($message);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Message $message) : MessageResource
    {
        $message->delete();
        return new MessageResource($message);
    }

}
