<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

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
        'current_stock' => 'decimal:4',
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

    public function uomConversions(): HasMany
    {
        return $this->hasMany(ProductUomConversion::class, 'product_id');
    }

    public function stockInDetails(): HasMany
    {
        return $this->hasMany(StockInDetail::class, 'product_id');
    }

    public function stockOutDetails(): HasMany
    {
        return $this->hasMany(StockOutDetail::class, 'product_id');
    }

    /**
     * Resolve the multiplier to convert a given UOM into this product's base UOM.
     */
    public function resolveConversionFactor(?int $uomId): float
    {
        if (! $uomId || $uomId === (int) $this->uom_id) {
            return 1.0;
        }

        $conversion = $this->relationLoaded('uomConversions')
            ? $this->uomConversions->firstWhere('uom_id', $uomId)
            : $this->uomConversions()->where('uom_id', $uomId)->first();

        if (! $conversion) {
            throw ValidationException::withMessages([
                'items' => ["Satuan yang dipilih tidak terdaftar untuk produk '{$this->name}'."],
            ]);
        }

        return (float) $conversion->conversion_factor;
    }

    /**
     * Determine whether this product already has stock-in or stock-out history.
     */
    public function hasStockTransactions(): bool
    {
        return $this->stockInDetails()->exists() || $this->stockOutDetails()->exists();
    }

    /**
     * Build the list of selectable UOM options (base UOM + configured conversions).
     *
     * @return array<int, array{id: int, code: string, name: string, factor: float, is_base: bool}>
     */
    public function getAvailableUomsAttribute(): array
    {
        $options = [];

        if ($this->uom) {
            $options[] = [
                'id' => (int) $this->uom->id,
                'code' => $this->uom->code,
                'name' => $this->uom->name,
                'factor' => 1.0,
                'is_base' => true,
            ];
        }

        foreach ($this->uomConversions as $conversion) {
            if (! $conversion->uom || (int) $conversion->uom_id === (int) $this->uom_id) {
                continue;
            }

            $options[] = [
                'id' => (int) $conversion->uom->id,
                'code' => $conversion->uom->code,
                'name' => $conversion->uom->name,
                'factor' => (float) $conversion->conversion_factor,
                'is_base' => false,
            ];
        }

        return $options;
    }
}
