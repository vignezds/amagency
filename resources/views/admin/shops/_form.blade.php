@php
    $shop = $shop ?? null;
    $quantityTypes = $quantityTypes ?? collect();
    $activeDefault = $shop?->is_active ?? true;
    $activeChecked = old('is_active_present')
        ? (bool) old('is_active', false)
        : (bool) old('is_active', $activeDefault);
    $catalogMode = old('catalog_mode', $shop?->catalog_mode?->value ?? 'selected');
    $defaultQuantityTypeId = old('default_quantity_type_id', $shop?->default_quantity_type_id);
@endphp

<form method="POST" action="{{ $shop ? route('admin.shops.update', $shop) : route('admin.shops.store') }}" class="space-y-5">
    @csrf
    @if ($shop)
        @method('PUT')
    @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label for="shop_name" class="block text-sm font-bold text-green-900">Shop name <span class="text-red-600">*</span></label>
            <input
                id="shop_name"
                name="shop_name"
                type="text"
                value="{{ old('shop_name', $shop?->shop_name) }}"
                required
                maxlength="150"
                class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"
            >
        </div>

        <div>
            <label for="owner_name" class="block text-sm font-bold text-green-900">Owner name</label>
            <input
                id="owner_name"
                name="owner_name"
                type="text"
                value="{{ old('owner_name', $shop?->owner_name) }}"
                maxlength="150"
                class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"
            >
        </div>

        <div>
            <label for="mobile_number" class="block text-sm font-bold text-green-900">Mobile number</label>
            <input
                id="mobile_number"
                name="mobile_number"
                type="text"
                inputmode="tel"
                value="{{ old('mobile_number', $shop?->mobile_number) }}"
                maxlength="20"
                class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"
            >
        </div>

        <div>
            <label for="whatsapp_number" class="block text-sm font-bold text-green-900">WhatsApp number</label>
            <input
                id="whatsapp_number"
                name="whatsapp_number"
                type="text"
                inputmode="tel"
                value="{{ old('whatsapp_number', $shop?->whatsapp_number) }}"
                maxlength="20"
                class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"
            >
        </div>

        <div class="sm:col-span-2">
            <label for="address" class="block text-sm font-bold text-green-900">Address</label>
            <textarea
                id="address"
                name="address"
                rows="3"
                maxlength="1000"
                class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"
            >{{ old('address', $shop?->address) }}</textarea>
        </div>
    </div>

    <div class="grid gap-4 rounded-2xl bg-green-50 p-4 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <h3 class="text-sm font-extrabold uppercase tracking-wide text-green-900">Catalog</h3>
            <p class="mt-1 text-xs font-medium text-green-700">Choose whether this shop orders only selected products or every active product.</p>
        </div>

        <div>
            <label for="catalog_mode" class="block text-sm font-bold text-green-900">Catalog mode <span class="text-red-600">*</span></label>
            <select
                id="catalog_mode"
                name="catalog_mode"
                required
                class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"
            >
                <option value="selected" @selected($catalogMode === 'selected')>Selected products only</option>
                <option value="all" @selected($catalogMode === 'all')>All active products</option>
            </select>
            <p class="mt-1 text-xs font-medium text-green-600">
                Selected: only products added to this shop's catalog. All: every active product appears automatically, with optional overrides.
            </p>
        </div>

        <div>
            <label for="default_quantity_type_id" class="block text-sm font-bold text-green-900">Default quantity type</label>
            <select
                id="default_quantity_type_id"
                name="default_quantity_type_id"
                class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"
            >
                <option value="">None</option>
                @foreach ($quantityTypes as $quantityType)
                    <option value="{{ $quantityType->id }}" @selected((string) $defaultQuantityTypeId === (string) $quantityType->id)>
                        {{ $quantityType->quantity_type_name }}{{ $quantityType->is_active ? '' : ' (inactive)' }}
                    </option>
                @endforeach
            </select>
            <p class="mt-1 text-xs font-medium text-green-600">
                Required for "All active products". Used for products without a catalog override.
            </p>
        </div>
    </div>

    <label class="flex items-center gap-3 rounded-xl bg-green-50 px-4 py-3">
        <input type="hidden" name="is_active_present" value="1">
        <input
            type="checkbox"
            name="is_active"
            value="1"
            @checked($activeChecked)
            class="h-5 w-5 rounded border-green-300 text-green-700 focus:ring-green-600"
        >
        <span>
            <span class="block text-sm font-bold text-green-900">Active</span>
            <span class="block text-xs font-medium text-green-700">Inactive shops are hidden from the order builder.</span>
        </span>
    </label>

    <div class="flex flex-wrap items-center gap-3">
        <button type="submit" class="rounded-xl bg-green-900 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-green-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
            {{ $shop ? 'Save changes' : 'Create shop' }}
        </button>

        <a href="{{ route('admin.shops.index') }}" class="rounded-xl border border-green-200 bg-white px-5 py-2.5 text-sm font-bold text-green-900 transition hover:bg-green-50">
            Cancel
        </a>
    </div>
</form>
