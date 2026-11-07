<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Block extends Model
{
    protected $fillable = [
        'name',
        'division',
        'area_ha',
        'crop_type',
    ];

    protected $casts = [
        'area_ha' => 'decimal:2',
    ];

    public function stockOuts(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StockOut::class);
    }
}
