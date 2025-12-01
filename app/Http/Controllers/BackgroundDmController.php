<?php

namespace App\Http\Controllers;

use App\Http\Resources\BackgroundDmResource;
use App\Models\BackgroundDm;
use Illuminate\Http\Request;

class BackgroundDmController extends Controller
{
    public function store(Request $request) : BackgroundDmResource
    {
        $validated = $request->validate([
            'dm_id' => ['required', 'integer'],
            'couleur' => ['required', 'string'],
        ]);

        $background = BackgroundDmResource::create($validated);

        return new BackgroundDmResource($background);
    }

    public function update(Request $request, BackgroundDm $background) : BackgroundDmResource
    {
        $validated = $request->validate([
            'dm_id' => ['required', 'integer'],
            'couleur' => ['required', 'string'],
        ]);

        $background->update($validated);

        return new BackgroundDmResource($background);
    }

    public function show(BackgroundDm $backgroundDm) : BackgroundDmResource
    {
        return new BackgroundDmResource($backgroundDm);
    }
}

