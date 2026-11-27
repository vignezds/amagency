@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-green-700">Overview</p>
            <h2 class="text-2xl font-extrabold tracking-tight text-green-950">Dashboard</h2>
            <p class="mt-1 text-sm font-medium text-green-700">
                Manage the catalog and shops that power the order builder.
            </p>
        </div>

        <a href="{{ route('orders.create') }}" class="inline-flex items-center justify-center rounded-xl bg-green-900 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-green-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
            Open order builder
        </a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
        @foreach ($stats as $stat)
            <a href="{{ $stat['route'] }}" class="group rounded-3xl bg-white p-5 shadow-sm ring-1 ring-green-900/5 transition hover:-translate-y-0.5 hover:shadow-md">
                <p class="text-xs font-bold uppercase tracking-widest text-green-600">{{ $stat['label'] }}</p>
                <p class="mt-2 text-3xl font-extrabold text-green-950">{{ number_format($stat['value']) }}</p>
                <p class="mt-1 text-xs font-semibold text-green-700">{{ $stat['detail'] }}</p>
            </a>
        @endforeach
    </div>

    <div class="mt-6 grid gap-5 lg:grid-cols-2">
        <section class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-green-900/5 sm:p-6">
            <h3 class="text-lg font-extrabold text-green-950">Quick actions</h3>
            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                <a href="{{ route('admin.shops.create') }}" class="rounded-2xl border border-green-200 bg-green-50 px-4 py-4 text-sm font-bold text-green-900 transition hover:bg-green-100">
                    Add a shop
                    <span class="mt-1 block text-xs font-medium text-green-700">Create a retailer shop record.</span>
                </a>
                <a href="{{ route('admin.products.create') }}" class="rounded-2xl border border-green-200 bg-green-50 px-4 py-4 text-sm font-bold text-green-900 transition hover:bg-green-100">
                    Add a product
                    <span class="mt-1 block text-xs font-medium text-green-700">Add a product to the master catalog.</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="rounded-2xl border border-green-200 bg-green-50 px-4 py-4 text-sm font-bold text-green-900 transition hover:bg-green-100">
                    Categories
                    <span class="mt-1 block text-xs font-medium text-green-700">Organise products into groups.</span>
                </a>
                <a href="{{ route('admin.quantity-types.index') }}" class="rounded-2xl border border-green-200 bg-green-50 px-4 py-4 text-sm font-bold text-green-900 transition hover:bg-green-100">
                    Quantity types
                    <span class="mt-1 block text-xs font-medium text-green-700">Units used on order lines.</span>
                </a>
            </div>
        </section>

        <section class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-green-900/5 sm:p-6">
            <div class="flex items-center justify-between gap-3">
                <h3 class="text-lg font-extrabold text-green-950">Recent shops</h3>
                <a href="{{ route('admin.shops.index') }}" class="text-sm font-bold text-green-800 hover:underline">View all</a>
            </div>

            <div class="mt-4 divide-y divide-green-900/10">
                @forelse ($recentShops as $shop)
                    <div class="flex items-center justify-between gap-3 py-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-green-950">{{ $shop->shop_name }}</p>
                            <p class="truncate text-xs font-medium text-green-700">
                                {{ $shop->owner_name ?: 'No owner' }}{{ $shop->mobile_number ? ' · '.$shop->mobile_number : '' }}
                            </p>
                        </div>
                        <a href="{{ route('admin.shops.catalog.index', $shop) }}" class="shrink-0 text-xs font-bold text-green-800 hover:underline">Catalog</a>
                    </div>
                @empty
                    <p class="py-6 text-center text-sm font-medium text-green-700">No shops yet.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
