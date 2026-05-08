<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $fillable = ['name', 'active'];

    public function deviceModels()
    {
        return $this->hasMany(DeviceModel::class, 'brand_id');
    }

    public function models()
    {
        return $this->hasMany(DeviceModel::class, 'brand_id');
    }
}
