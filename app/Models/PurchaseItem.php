<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_id',
        'product_id',
        'qty',
        'purchase_unit',
        'base_qty',
        'buy_price',
        'subtotal',
    ];

    protected $casts = [
        'qty' => 'decimal:3',
        'base_qty' => 'decimal:3',
        'buy_price' => 'decimal:0',
        'subtotal' => 'decimal:0',
    ];

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function getUnitNameAttribute(): string
    {
        if ($this->purchase_unit === 'alt') {
            return $this->product?->altUnit?->name ?? 'Grosir';
        }

        return $this->product?->unit?->abbreviation
            ?? $this->product?->unit?->name
            ?? 'Pcs';
    }

    public function getFormattedQtyAttribute(): string
    {
        $clean = rtrim(rtrim(number_format((float) $this->qty, 3, '.', ''), '0'), '.');

        return ($clean === '' ? '0' : $clean) . ' ' . $this->unit_name;
    }

    public function getFormattedBaseQtyAttribute(): string
    {
        $clean = rtrim(rtrim(number_format((float) $this->base_qty, 3, '.', ''), '0'), '.');
        $baseUnit = $this->product?->unit?->abbreviation ?? $this->product?->unit?->name ?? 'Pcs';

        return ($clean === '' ? '0' : $clean) . ' ' . $baseUnit;
    }
}
