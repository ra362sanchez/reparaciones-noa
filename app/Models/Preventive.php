<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Preventive extends Model
{
    protected $fillable = [
        'client_id',
        'equipment_id',
        'job',
        'start_date',
        'fixed',
        'years',
        'months',
        'days',
        'maintenance_date',
        'auto_schedule',
    ];

    protected $casts = [
        'start_date'       => 'date',
        'maintenance_date' => 'date',
        'fixed'            => 'boolean',
        'auto_schedule'    => 'boolean',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }
}
