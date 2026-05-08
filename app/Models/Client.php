<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'type',
        'name',
        'surname',
        'curp',
        'rfc',
        'gender',
        'birthdate',
        'notes',
        'photo',
        'country',
        'state',
        'city',
        'address',
        'zip_code',
        'phone',
        'mobile',
        'email',
        'website',
        'credit_limit',
        'balance',
    ];
    public function workOrders()
    {
        return $this->hasMany(WorkOrder::class);
    }

    public function equipment()
    {
        return $this->hasMany(Equipment::class);
    }
}
