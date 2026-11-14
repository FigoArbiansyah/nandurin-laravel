<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockOut extends Model
{
    protected $fillable = [
        'doc_no',
        'block_id',
        'user_id',
        'date',
        'total_cost',
        'purpose',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'total_cost' => 'decimal:2',
    ];

    public function block(): BelongsTo
    {
        return $this->belongsTo(Block::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(StockOutDetail::class, 'stock_out_id');
    }
}
