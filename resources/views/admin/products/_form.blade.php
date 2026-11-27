@php
    $product = $product ?? null;
    $activeDefault = $product?->is_active ?? true;
    $activeChecked = old('is_active_present')
        ? (bool) old('is_active', false)
        : (bool) old('is_active', $activeDefault);
@endphp

<form method="POST" action="{{ $product ? route('admin.products.update', $product) : route('admin.products.store') }}" class="space-y-5">
    @csrf
    @if ($product)
        @method('PUT')
    @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label for="product_name" class="block text-sm font-bold text-green-900">Product name <span class="text-red-600">*</span></label>
            <input
                id="product_name"
                name="product_name"
                type="text"
                value="{{ old('product_name', $product?->product_name) }}"
                required
                maxlength="180"
                class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"
            >
        </div>

        <div>
            <label for="category_id" class="block text-sm font-bold text-green-900">Category <span class="text-red-600">*</span></label>
            <select
                id="category_id"
                name="category_id"
                required
                class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"
            >
                <option value="">Select a category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('category_id', $product?->category_id) === (string) $category->id)>
                        {{ $category->category_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="sku" class="block text-sm font-bold text-green-900">SKU</label>
            <input
                id="sku"
                name="sku"
                type="text"
                value="{{ old('sku', $product?->sku) }}"
                maxlength="100"
                class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"
            >
            <p class="mt-1 text-xs font-medium text-green-600">Optional, but must be unique when provided.</p>
        </div>

        <div class="sm:col-span-2">
            <label for="description" class="block text-sm font-bold text-green-900">Description</label>
            <textarea
                id="description"
                name="description"
                rows="3"
                maxlength="2000"
                class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"
            >{{ old('description', $product?->description) }}</textarea>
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
            <span class="block text-xs font-medium text-green-700">Inactive products cannot be added to shop catalogs.</span>
        </span>
    </label>

    <div class="flex flex-wrap items-center gap-3">
        <button type="submit" class="rounded-xl bg-green-900 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-green-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
            {{ $product ? 'Save changes' : 'Create product' }}
        </button>

        <a href="{{ route('admin.products.index') }}" class="rounded-xl border border-green-200 bg-white px-5 py-2.5 text-sm font-bold text-green-900 transition hover:bg-green-50">
            Cancel
        </a>
    </div>
</form>
