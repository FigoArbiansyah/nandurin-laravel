<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'uom_id',
        'sku',
        'name',
        'current_stock',
        'min_stock',
        'cost_price',
        'last_purchase_price',
    ];

    protected $casts = [
        'current_stock' => 'decimal:2',
        'min_stock' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'last_purchase_price' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    public function uom(): BelongsTo
    {
        return $this->belongsTo(UnitOfMeasure::class, 'uom_id');
    }

    public function stockInDetails(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StockInDetail::class, 'product_id');
    }

    public function stockOutDetails(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StockOutDetail::class, 'product_id');
    }
}
