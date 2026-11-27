@extends('layouts.admin')

@section('title', 'Quantity types')
@section('heading', 'Quantity types')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-green-700">Master data</p>
            <h2 class="text-2xl font-extrabold tracking-tight text-green-950">Quantity types</h2>
            <p class="mt-1 text-sm font-medium text-green-700">Units used for order lines, such as piece, box or pack.</p>
        </div>

        <a href="{{ route('admin.quantity-types.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-900 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-green-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="h-5 w-5" aria-hidden="true">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Add quantity type
        </a>
    </div>

    <section class="rounded-3xl bg-white p-4 shadow-sm ring-1 ring-green-900/5 sm:p-6">
        <form method="GET" action="{{ route('admin.quantity-types.index') }}" class="grid gap-3 sm:grid-cols-[1fr_9rem_auto_auto] sm:items-end">
            <div>
                <label for="search" class="block text-sm font-bold text-green-900">Search</label>
                <input
                    id="search"
                    name="search"
                    type="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Quantity type name"
                    class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"
                >
            </div>

            <div>
                <label for="status" class="block text-sm font-bold text-green-900">Status</label>
                <select id="status" name="status" class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-sm text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30">
                    <option value="">All</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>Active</option>
                    <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Inactive</option>
                </select>
            </div>

            <button type="submit" class="rounded-xl bg-green-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-green-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
                Filter
            </button>

            <a href="{{ route('admin.quantity-types.index') }}" class="rounded-xl border border-green-200 bg-white px-4 py-2.5 text-center text-sm font-bold text-green-900 transition hover:bg-green-50">
                Reset
            </a>
        </form>

        <div class="mt-5 overflow-x-auto">
            <table class="min-w-full divide-y divide-green-900/10 text-left text-sm">
                <thead>
                    <tr>
                        <th scope="col" class="px-3 py-3 text-xs font-bold uppercase tracking-wide text-green-700">Quantity type</th>
                        <th scope="col" class="px-3 py-3 text-xs font-bold uppercase tracking-wide text-green-700">Abbreviation</th>
                        <th scope="col" class="px-3 py-3 text-xs font-bold uppercase tracking-wide text-green-700">Catalog entries</th>
                        <th scope="col" class="px-3 py-3 text-xs font-bold uppercase tracking-wide text-green-700">Sort</th>
                        <th scope="col" class="px-3 py-3 text-xs font-bold uppercase tracking-wide text-green-700">Status</th>
                        <th scope="col" class="px-3 py-3 text-right text-xs font-bold uppercase tracking-wide text-green-700">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-green-900/5">
                    @forelse ($quantityTypes as $quantityType)
                        <tr class="align-top">
                            <td class="px-3 py-3 font-bold text-green-950">{{ $quantityType->quantity_type_name }}</td>
                            <td class="px-3 py-3 font-mono text-xs text-green-700">{{ $quantityType->abbreviation ?: '—' }}</td>
                            <td class="px-3 py-3 text-green-800">{{ $quantityType->shop_products_count }}</td>
                            <td class="px-3 py-3 text-green-800">{{ $quantityType->sort_order }}</td>
                            <td class="px-3 py-3">
                                @if ($quantityType->is_active)
                                    <span class="inline-flex rounded-full bg-green-100 px-2.5 py-1 text-xs font-bold text-green-800">Active</span>
                                @else
                                    <span class="inline-flex rounded-full bg-red-50 px-2.5 py-1 text-xs font-bold text-red-700">Inactive</span>
                                @endif
                            </td>
                            <td class="px-3 py-3">
                                <div class="flex flex-wrap items-center justify-end gap-2">
                                    <a href="{{ route('admin.quantity-types.edit', $quantityType) }}" class="rounded-lg border border-green-200 bg-white px-3 py-1.5 text-xs font-bold text-green-900 transition hover:bg-green-50">Edit</a>

                                    <form method="POST" action="{{ route('admin.quantity-types.toggle', $quantityType) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-bold transition {{ $quantityType->is_active ? 'bg-red-50 text-red-700 hover:bg-red-100' : 'bg-green-100 text-green-800 hover:bg-green-200' }}">
                                            {{ $quantityType->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-10 text-center text-sm font-medium text-green-700">
                                No quantity types found. <a href="{{ route('admin.quantity-types.create') }}" class="font-bold text-green-900 underline">Add the first quantity type</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-5">
            {{ $quantityTypes->links() }}
        </div>
    </section>
@endsection
