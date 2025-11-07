<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory;
    protected $fillable = [
        'name',
        'password',
        'light_mode',
        'is_admin',
        'language',
        'get_notifications',
        'estOnline',
    ];

    protected $casts = [
        'light_mode' => 'boolean',
        'is_admin' => 'boolean',
        'get_notifications' => 'boolean',
    ];
}
