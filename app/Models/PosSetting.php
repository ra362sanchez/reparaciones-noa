<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PosSetting extends Model
{
    protected $fillable = [
        'receipt_format', 'auto_rounding', 'rounding_decimals', 'show_payment_methods'
    ];

    protected $casts = [
        'auto_rounding' => 'boolean',
        'show_payment_methods' => 'boolean',
    ];
}
