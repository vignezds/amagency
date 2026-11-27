<?php

namespace App\Models;

use App\Enums\CatalogMode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shop extends Model
{
    protected $fillable = [
        'shop_name',
        'owner_name',
        'mobile_number',
        'whatsapp_number',
        'address',
        'catalog_mode',
        'default_quantity_type_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'catalog_mode' => CatalogMode::class,
            'default_quantity_type_id' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function shopProducts(): HasMany
    {
        return $this->hasMany(ShopProduct::class);
    }

    public function defaultQuantityType(): BelongsTo
    {
        return $this->belongsTo(QuantityType::class, 'default_quantity_type_id');
    }

    public function showsAllProducts(): bool
    {
        return $this->catalog_mode === CatalogMode::All;
    }
}
