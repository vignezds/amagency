@php
    $adminLinks = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard')],
        ['label' => 'Shops', 'route' => 'admin.shops.index', 'active' => request()->routeIs('admin.shops.*')],
        ['label' => 'Products', 'route' => 'admin.products.index', 'active' => request()->routeIs('admin.products.*')],
        ['label' => 'Categories', 'route' => 'admin.categories.index', 'active' => request()->routeIs('admin.categories.*')],
        ['label' => 'Quantity types', 'route' => 'admin.quantity-types.index', 'active' => request()->routeIs('admin.quantity-types.*')],
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#14532d">

        <link rel="manifest" href="/manifest.webmanifest">
        <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">

        <title>@yield('title', 'Admin') — AM Agencies Theni</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-green-50 font-sans text-green-950 antialiased">
        <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-green-900 focus:shadow-lg">
            Skip to content
        </a>

        <div class="min-h-screen lg:flex">
            <aside class="hidden w-64 shrink-0 flex-col bg-green-900 text-green-50 lg:flex">
                <div class="px-6 py-6">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/10">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6" aria-hidden="true">
                                <path d="M3 4h2l2.4 10.2a1.5 1.5 0 0 0 1.5 1.2h8.7a1.5 1.5 0 0 0 1.5-1.2L21 7H6"/>
                                <circle cx="9.5" cy="20" r="1.4"/>
                                <circle cx="18" cy="20" r="1.4"/>
                            </svg>
                        </span>
                        <span>
                            <span class="block text-xs font-semibold uppercase tracking-widest text-green-300">AM Agencies</span>
                            <span class="text-lg font-extrabold">Admin panel</span>
                        </span>
                    </a>
                </div>

                <nav class="flex-1 space-y-1 px-3 pb-6" aria-label="Admin">
                    @foreach ($adminLinks as $link)
                        <a
                            href="{{ route($link['route']) }}"
                            @if ($link['active']) aria-current="page" @endif
                            class="flex items-center rounded-xl px-4 py-2.5 text-sm font-semibold transition {{ $link['active'] ? 'bg-white text-green-900 shadow-sm' : 'text-green-100 hover:bg-green-800/70' }}"
                        >
                            {{ $link['label'] }}
                        </a>
                    @endforeach

                    <a href="{{ route('orders.create') }}" class="mt-4 flex items-center rounded-xl border border-green-700 px-4 py-2.5 text-sm font-semibold text-green-100 transition hover:bg-green-800/70">
                        Open order builder
                    </a>
                </nav>

                <div class="border-t border-green-800 p-4">
                    <p class="truncate text-sm font-bold">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-green-300">{{ ucfirst(auth()->user()->role->value) }}</p>

                    <form method="POST" action="{{ route('logout') }}" class="mt-3">
                        @csrf
                        <button type="submit" class="w-full rounded-xl border border-green-700 px-4 py-2 text-sm font-semibold text-green-100 transition hover:bg-green-800/70 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-300">
                            Sign out
                        </button>
                    </form>
                </div>
            </aside>

            <div class="flex min-h-screen flex-1 flex-col">
                <header class="border-b border-green-900/10 bg-white/90 px-4 py-3 sm:px-6 lg:px-8">
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3 lg:hidden">
                            <details class="relative">
                                <summary class="flex cursor-pointer list-none items-center gap-2 rounded-xl border border-green-200 bg-white px-3 py-2 text-sm font-bold text-green-900 [&::-webkit-details-marker]:hidden">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="h-5 w-5" aria-hidden="true">
                                        <path d="M4 6h16M4 12h16M4 18h16"/>
                                    </svg>
                                    Menu
                                </summary>

                                <div class="absolute left-0 z-30 mt-2 w-64 rounded-2xl bg-white p-2 shadow-xl ring-1 ring-green-900/10">
                                    @foreach ($adminLinks as $link)
                                        <a
                                            href="{{ route($link['route']) }}"
                                            class="block rounded-xl px-3 py-2 text-sm font-semibold {{ $link['active'] ? 'bg-green-100 text-green-900' : 'text-green-800 hover:bg-green-50' }}"
                                        >
                                            {{ $link['label'] }}
                                        </a>
                                    @endforeach

                                    <a href="{{ route('orders.create') }}" class="mt-1 block rounded-xl border border-green-200 px-3 py-2 text-sm font-semibold text-green-800 hover:bg-green-50">
                                        Open order builder
                                    </a>

                                    <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-green-100 pt-1">
                                        @csrf
                                        <button type="submit" class="w-full rounded-xl px-3 py-2 text-left text-sm font-semibold text-red-700 hover:bg-red-50">
                                            Sign out
                                        </button>
                                    </form>
                                </div>
                            </details>

                            <a href="{{ route('admin.dashboard') }}" class="font-extrabold text-green-950">AM Admin</a>
                        </div>

                        <div class="hidden lg:block">
                            <p class="text-xs font-semibold uppercase tracking-widest text-green-700">Admin panel</p>
                            <p class="text-lg font-extrabold text-green-950">@yield('heading', 'Dashboard')</p>
                        </div>

                        <div class="flex items-center gap-3">
                            <a href="{{ route('orders.create') }}" class="hidden rounded-xl border border-green-200 bg-white px-4 py-2 text-sm font-bold text-green-900 transition hover:bg-green-50 sm:inline-flex">
                                Order builder
                            </a>

                            <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                                @csrf
                                <button type="submit" class="rounded-xl bg-green-900 px-4 py-2 text-sm font-bold text-white transition hover:bg-green-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2">
                                    Sign out
                                </button>
                            </form>
                        </div>
                    </div>
                </header>

                <main id="main-content" class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                    @include('admin.partials.flash')

                    @yield('content')
                </main>
            </div>
        </div>
    </body>
</html>
