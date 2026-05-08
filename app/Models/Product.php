<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'barcode',
        'sku',
        'name',
        'color',
        'design',
        'cost_price',
        'selling_price',
        'stock',
        'min_stock',
        'max_stock',
        'image',
        'purchase_unit',
        'pack_quantity',
        'profit_margin',
        'price_without_tax',
        'tax_rate',
        'final_price',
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
