@php
    $quantityType = $quantityType ?? null;
    $activeDefault = $quantityType?->is_active ?? true;
    $activeChecked = old('is_active_present')
        ? (bool) old('is_active', false)
        : (bool) old('is_active', $activeDefault);
@endphp

<form method="POST" action="{{ $quantityType ? route('admin.quantity-types.update', $quantityType) : route('admin.quantity-types.store') }}" class="space-y-5">
    @csrf
    @if ($quantityType)
        @method('PUT')
    @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="quantity_type_name" class="block text-sm font-bold text-green-900">Quantity type name <span class="text-red-600">*</span></label>
            <input
                id="quantity_type_name"
                name="quantity_type_name"
                type="text"
                value="{{ old('quantity_type_name', $quantityType?->quantity_type_name) }}"
                required
                maxlength="50"
                class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"
            >
        </div>

        <div>
            <label for="abbreviation" class="block text-sm font-bold text-green-900">Abbreviation</label>
            <input
                id="abbreviation"
                name="abbreviation"
                type="text"
                value="{{ old('abbreviation', $quantityType?->abbreviation) }}"
                maxlength="15"
                class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"
            >
            <p class="mt-1 text-xs font-medium text-green-600">Optional short label, such as pc, box or pack.</p>
        </div>

        <div>
            <label for="sort_order" class="block text-sm font-bold text-green-900">Sort order <span class="text-red-600">*</span></label>
            <input
                id="sort_order"
                name="sort_order"
                type="number"
                min="0"
                step="1"
                value="{{ old('sort_order', $quantityType?->sort_order ?? 0) }}"
                required
                class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"
            >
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
            <span class="block text-xs font-medium text-green-700">Inactive quantity types are hidden from the order builder.</span>
        </span>
    </label>

    <div class="flex flex-wrap items-center gap-3">
        <button type="submit" class="rounded-xl bg-green-900 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-green-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
            {{ $quantityType ? 'Save changes' : 'Create quantity type' }}
        </button>

        <a href="{{ route('admin.quantity-types.index') }}" class="rounded-xl border border-green-200 bg-white px-5 py-2.5 text-sm font-bold text-green-900 transition hover:bg-green-50">
            Cancel
        </a>
    </div>
</form>
