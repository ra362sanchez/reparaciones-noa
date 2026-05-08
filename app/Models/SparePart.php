<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SparePart extends Model
{
    protected $fillable = [
        'category_id',
        'barcode',
        'sku',
        'name',
        'brand',
        'compatible_model',
        'quality',
        'color',
        'cost_price',
        'selling_price',
        'stock',
        'min_stock',
        'max_stock',
        'image',
        'notes',
        'status',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function branches()
    {
        return $this->belongsToMany(Branch::class)
                    ->withPivot('stock', 'min_stock', 'max_stock')
                    ->withTimestamps();
    }
}
