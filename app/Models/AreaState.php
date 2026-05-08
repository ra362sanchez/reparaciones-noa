<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AreaState extends Model
{
    protected $fillable = ['area_id', 'name', 'description', 'color', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
