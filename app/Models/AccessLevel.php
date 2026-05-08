<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccessLevel extends Model
{
    protected $fillable = [
        'name',
        'description',
        'permissions',
        'active'
    ];

    protected $casts = [
        'active'      => 'boolean',
        'permissions' => 'array',
    ];
}
