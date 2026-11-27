@extends('layouts.app')

@section('title', 'AM Agencies Theni — Order Builder')

@section('content')
    <div class="mx-auto w-full max-w-3xl px-4 pb-10 pt-5 sm:px-6 sm:pt-8">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2 text-sm">
            <p class="flex items-center gap-2 font-semibold text-green-800">
                <span>{{ auth()->user()->name }}</span>
                <span class="rounded-full bg-green-200 px-2 py-0.5 text-xs font-bold uppercase tracking-wide text-green-900">
                    {{ auth()->user()->role->value }}
                </span>
            </p>

            <div class="flex items-center gap-4">
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="font-semibold text-green-800 underline-offset-2 hover:underline">
                        Admin panel
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="font-semibold text-green-800 underline-offset-2 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700">
                        Sign out
                    </button>
                </form>
            </div>
        </div>

        <header class="flex items-start justify-between gap-4">
            <div class="flex min-w-0 items-center gap-3">
                <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-green-900 text-white shadow-sm">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="h-7 w-7" aria-hidden="true">
                        <path d="M3 4h2l2.4 10.2a1.5 1.5 0 0 0 1.5 1.2h8.7a1.5 1.5 0 0 0 1.5-1.2L21 7H6"/>
                        <circle cx="9.5" cy="20" r="1.4"/>
                        <circle cx="18" cy="20" r="1.4"/>
                    </svg>
                </span>
                <div class="min-w-0">
                    <h1 class="text-2xl font-extrabold leading-tight tracking-tight text-green-950 sm:text-3xl">
                        AM Agencies Theni
                    </h1>
                    <p class="mt-1 text-sm font-medium leading-snug text-green-800 sm:text-base">
                        Add products with quantity and quantity type
                    </p>
                </div>
            </div>

            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-green-800 text-white shadow-sm sm:h-14 sm:w-14" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 sm:h-7 sm:w-7">
                    <path d="M4 10v9h16v-9"/>
                    <path d="M3 10l2-6h14l2 6"/>
                    <path d="M3 10c0 1.7 1.3 3 3 3s3-1.3 3-3c0 1.7 1.3 3 3 3s3-1.3 3-3c0 1.7 1.3 3 3 3s3-1.3 3-3"/>
                </svg>
            </span>
        </header>

        <main id="main-content">
            <section class="mt-6 rounded-3xl bg-white/90 p-4 shadow-sm ring-1 ring-green-900/5 sm:p-6">
                <div class="grid gap-2 sm:grid-cols-[11rem_1fr] sm:items-center sm:gap-4">
                    <label for="shop-select" class="flex items-center gap-3 text-lg font-bold text-green-950">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="h-7 w-7 text-green-600" aria-hidden="true">
                            <path d="M4 10v9h16v-9"/>
                            <path d="M3 10l2-6h14l2 6"/>
                            <path d="M3 10c0 1.7 1.3 3 3 3s3-1.3 3-3c0 1.7 1.3 3 3 3s3-1.3 3-3c0 1.7 1.3 3 3 3s3-1.3 3-3"/>
                        </svg>
                        Shop Name
                    </label>

                    <select
                        id="shop-select"
                        class="w-full rounded-xl border border-green-200 bg-white px-4 py-3 text-lg font-medium text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"
                    >
                        @forelse ($shops as $shop)
                            <option value="{{ $shop->id }}">{{ $shop->shop_name }}</option>
                        @empty
                            <option value="">No active shops</option>
                        @endforelse
                    </select>
                </div>

                <div class="mt-4 grid gap-2 sm:grid-cols-[11rem_1fr] sm:items-center sm:gap-4">
                    <span class="flex items-center gap-3 text-lg font-bold text-green-950">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="h-7 w-7 text-green-600" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="16" rx="3"/>
                            <path d="M8 3v4M16 3v4M3 10h18"/>
                            <path d="M12 14v3l2 1"/>
                        </svg>
                        Order Date &amp; Time
                    </span>

                    <p class="rounded-xl bg-green-100 px-4 py-3 text-lg font-medium text-green-950">
                        {{ $orderDateTime }}
                    </p>
                </div>
            </section>

            <section class="mt-5 rounded-3xl bg-white/90 p-4 shadow-sm ring-1 ring-green-900/5 sm:p-6" aria-labelledby="order-builder-heading">
                <h2 id="order-builder-heading" class="sr-only">Order items</h2>

                <div class="hidden sm:grid sm:grid-cols-[5rem_1fr] sm:gap-3" aria-hidden="true">
                    <span></span>
                    <div class="grid grid-cols-[1fr_5rem_1fr_2.5rem] items-center gap-2 rounded-xl bg-green-100 px-3 py-3 text-sm font-bold text-green-900">
                        <span>Product</span>
                        <span>Quantity</span>
                        <span class="flex items-center gap-1">
                            Quantity Type
                            <span title="Unit used for this order line" class="text-green-700">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 11v5"/>
                                    <path d="M12 8h.01"/>
                                </svg>
                            </span>
                        </span>
                        <span></span>
                    </div>
                </div>

                <div id="order-groups" class="mt-2 space-y-2 sm:mt-3 sm:space-y-3"></div>

                <p id="empty-state" class="mt-3 hidden rounded-xl bg-green-50 px-4 py-3 text-center text-sm font-medium text-green-800">
                    Select a shop to start building the order.
                </p>

                <button
                    type="button"
                    id="add-row"
                    class="mt-4 flex w-full items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-green-900/40 px-4 py-4 text-lg font-bold text-green-900 transition hover:bg-green-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="h-6 w-6" aria-hidden="true">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    Add Another Product
                </button>
            </section>

            <div class="sticky bottom-4 z-10 mt-5">
                <button
                    type="button"
                    id="copy-order"
                    class="flex w-full items-center justify-center gap-3 rounded-2xl bg-green-900 px-6 py-4 text-lg font-bold text-white shadow-lg transition hover:bg-green-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6" aria-hidden="true">
                        <rect x="6" y="4" width="12" height="17" rx="2"/>
                        <path d="M9 4V3a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v1"/>
                        <path d="M9 11h6M9 15h6"/>
                    </svg>
                    Copy Order to Clipboard
                </button>

                <p id="copy-status" class="mt-2 min-h-5 text-center text-sm font-semibold text-green-800" role="status" aria-live="polite"></p>
            </div>
        </main>
    </div>

    <template id="group-template">
        <section class="rounded-2xl bg-green-50/70 p-2 sm:bg-transparent sm:p-0">
            <div class="sm:grid sm:grid-cols-[5rem_1fr] sm:gap-3">
                <div class="flex items-center gap-2 rounded-xl bg-green-100 px-3 py-2 text-green-900 sm:flex-col sm:justify-center sm:gap-1 sm:rounded-2xl sm:px-2 sm:py-6 sm:text-center">
                    <span data-group-icon class="[&>svg]:h-7 [&>svg]:w-7 sm:[&>svg]:h-9 sm:[&>svg]:w-9"></span>
                    <span data-group-name class="text-sm font-extrabold leading-tight sm:text-base"></span>
                </div>

                <div data-group-rows class="mt-2 space-y-2 sm:mt-0"></div>
            </div>
        </section>
    </template>

    <template id="row-template">
        <div class="grid grid-cols-[1fr_1fr_auto] gap-2 rounded-xl bg-white p-2 shadow-sm ring-1 ring-green-900/5 sm:grid-cols-[1fr_5rem_1fr_2.5rem] sm:items-center sm:gap-2 sm:bg-transparent sm:p-0 sm:shadow-none sm:ring-0">
            <label class="col-span-3 block sm:col-span-1">
                <span class="sr-only">Product</span>
                <select data-field="product" class="w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-base font-medium text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"></select>
            </label>

            <label class="block">
                <span class="sr-only">Quantity</span>
                <input
                    data-field="quantity"
                    type="number"
                    min="1"
                    step="1"
                    inputmode="numeric"
                    value="1"
                    class="w-full rounded-xl border border-green-200 bg-white px-2 py-2.5 text-center text-base font-semibold text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"
                >
            </label>

            <label class="block">
                <span class="sr-only">Quantity type</span>
                <select data-field="quantity-type" class="w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-base font-medium text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30"></select>
            </label>

            <button
                type="button"
                data-remove
                class="flex h-10 w-10 items-center justify-center justify-self-end rounded-xl text-red-600 transition hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500"
                aria-label="Remove product"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true">
                    <path d="M4 7h16"/>
                    <path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                    <path d="M6 7l1 12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1l1-12"/>
                    <path d="M10 11v5M14 11v5"/>
                </svg>
            </button>
        </div>
    </template>

    <script type="application/json" id="order-builder-data">
        {!! json_encode([
            'shops' => $shops,
            'quantityTypes' => $quantityTypes,
            'shopProducts' => $shopProducts,
            'orderDateTime' => $orderDateTime,
        ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}
    </script>
@endsection
