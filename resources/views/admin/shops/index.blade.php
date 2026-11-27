@extends('layouts.admin')

@section('title', 'Shops')
@section('heading', 'Shops')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-green-700">Master data</p>
            <h2 class="text-2xl font-extrabold tracking-tight text-green-950">Shops</h2>
            <p class="mt-1 text-sm font-medium text-green-700">Retailer shops available in the order builder.</p>
        </div>

        <a href="{{ route('admin.shops.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-900 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-green-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="h-5 w-5" aria-hidden="true">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Add shop
        </a>
    </div>

    <section class="rounded-3xl bg-white p-4 shadow-sm ring-1 ring-green-900/5 sm:p-6">
        <form method="GET" action="{{ route('admin.shops.index') }}" class="grid gap-3 sm:grid-cols-[1fr_10rem_auto_auto] sm:items-end">
            <div>
                <label for="search" class="block text-sm font-bold text-green-900">Search</label>
                <input
                    id="search"
                    name="search"
                    type="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Shop, owner or mobile"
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

            <a href="{{ route('admin.shops.index') }}" class="rounded-xl border border-green-200 bg-white px-4 py-2.5 text-center text-sm font-bold text-green-900 transition hover:bg-green-50">
                Reset
            </a>
        </form>

        <div class="mt-5 overflow-x-auto">
            <table class="min-w-full divide-y divide-green-900/10 text-left text-sm">
                <thead>
                    <tr>
                        <th scope="col" class="px-3 py-3 text-xs font-bold uppercase tracking-wide text-green-700">Shop</th>
                        <th scope="col" class="px-3 py-3 text-xs font-bold uppercase tracking-wide text-green-700">Owner</th>
                        <th scope="col" class="px-3 py-3 text-xs font-bold uppercase tracking-wide text-green-700">Contact</th>
                        <th scope="col" class="px-3 py-3 text-xs font-bold uppercase tracking-wide text-green-700">Catalog</th>
                        <th scope="col" class="px-3 py-3 text-xs font-bold uppercase tracking-wide text-green-700">Status</th>
                        <th scope="col" class="px-3 py-3 text-right text-xs font-bold uppercase tracking-wide text-green-700">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-green-900/5">
                    @forelse ($shops as $shop)
                        <tr class="align-top">
                            <td class="px-3 py-3">
                                <p class="font-bold text-green-950">{{ $shop->shop_name }}</p>
                                @if ($shop->address)
                                    <p class="mt-0.5 max-w-xs text-xs font-medium text-green-700">{{ $shop->address }}</p>
                                @endif
                            </td>
                            <td class="px-3 py-3 text-green-800">{{ $shop->owner_name ?: '—' }}</td>
                            <td class="px-3 py-3 text-green-800">
                                <p>{{ $shop->mobile_number ?: '—' }}</p>
                                @if ($shop->whatsapp_number)
                                    <p class="text-xs text-green-600">WhatsApp: {{ $shop->whatsapp_number }}</p>
                                @endif
                            </td>
                            <td class="px-3 py-3 text-green-800">
                                @if ($shop->showsAllProducts())
                                    <p class="font-bold">All active products</p>
                                    <p class="text-xs text-green-600">{{ $shop->shop_products_count }} {{ $shop->shop_products_count === 1 ? 'override' : 'overrides' }}</p>
                                @else
                                    <p class="font-bold">{{ $shop->shop_products_count }} selected</p>
                                @endif
                            </td>
                            <td class="px-3 py-3">
                                @if ($shop->is_active)
                                    <span class="inline-flex rounded-full bg-green-100 px-2.5 py-1 text-xs font-bold text-green-800">Active</span>
                                @else
                                    <span class="inline-flex rounded-full bg-red-50 px-2.5 py-1 text-xs font-bold text-red-700">Inactive</span>
                                @endif
                            </td>
                            <td class="px-3 py-3">
                                <div class="flex flex-wrap items-center justify-end gap-2">
                                    <a href="{{ route('admin.shops.catalog.index', $shop) }}" class="rounded-lg border border-green-200 bg-white px-3 py-1.5 text-xs font-bold text-green-900 transition hover:bg-green-50">Catalog</a>
                                    <a href="{{ route('admin.shops.edit', $shop) }}" class="rounded-lg border border-green-200 bg-white px-3 py-1.5 text-xs font-bold text-green-900 transition hover:bg-green-50">Edit</a>

                                    <form method="POST" action="{{ route('admin.shops.toggle', $shop) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-bold transition {{ $shop->is_active ? 'bg-red-50 text-red-700 hover:bg-red-100' : 'bg-green-100 text-green-800 hover:bg-green-200' }}">
                                            {{ $shop->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-10 text-center text-sm font-medium text-green-700">
                                No shops found. <a href="{{ route('admin.shops.create') }}" class="font-bold text-green-900 underline">Add the first shop</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-5">
            {{ $shops->links() }}
        </div>
    </section>
@endsection
