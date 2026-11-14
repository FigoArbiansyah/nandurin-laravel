<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockOutDetail extends Model
{
    protected $fillable = [
        'stock_out_id',
        'product_id',
        'uom_id',
        'qty',
        'conversion_factor',
        'base_qty',
        'unit_cost',
        'subtotal_cost',
    ];

    protected $casts = [
        'qty' => 'decimal:2',
        'conversion_factor' => 'decimal:6',
        'base_qty' => 'decimal:4',
        'unit_cost' => 'decimal:2',
        'subtotal_cost' => 'decimal:2',
    ];

    public function stockOut(): BelongsTo
    {
        return $this->belongsTo(StockOut::class, 'stock_out_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function uom(): BelongsTo
    {
        return $this->belongsTo(UnitOfMeasure::class, 'uom_id');
    }
}
