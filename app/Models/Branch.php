<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'country',
        'state',
        'city',
        'address',
        'zip_code',
        'phone',
        'email',
        'is_active',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class)
                    ->withPivot('stock', 'min_stock', 'max_stock')
                    ->withTimestamps();
    }
}
