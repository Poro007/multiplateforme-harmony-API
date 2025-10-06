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
        $dm = DM::create([
            'user_id1' => $request->user_id1,
            'user_id2' => $request->user_id2,
        ]);

        return new DmResource($dm);
    }
}
