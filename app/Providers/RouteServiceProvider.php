<?php

namespace App\Providers;

use Carbon\Laravel\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;

class RouteServiceProvider extends ServiceProvider
{
    public function boot()
    {
        RateLimiter::for('login', function (Request $request) {
            $name = (string) $request->input('name');
            return Limit::perMinute(10)->by($name.$request->ip());
        });
    }
}
