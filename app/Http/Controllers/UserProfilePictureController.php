<?php

namespace App\Http\Controllers;

use App\Models\UserProfilePicture;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class UserProfilePictureController extends Controller
{
    /**
     * Créer ou mettre à jour la photo de profil d'un user.
     *
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id'   => ['required', 'integer', 'exists:users,id'],
            'photo_url' => ['required', 'string', 'max:2048'],
        ]);

        $picture = UserProfilePicture::updateOrCreate(
            ['user_id' => $validated['user_id']],
            ['photo_url' => $validated['photo_url']]
        );

        return response()->json([
            'data' => $picture,
        ], 201);
    }

    /**
     * Récupérer la photo de profil d'un user.
     */
    public function show(int $userId): JsonResponse
    {
        $picture = UserProfilePicture::where('user_id', $userId)->first();

        if (! $picture) {
            return response()->json([
                'data' => [
                    'user_id'   => $userId,
                    'photo_url' => null,
                ],
            ]);
        }

        return response()->json([
            'data' => $picture,
        ]);
    }

    /**
     * Supprimer la photo de profil d'un user.
     */
    public function destroy(int $userId): JsonResponse
    {
        $picture = UserProfilePicture::where('user_id', $userId)->first();

        if (! $picture) {
            return response()->json([
                'message' => 'No profile picture to delete.',
            ], 200);
        }

        $picture->delete();

        return response()->json([
            'message' => 'Profile picture deleted.',
        ]);
    }
}
