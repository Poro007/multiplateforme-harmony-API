<?php

use App\Http\Controllers\SalonController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// route ressemble à : localhost/api/salons
Route::prefix('salons')
    ->controller(SalonController::class)
    ->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::get('/{salon}', 'show');
        Route::put('/{salon}', 'update');
        Route::delete('/{salon}', 'destroy')->middleware('isAdmin');
    })
    //je le garde en commentaire jusqua ce que l'auth soit en place
    //TODO AUTH
    //->middleware('auth:sanctum')
;
