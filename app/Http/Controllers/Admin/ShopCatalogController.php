<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreShopProductRequest;
use App\Http\Requests\UpdateShopCatalogRequest;
use App\Models\Product;
use App\Models\QuantityType;
use App\Models\Shop;
use App\Models\ShopProduct;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ShopCatalogController extends Controller
{
    public function index(Shop $shop): View
    {
        $shop->load([
            'defaultQuantityType:id,quantity_type_name',
            'shopProducts' => fn ($query) => $query
                ->with(['product.category', 'quantityType'])
                ->orderBy('sort_order')
                ->orderBy('id'),
        ]);

        $assignedProductIds = $shop->shopProducts->pluck('product_id');

        return view('admin.catalog.index', [
            'shop' => $shop,
            'isAllMode' => $shop->showsAllProducts(),
            'availableProducts' => Product::query()
                ->with('category')
                ->where('is_active', true)
                ->whereNotIn('id', $assignedProductIds)
                ->orderBy('product_name')
                ->get(),
            'quantityTypes' => QuantityType::query()
                ->orderBy('sort_order')
                ->orderBy('quantity_type_name')
                ->get(),
        ]);
    }

    public function store(StoreShopProductRequest $request, Shop $shop): RedirectResponse
    {
        $data = $request->validated();
        $data['is_available'] = $request->boolean('is_available');

        $shop->shopProducts()->create($data);

        return redirect()
            ->route('admin.shops.catalog.index', $shop)
            ->with('status', 'Product added to the shop catalog.');
    }

    public function update(UpdateShopCatalogRequest $request, Shop $shop): RedirectResponse
    {
        $mappings = $request->validated('mappings');
        $shopProducts = $shop->shopProducts()
            ->whereIn('id', array_keys($mappings))
            ->get()
            ->keyBy('id');

        DB::transaction(function () use ($mappings, $shopProducts) {
            foreach ($mappings as $id => $data) {
                $shopProduct = $shopProducts->get($id);

                if (! $shopProduct) {
                    continue;
                }

                $shopProduct->update([
                    'quantity_type_id' => $data['quantity_type_id'],
                    'price' => $data['price'] ?? null,
                    'sort_order' => $data['sort_order'],
                    'is_available' => (bool) ($data['is_available'] ?? false),
                ]);
            }
        });

        return redirect()
            ->route('admin.shops.catalog.index', $shop)
            ->with('status', 'Shop catalog updated.');
    }

    public function destroy(Shop $shop, ShopProduct $shopProduct): RedirectResponse
    {
        $this->ensureBelongsToShop($shop, $shopProduct);

        $shopProduct->delete();

        return redirect()
            ->route('admin.shops.catalog.index', $shop)
            ->with('status', 'Product removed from the shop catalog.');
    }

    private function ensureBelongsToShop(Shop $shop, ShopProduct $shopProduct): void
    {
        abort_unless($shopProduct->shop_id === $shop->id, 404);
    }
}
