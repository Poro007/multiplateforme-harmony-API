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

    public function show(User $user) : UserResource
    {
        return new UserResource($user);
    }

    public function update(Request $request, User $user) : UserResource
    {
        $user->update($request->all());
        return new UserResource($user);
    }

    public function store(Request $request) : UserResource
    {
        $user = User::create($request->all());
        return new UserResource($user);
    }
    //vas peut-être servir rien
    public function setLanguage(int $user_id, string $lang) : UserResource
    {
        $user = User::findOrFail($user_id);
        $user->language = $lang;
        $user->save();
        return new UserResource($user);
    }
    //Vas peut-être servir servir
    public function setDarkMode(int $user_id, bool $bool_dark) : UserResource
    {
        $user = User::findOrFail($user_id);
        $user->dark_mode = $bool_dark;
        $user->save();
        return new UserResource($user);
    }
}
