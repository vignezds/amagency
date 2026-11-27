<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\QuantityType;
use App\Models\Shop;
use App\Models\ShopProduct;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            [
                'label' => 'Shops',
                'value' => Shop::count(),
                'detail' => Shop::where('is_active', true)->count().' active',
                'route' => route('admin.shops.index'),
            ],
            [
                'label' => 'Products',
                'value' => Product::count(),
                'detail' => Product::where('is_active', true)->count().' active',
                'route' => route('admin.products.index'),
            ],
            [
                'label' => 'Categories',
                'value' => Category::count(),
                'detail' => Category::where('is_active', true)->count().' active',
                'route' => route('admin.categories.index'),
            ],
            [
                'label' => 'Quantity types',
                'value' => QuantityType::count(),
                'detail' => QuantityType::where('is_active', true)->count().' active',
                'route' => route('admin.quantity-types.index'),
            ],
            [
                'label' => 'Catalog entries',
                'value' => ShopProduct::count(),
                'detail' => ShopProduct::where('is_available', true)->count().' available',
                'route' => route('admin.shops.index'),
            ],
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentShops' => Shop::query()->latest()->take(5)->get(),
        ]);
    }
}
