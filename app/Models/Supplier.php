<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'address',
    ];

    public function stockIns(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StockIn::class);
    }
}
