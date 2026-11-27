<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreShopRequest;
use App\Http\Requests\UpdateShopRequest;
use App\Models\QuantityType;
use App\Models\Shop;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $search = $this->searchTerm($request);
        $status = $request->input('status');

        $shops = Shop::query()
            ->withCount('shopProducts')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('shop_name', 'like', "%{$search}%")
                        ->orWhere('owner_name', 'like', "%{$search}%")
                        ->orWhere('mobile_number', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['active', 'inactive'], true), function ($query) use ($status) {
                $query->where('is_active', $status === 'active');
            })
            ->orderBy('shop_name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.shops.index', [
            'shops' => $shops,
            'filters' => [
                'search' => $search,
                'status' => in_array($status, ['active', 'inactive'], true) ? $status : '',
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.shops.create', [
            'quantityTypes' => $this->quantityTypes(),
        ]);
    }

    public function store(StoreShopRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        Shop::create($data);

        return redirect()
            ->route('admin.shops.index')
            ->with('status', 'Shop created successfully.');
    }

    public function edit(Shop $shop): View
    {
        return view('admin.shops.edit', [
            'shop' => $shop,
            'quantityTypes' => $this->quantityTypes(),
        ]);
    }

    public function update(UpdateShopRequest $request, Shop $shop): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $shop->update($data);

        return redirect()
            ->route('admin.shops.index')
            ->with('status', 'Shop updated successfully.');
    }

    public function toggle(Shop $shop): RedirectResponse
    {
        $shop->update(['is_active' => ! $shop->is_active]);

        return back()->with('status', $shop->is_active ? 'Shop activated.' : 'Shop deactivated.');
    }

    private function searchTerm(Request $request): string
    {
        $search = $request->input('search');

        return is_string($search) ? trim($search) : '';
    }

    /**
     * @return Collection<int, QuantityType>
     */
    private function quantityTypes(): Collection
    {
        return QuantityType::query()
            ->orderBy('sort_order')
            ->orderBy('quantity_type_name')
            ->get(['id', 'quantity_type_name', 'is_active']);
    }
}
