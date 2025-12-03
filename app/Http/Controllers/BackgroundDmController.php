<?php

namespace App\Http\Controllers;

use App\Http\Resources\BackgroundDmResource;
use App\Models\BackgroundDm;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BackgroundDmController extends Controller
{
    public function store(Request $request) : BackgroundDmResource
    {
        $request->validate([
            'dm_id' => ['required', 'integer'],
            'couleur' => ['required', 'string', 'nullable'],
        ]);

        $background = BackgroundDm::where('dm_id', $request->dm_id)->first();

        if ($background) {
            return new BackgroundDmResource($background);
        }

        $background = BackgroundDm::create([
            'dm_id' =>  $request->dm_id,
            'couleur' =>  $request->couleur,
        ]);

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

    public function show(int $dmId): JsonResponse|BackgroundDmResource
    {
        $background = BackgroundDm::where('dm_id', $dmId)->first();

        if (!$background) {
            return response()->json([
                'dm_id' => $dmId,
                'couleur' => null,
            ]);
        }

        return new BackgroundDmResource($background);
    }
}

