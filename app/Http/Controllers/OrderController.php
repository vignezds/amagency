<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\QuantityType;
use App\Models\Shop;
use App\Models\ShopProduct;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class OrderController extends Controller
{
    public function create(): View
    {
        $shops = Shop::query()
            ->where('is_active', true)
            ->orderBy('shop_name')
            ->get(['id', 'shop_name', 'catalog_mode', 'default_quantity_type_id']);

        $quantityTypes = QuantityType::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('quantity_type_name')
            ->get(['id', 'quantity_type_name', 'abbreviation']);

        $activeProducts = Product::query()
            ->where('is_active', true)
            ->orderBy('product_name')
            ->get(['id', 'product_name']);

        $mappingsByShop = ShopProduct::query()
            ->whereIn('shop_id', $shops->pluck('id'))
            ->with('product:id,product_name,is_active')
            ->get(['id', 'shop_id', 'product_id', 'quantity_type_id', 'price', 'sort_order', 'is_available'])
            ->groupBy('shop_id');

        $activeQuantityTypeIds = $quantityTypes
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $fallbackQuantityTypeId = $quantityTypes->first()?->id;

        $shopProducts = $shops->mapWithKeys(fn (Shop $shop) => [
            $shop->id => $this->catalogForShop(
                $shop,
                $mappingsByShop->get($shop->id, collect()),
                $activeProducts,
                $activeQuantityTypeIds,
                $fallbackQuantityTypeId,
            ),
        ]);

        return view('orders.create', [
            'shops' => $shops,
            'quantityTypes' => $quantityTypes,
            'shopProducts' => $shopProducts,
            'orderDateTime' => now()->format('d M Y, g:i A'),
        ]);
    }

    /**
     * @param  Collection<int, ShopProduct>  $mappings
     * @param  Collection<int, Product>  $activeProducts
     * @param  array<int, int>  $activeQuantityTypeIds
     */
    private function catalogForShop(
        Shop $shop,
        Collection $mappings,
        Collection $activeProducts,
        array $activeQuantityTypeIds,
        ?int $fallbackQuantityTypeId,
    ): Collection {
        $mappingsByProduct = $mappings->keyBy('product_id');

        if (! $shop->showsAllProducts()) {
            return $mappingsByProduct
                ->filter(fn (ShopProduct $mapping) => $mapping->is_available
                    && $mapping->product?->is_active
                    && in_array((int) $mapping->quantity_type_id, $activeQuantityTypeIds, true))
                ->map(fn (ShopProduct $mapping) => $this->catalogEntry(
                    $mapping->product_id,
                    $mapping->product->product_name,
                    (int) $mapping->quantity_type_id,
                    $mapping->price,
                    $mapping->sort_order,
                ))
                ->sortBy(fn (array $entry) => $entry['_sort'])
                ->map(fn (array $entry) => $this->withoutSortKey($entry))
                ->values();
        }

        $defaultQuantityTypeId = (int) $shop->default_quantity_type_id;

        if (! in_array($defaultQuantityTypeId, $activeQuantityTypeIds, true)) {
            $defaultQuantityTypeId = $fallbackQuantityTypeId;
        }

        return $activeProducts
            ->map(function (Product $product) use ($mappingsByProduct, $defaultQuantityTypeId, $activeQuantityTypeIds): ?array {
                $mapping = $mappingsByProduct->get($product->id);

                if ($mapping !== null && ! $mapping->is_available) {
                    return null;
                }

                $quantityTypeId = $mapping !== null
                    && in_array((int) $mapping->quantity_type_id, $activeQuantityTypeIds, true)
                    ? (int) $mapping->quantity_type_id
                    : $defaultQuantityTypeId;

                if ($quantityTypeId === null) {
                    return null;
                }

                return $this->catalogEntry(
                    $product->id,
                    $product->product_name,
                    $quantityTypeId,
                    $mapping?->price,
                    $mapping?->sort_order ?? 100000,
                );
            })
            ->filter()
            ->sortBy(fn (array $entry) => $entry['_sort'])
            ->map(fn (array $entry) => $this->withoutSortKey($entry))
            ->values();
    }

    private function catalogEntry(int $id, string $name, int $quantityTypeId, ?string $price, int $sortOrder): array
    {
        return [
            'id' => $id,
            'name' => $name,
            'quantity_type_id' => $quantityTypeId,
            'price' => $price,
            '_sort' => sprintf('%010d %s', $sortOrder, $name),
        ];
    }

    private function withoutSortKey(array $entry): array
    {
        unset($entry['_sort']);

        return $entry;
    }
}
