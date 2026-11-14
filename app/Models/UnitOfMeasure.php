<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UnitOfMeasure extends Model
{
    protected $table = 'units_of_measure';

    protected $fillable = [
        'code',
        'name',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'uom_id');
    }

    public function productUomConversions(): HasMany
    {
        return $this->hasMany(ProductUomConversion::class, 'uom_id');
    }

    public function stockInDetails(): HasMany
    {
        return $this->hasMany(StockInDetail::class, 'uom_id');
    }

    public function stockOutDetails(): HasMany
    {
        return $this->hasMany(StockOutDetail::class, 'uom_id');
    }
}
