<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrivateLink extends Model
{
    protected $table = 'link';
    protected $fillable = [
        'token',
        'access_key',
        'allowed_users',
        'expires_at',
    ];

    protected $casts = [
        'allowed_users' => 'array',
        'expires_at' => 'datetime',
    ];
}
