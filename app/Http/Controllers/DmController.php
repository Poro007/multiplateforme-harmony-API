<?php

namespace App\Http\Controllers;

use App\Http\Resources\DmCollection;
use App\Http\Resources\DmResource;
use App\Models\Dm;
use Illuminate\Http\Request;

class DmController extends Controller
{
    /**
     * GET /api/dms
     */
    public function index(Request $request): DmCollection
    {
        $dms = Dm::all();
        return new DmCollection($dms);
    }

    /**
     * POST /api/dms
     * body: { "user_id1": 1, "user_id2": 2 }
     * Crée (ou retourne) le DM pour cette paire
     */
    public function store(Request $request): DmResource
    {
        $data = $request->validate([
            'user_id1' => ['required','integer','exists:users,id'],
            'user_id2' => ['required','integer','different:user_id1','exists:users,id'],
        ]);

        $dm = Dm::firstOrCreate(['user1_id' => $lo, 'user2_id' => $hi]);

        // renvoie la ressource simple
        return new DmResource($dm->loadCount('messages'));
    }
}
