<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Quote extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'equipment_id',
        'quote_number',
        'status',
        'sections',
        'subtotal',
        'tax',
        'total',
        'validity_days',
        'delivery_days',
        'payment_method',
        'notes'
    ];

    protected $casts = [
        'sections' => 'array',
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'total' => 'decimal:2'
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
