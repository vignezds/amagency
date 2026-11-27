@php
    $category = $category ?? null;
    $activeDefault = $category?->is_active ?? true;
    $activeChecked = old('is_active_present')
        ? (bool) old('is_active', false)
        : (bool) old('is_active', $activeDefault);
@endphp

<form method="POST" action="{{ $category ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="space-y-5">
    @csrf
    @if ($category)
        @method('PUT')
    @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="category_name" class="block text-sm font-bold text-green-900">Category name <span class="text-red-600">*</span></label>
            <input
                id="category_name"
                name="category_name"
                type="text"
                value="{{ old('category_name', $category?->category_name) }}"
                required
                maxlength="100"
                class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"
            >
            <p class="mt-1 text-xs font-medium text-green-600">The slug is generated automatically from the name.</p>
        </div>

        <div>
            <label for="sort_order" class="block text-sm font-bold text-green-900">Sort order <span class="text-red-600">*</span></label>
            <input
                id="sort_order"
                name="sort_order"
                type="number"
                min="0"
                step="1"
                value="{{ old('sort_order', $category?->sort_order ?? 0) }}"
                required
                class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"
            >
        </div>

        <div class="sm:col-span-2">
            <label for="description" class="block text-sm font-bold text-green-900">Description</label>
            <textarea
                id="description"
                name="description"
                rows="3"
                maxlength="1000"
                class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"
            >{{ old('description', $category?->description) }}</textarea>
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
            <span class="block text-xs font-medium text-green-700">Inactive categories stay in the database but are hidden from selection.</span>
        </span>
    </label>

    <div class="flex flex-wrap items-center gap-3">
        <button type="submit" class="rounded-xl bg-green-900 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-green-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
            {{ $category ? 'Save changes' : 'Create category' }}
        </button>

        <a href="{{ route('admin.categories.index') }}" class="rounded-xl border border-green-200 bg-white px-5 py-2.5 text-sm font-bold text-green-900 transition hover:bg-green-50">
            Cancel
        </a>
    </div>
</form>
