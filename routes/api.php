<?php

use App\Events\HelloWorldEvent;
use App\Events\MessageEnvoye;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\SalonController;
use App\Http\Controllers\SalonMembersController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::prefix('user')
    ->controller(UserController::class)
    ->group(function () {
        // Route de connexion/génération de jeton
        Route::post('/token', 'token');
    });

Route::middleware('auth:sanctum')->group(function () {
    // Route de déconnexion
    Route::post('/logout', [UserController::class, 'logout']);

    Route::prefix('user')
        ->controller(UserController::class)
        ->group(function () {
            Route::patch('/{user}', 'update');
            Route::get('/', 'index')->middleware('isAdmin');
            Route::delete('/{user}', 'destroy')->middleware('isAdmin');
            Route::post('/', 'store');
            Route::get('/{user}', 'show');
        });
});

Route::prefix('message')
    ->controller(MessageController::class)
    ->group(function () {
        Route::get('/', 'index')->middleware('isAdmin');
        Route::delete('/{message}', 'destroy')->middleware('isAdmin');
    });
// TODO AUTH
//->middleware('auth:sanctum')


// Messages
Route::prefix('messages')
    ->controller(MessageController::class)
    ->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::get('/{message}', 'show');
        Route::put('/{message}', 'update');

        Route::delete('/{message}', 'destroy')->middleware('isAdmin');
    });
//je le garde en commentaire jusqua ce que l'auth soit en place
//TODO AUTH
//->middleware('auth:sanctum')

// route ressemble à : localhost/api/salons
Route::prefix('salons')
    ->controller(SalonController::class)
    ->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::get('/r', 'testRedis');
        Route::get('/{salon}', 'show');
        Route::put('/{salon}', 'update');

        Route::delete('/{salon}', 'destroy')->middleware('isAdmin');
    })
    //je le garde en commentaire jusqua ce que l'auth soit en place
    //TODO AUTH
    //->middleware('auth:sanctum')
;

Route::prefix('salons_members')
    ->controller(SalonMembersController::class)
    ->group(function () {
        Route::get('/', 'index');
        //get les id de toutes les user qui font partis d'un salon
        Route::get('/{salon}/members', 'members');
        //get les id de tous les salons ou un certain user fait partis
        Route::get('/{user}/salons', 'salons_user');
        // permet de rajouter un membre a un salon
        Route::post('salons/members', 'store');
        // permet de retirer un membre d'un salon
        Route::delete('/{salon}/members/{user}', 'removeMember')->middleware('isAdmin');
        // get les users qui ne sont pas membres d'un salon
        Route::get('/{salon}/notmembers', 'getNotMembers');
    });
    //je le garde en commentaire jusqua ce que l'auth soit en place
    //TODO AUTH
    //->middleware('auth:sanctum')



// essaye de faire fonctionner le broadcast
Route::post('/subscribe', function (Request $request) {
    // This could return an auth token or confirmation for channel subscription
    // For demo, return a success response
    return response()->json(['subscribed' => true, 'channel' => 'hello-world']);
});


Route::post('/send-hello', function () {
    broadcast(new HelloWorldEvent('Hello World'))->toOthers();
    return response()->json(['sent' => true]);
});
