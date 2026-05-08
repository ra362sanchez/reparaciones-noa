<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceModel extends Model
{
    protected $fillable = ['brand_id', 'name', 'active'];

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function equipment()
    {
        return $this->hasMany(Equipment::class);
    }
}
