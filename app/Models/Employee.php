<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'category_id',
        'surname',
        'name',
        'curp',
        'rfc',
        'address',
        'email',
        'mobile_phone',
        'phone',
    ];

    public function category()
    {
        return $this->belongsTo(EmployeeCategory::class, 'category_id');
    }
}
