<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $fillable = [
        'client_id',
        'brand_id',
        'device_model_id',
        'device_type_id',
        'identifier',
        'serial_number',
        'observations',
        'photo_path'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function deviceModel()
    {
        return $this->belongsTo(DeviceModel::class);
    }

    public function deviceType()
    {
        return $this->belongsTo(DeviceType::class);
    }

    public function workOrders()
    {
        return $this->hasMany(WorkOrder::class);
    }
}
