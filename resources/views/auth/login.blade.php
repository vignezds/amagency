@extends('layouts.guest')

@section('title', 'Sign in')

@section('content')
    <div class="rounded-3xl bg-white/95 p-6 shadow-xl shadow-green-900/10 ring-1 ring-green-900/5 sm:p-8">
        <div class="flex items-center gap-3">
            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-green-900 text-white shadow-sm">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="h-7 w-7" aria-hidden="true">
                    <path d="M3 4h2l2.4 10.2a1.5 1.5 0 0 0 1.5 1.2h8.7a1.5 1.5 0 0 0 1.5-1.2L21 7H6"/>
                    <circle cx="9.5" cy="20" r="1.4"/>
                    <circle cx="18" cy="20" r="1.4"/>
                </svg>
            </span>
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-green-700">AM Agencies Theni</p>
                <h1 class="text-2xl font-extrabold tracking-tight text-green-950">Sign in</h1>
            </div>
        </div>

        <p class="mt-4 text-sm font-medium text-green-800">
            Sign in with your admin or sales account to continue.
        </p>

        @if (session('status'))
            <div class="mt-4 rounded-xl border border-green-200 bg-green-100 px-4 py-3 text-sm font-semibold text-green-900" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-bold text-green-900">Email address</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    required
                    autofocus
                    class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-base text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30 @error('email') border-red-400 @enderror"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-bold text-green-900">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="current-password"
                    required
                    class="mt-1 w-full rounded-xl border border-green-200 bg-white px-3 py-2.5 text-base text-green-950 shadow-sm focus:border-green-600 focus:outline-none focus:ring-2 focus:ring-green-600/30 @error('password') border-red-400 @enderror"
                >
            </div>

            <label class="flex items-center gap-2 text-sm font-medium text-green-800">
                <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-green-300 text-green-700 focus:ring-green-600">
                Remember me
            </label>

            <button
                type="submit"
                class="flex w-full items-center justify-center rounded-xl bg-green-900 px-4 py-3 text-base font-bold text-white shadow-sm transition hover:bg-green-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-700 focus-visible:ring-offset-2"
            >
                Sign in
            </button>
        </form>

        @if (app()->environment('local'))
            <div class="mt-6 rounded-xl bg-green-50 px-4 py-3 text-xs leading-relaxed text-green-800 ring-1 ring-green-900/5">
                <p class="font-bold uppercase tracking-wide">Demo accounts</p>
                <p class="mt-1">Admin: <span class="font-semibold">admin@amagencies.test</span> / password</p>
                <p>Sales: <span class="font-semibold">sales@amagencies.test</span> / password</p>
            </div>
        @endif
    </div>
@endsection
