<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserCollection;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index() : UserCollection
    {
        $users = User::all();
        return new UserCollection($users);
    }

    public function destroy(User $user) : UserResource
    {
        $user->delete();
        return new UserResource($user);
    }
}
