<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreQuantityTypeRequest;
use App\Http\Requests\UpdateQuantityTypeRequest;
use App\Models\QuantityType;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class QuantityTypeController extends Controller
{
    public function index(Request $request): View
    {
        $search = $this->searchTerm($request);
        $status = $request->input('status');

        $quantityTypes = QuantityType::query()
            ->withCount('shopProducts')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('quantity_type_name', 'like', "%{$search}%");
            })
            ->when(in_array($status, ['active', 'inactive'], true), function ($query) use ($status) {
                $query->where('is_active', $status === 'active');
            })
            ->orderBy('sort_order')
            ->orderBy('quantity_type_name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.quantity-types.index', [
            'quantityTypes' => $quantityTypes,
            'filters' => [
                'search' => $search,
                'status' => in_array($status, ['active', 'inactive'], true) ? $status : '',
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.quantity-types.create');
    }

    public function store(StoreQuantityTypeRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        QuantityType::create($data);

        return redirect()
            ->route('admin.quantity-types.index')
            ->with('status', 'Quantity type created successfully.');
    }

    public function edit(QuantityType $quantityType): View
    {
        return view('admin.quantity-types.edit', [
            'quantityType' => $quantityType,
        ]);
    }

    public function update(UpdateQuantityTypeRequest $request, QuantityType $quantityType): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $quantityType->update($data);

        return redirect()
            ->route('admin.quantity-types.index')
            ->with('status', 'Quantity type updated successfully.');
    }

    public function toggle(QuantityType $quantityType): RedirectResponse
    {
        $quantityType->update(['is_active' => ! $quantityType->is_active]);

        return back()->with('status', $quantityType->is_active ? 'Quantity type activated.' : 'Quantity type deactivated.');
    }

    private function searchTerm(Request $request): string
    {
        $search = $request->input('search');

        return is_string($search) ? trim($search) : '';
    }
}
