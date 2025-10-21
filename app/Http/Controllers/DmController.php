<?php

namespace App\Http\Controllers;

use App\Http\Resources\DmCollection;
use App\Http\Resources\DmResource;
use App\Http\Resources\UserCollection;
use App\Models\Dm;
use App\Models\User;
use Illuminate\Http\Request;

class DmController extends Controller
{
    /**
     * GET /api/dms
     */
    public function index(): DmCollection
    {
        $dms = Dm::all();
        return new DmCollection($dms);
    }

    /**
     * Display the specified resource.
     */
    public function show(Dm $dm) : DmResource
    {
        return new DmResource($dm);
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

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dm $dm) : DmResource
    {
        $dm->update([
            'user_id1' => $request->user_id1,
            'user_id2' => $request->user_id2,
        ]);

        return new DmResource($dm);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dm $dm) : DmResource
    {
        $dm->delete();
        return new DmResource($dm);
    }

    /**
     * Show all the dms for the specified user.
     */
    public function dms_user($userId): DmCollection
    {
        $dms_users = Dm::where('user_id1', $userId)->get();
        return new DmCollection($dms_users);
    }

    /**
     * Show all the dms for the specified user.
     */
    public function dms_other_user($userId): UserCollection
    {
        $dms = Dm::query()
            ->where('user_id1', $userId)
            ->orWhere('user_id2', $userId)
            ->get(['user_id1', 'user_id2']);

        $otherIds = $dms->map(fn($dm) => (int) ($dm->user_id1 == $userId ? $dm->user_id2 : $dm->user_id1))
            ->unique()
            ->values();

        $otherUsers = User::whereIn('id', $otherIds)->get();

        return new UserCollection($otherUsers);
    }


    public function getDmEntreUsers($userId1, $userId2): DmResource
    {
        $dm = Dm::where(function($query) use ($userId1, $userId2) {
            $query->where('user_id1', $userId1)
                ->where('user_id2', $userId2);
        })
            ->orWhere(function($query) use ($userId1, $userId2) {
                $query->where('user_id1', $userId2)
                    ->where('user_id2', $userId1);
            })
            ->first();

        return new DmResource($dm);
    }

}
