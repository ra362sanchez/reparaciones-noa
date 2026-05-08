<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceType extends Model
{
    protected $fillable = ['name', 'description', 'active', 'is_default'];

    protected $casts = [
        'active'     => 'boolean',
        'is_default' => 'boolean',
    ];

    public function equipment()
    {
        return $this->hasMany(Equipment::class);
    }
}
