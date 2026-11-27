<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShopProduct extends Model
{
    protected $fillable = [
        'shop_id',
        'product_id',
        'quantity_type_id',
        'price',
        'sort_order',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'shop_id' => 'integer',
            'product_id' => 'integer',
            'quantity_type_id' => 'integer',
            'price' => 'decimal:2',
            'sort_order' => 'integer',
            'is_available' => 'boolean',
        ];
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function quantityType(): BelongsTo
    {
        return $this->belongsTo(QuantityType::class);
    }
}
