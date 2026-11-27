@extends('layouts.admin')

@section('title', 'Catalog — '.$shop->shop_name)
@section('heading', 'Shop catalog')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-green-700">Shop catalog</p>
            <h2 class="text-2xl font-extrabold tracking-tight text-green-950">{{ $shop->shop_name }}</h2>
            <p class="mt-1 text-sm font-medium text-green-700">
                {{ $shop->owner_name ?: 'No owner' }}
                @if ($shop->mobile_number)
                    · {{ $shop->mobile_number }}
                @endif
                ·
                @if ($shop->is_active)
                    <span class="font-bold text-green-800">Active shop</span>
                @else
                    <span class="font-bold text-red-700">Inactive shop</span>
                @endif
            </p>
            <p class="mt-2">
                @if ($isAllMode)
                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-800">All active products</span>
                @else
                    <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-bold text-green-700 ring-1 ring-green-200">Selected products only</span>
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.shops.edit', $shop) }}" class="rounded-xl border border-green-200 bg-white px-4 py-2.5 text-sm font-bold text-green-900 transition hover:bg-green-50">
                Edit shop
            </a>
            <a href="{{ route('admin.shops.index') }}" class="rounded-xl border border-green-200 bg-white px-4 py-2.5 text-sm font-bold text-green-900 transition hover:bg-green-50">
                Back to shops
            </a>
        </div>
    </div>

    @if ($isAllMode)
        <div class="mb-5 rounded-3xl bg-green-900 p-4 text-green-50 shadow-sm sm:p-5">
            <p class="text-sm font-extrabold uppercase tracking-wide text-green-300">Automatic catalog</p>
            <p class="mt-1 text-sm font-medium text-green-100">
                Every active product appears on the order page for this shop. Add an override below only to change a product's quantity type, price or sort order, or to exclude it.
            </p>
            <p class="mt-2 text-sm font-medium text-green-100">
                Default quantity type:
                <span class="font-bold text-white">{{ $shop->defaultQuantityType?->quantity_type_name ?? 'Not set' }}</span>
            </p>
        </div>
    @endif

    <section class="rounded-3xl bg-white p-4 shadow-sm ring-1 ring-green-900/5 sm:p-6">
        <h3 class="text-lg font-extrabold text-green-950">{{ $isAllMode ? 'Add a product override' : 'Add product to catalog' }}</h3>
        <p class="mt-1 text-sm font-medium text-green-700">
            {{ $isAllMode
                ? 'Override the quantity type, price, order or availability for one product. Products without an override use the shop default quantity type.'
                : 'Assign an active product, its default quantity type and price.' }}
        </p>

        @if ($availableProducts->isEmpty())
            <p class="mt-4 rounded-xl bg-green-50 px-4 py-3 text-sm font-medium text-green-800">
                {{ $isAllMode
                    ? 'Every active product already has an override. Edit the overrides below, or create a new product to add more.'
                    : 'Every active product is already in this catalog. Create a new product or activate an existing one to add more.' }}
            </p>
        @else
            <form method="POST" action="{{ route('admin.shops.catalog.store', $shop) }}" class="mt-4 grid gap-3 lg:grid-cols-[1.5fr_1fr_7rem_5rem_9rem_auto] lg:items-end">
                @csrf

                <div>
                    <label for="product_id" class="block text-sm font-bold text-green-900">Product <span class="text-red-600">*</span></label>
                    <select id="product_id" name="product_id" required class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30">
                        <option value="">Select a product</option>
                        @foreach ($availableProducts as $product)
                            <option value="{{ $product->id }}" @selected((string) old('product_id') === (string) $product->id)>
                                {{ $product->product_name }}{{ $product->category ? ' — '.$product->category->category_name : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="quantity_type_id" class="block text-sm font-bold text-green-900">Quantity type <span class="text-red-600">*</span></label>
                    <select id="quantity_type_id" name="quantity_type_id" required class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30">
                        <option value="">Select</option>
                        @foreach ($quantityTypes->where('is_active', true) as $quantityType)
                            <option value="{{ $quantityType->id }}" @selected((string) old('quantity_type_id') === (string) $quantityType->id)>
                                {{ $quantityType->quantity_type_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="price" class="block text-sm font-bold text-green-900">Price</label>
                    <input
                        id="price"
                        name="price"
                        type="number"
                        step="0.01"
                        min="0"
                        value="{{ old('price') }}"
                        placeholder="0.00"
                        class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"
                    >
                </div>

                <div>
                    <label for="sort_order" class="block text-sm font-bold text-green-900">Sort</label>
                    <input
                        id="sort_order"
                        name="sort_order"
                        type="number"
                        min="0"
                        step="1"
                        value="{{ old('sort_order', 0) }}"
                        required
                        class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"
                    >
                </div>

                <div>
                    <label for="is_available" class="block text-sm font-bold text-green-900">Availability</label>
                    <select id="is_available" name="is_available" class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30">
                        <option value="1" @selected(old('is_available', '1') === '1')>Available</option>
                        <option value="0" @selected(old('is_available') === '0')>{{ $isAllMode ? 'Excluded' : 'Unavailable' }}</option>
                    </select>
                </div>

                <button type="submit" class="rounded-xl bg-green-900 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-green-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
                    Add product
                </button>
            </form>
        @endif
    </section>

    <section class="mt-5 rounded-3xl bg-white p-4 shadow-sm ring-1 ring-green-900/5 sm:p-6">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h3 class="text-lg font-extrabold text-green-950">
                    {{ $isAllMode ? 'Product overrides' : 'Catalog products' }} ({{ $shop->shopProducts->count() }})
                </h3>
                <p class="mt-1 text-sm font-medium text-green-700">
                    {{ $isAllMode
                        ? 'Products without an override use the shop default quantity type. Set an override to Excluded to hide that product from this shop.'
                        : 'Update quantity type, price, order and availability for this shop.' }}
                </p>
            </div>
            <p class="text-xs font-semibold text-green-600">Prices are for admin reference; the order message stays price-free.</p>
        </div>

        @if ($shop->shopProducts->isEmpty())
            <p class="mt-4 rounded-xl bg-green-50 px-4 py-3 text-sm font-medium text-green-800">
                {{ $isAllMode
                    ? 'No overrides yet. Every active product already appears on the order page using the shop default quantity type.'
                    : 'No products in this catalog yet. Use the form above to add the first product.' }}
            </p>
        @else
            <form method="POST" action="{{ route('admin.shops.catalog.update', $shop) }}" class="mt-4">
                @csrf
                @method('PUT')

                <div class="space-y-3">
                    @foreach ($shop->shopProducts as $mapping)
                        <div class="rounded-2xl bg-green-50/70 p-3 ring-1 ring-green-900/5">
                            <div class="grid gap-3 lg:grid-cols-[1.4fr_1fr_7rem_5rem_9rem_auto] lg:items-end">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-green-950">{{ $mapping->product->product_name }}</p>
                                    <p class="truncate text-xs font-medium text-green-600">
                                        {{ $mapping->product->category?->category_name ?? 'No category' }}
                                        · {{ $mapping->product->sku ?: 'No SKU' }}
                                    </p>
                                </div>

                                <div>
                                    <label for="mapping-{{ $mapping->id }}-quantity-type" class="block text-xs font-bold uppercase tracking-wide text-green-700">Quantity type</label>
                                    <select
                                        id="mapping-{{ $mapping->id }}-quantity-type"
                                        name="mappings[{{ $mapping->id }}][quantity_type_id]"
                                        required
                                        class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"
                                    >
                                        @foreach ($quantityTypes as $quantityType)
                                            <option value="{{ $quantityType->id }}" @selected((string) old("mappings.{$mapping->id}.quantity_type_id", $mapping->quantity_type_id) === (string) $quantityType->id)>
                                                {{ $quantityType->quantity_type_name }}{{ $quantityType->is_active ? '' : ' (inactive)' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label for="mapping-{{ $mapping->id }}-price" class="block text-xs font-bold uppercase tracking-wide text-green-700">Price</label>
                                    <input
                                        id="mapping-{{ $mapping->id }}-price"
                                        name="mappings[{{ $mapping->id }}][price]"
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        value="{{ old("mappings.{$mapping->id}.price", $mapping->price) }}"
                                        class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"
                                    >
                                </div>

                                <div>
                                    <label for="mapping-{{ $mapping->id }}-sort" class="block text-xs font-bold uppercase tracking-wide text-green-700">Sort</label>
                                    <input
                                        id="mapping-{{ $mapping->id }}-sort"
                                        name="mappings[{{ $mapping->id }}][sort_order]"
                                        type="number"
                                        min="0"
                                        step="1"
                                        value="{{ old("mappings.{$mapping->id}.sort_order", $mapping->sort_order) }}"
                                        required
                                        class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"
                                    >
                                </div>

                                <div>
                                    <label for="mapping-{{ $mapping->id }}-available" class="block text-xs font-bold uppercase tracking-wide text-green-700">Availability</label>
                                    <select
                                        id="mapping-{{ $mapping->id }}-available"
                                        name="mappings[{{ $mapping->id }}][is_available]"
                                        class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"
                                    >
                                        <option value="1" @selected((string) old("mappings.{$mapping->id}.is_available", $mapping->is_available ? '1' : '0') === '1')>Available</option>
                                        <option value="0" @selected((string) old("mappings.{$mapping->id}.is_available", $mapping->is_available ? '1' : '0') === '0')>{{ $isAllMode ? 'Excluded' : 'Unavailable' }}</option>
                                    </select>
                                </div>

                                <div class="flex items-center lg:justify-end">
                                    <button
                                        type="submit"
                                        form="delete-mapping-{{ $mapping->id }}"
                                        class="rounded-lg bg-red-50 px-3 py-2 text-xs font-bold text-red-700 transition hover:bg-red-100"
                                        onclick="return confirm('Remove this product from the shop catalog?')"
                                    >
                                        Remove
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <button type="submit" class="rounded-xl bg-green-900 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-green-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
                        Save catalog changes
                    </button>
                    <a href="{{ route('admin.shops.index') }}" class="rounded-xl border border-green-200 bg-white px-5 py-2.5 text-sm font-bold text-green-900 transition hover:bg-green-50">
                        Cancel
                    </a>
                </div>
            </form>

            @foreach ($shop->shopProducts as $mapping)
                <form id="delete-mapping-{{ $mapping->id }}" method="POST" action="{{ route('admin.shops.catalog.destroy', [$shop, $mapping]) }}" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
        @endif
    </section>
@endsection
