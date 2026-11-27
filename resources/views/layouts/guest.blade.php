<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#14532d">

        <link rel="manifest" href="/manifest.webmanifest">
        <link rel="apple-touch-icon" href="/icons/apple-touch-icon.png">

        <title>@yield('title', 'Sign in') — AM Agencies Theni</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="flex min-h-screen items-center justify-center bg-gradient-to-b from-green-100 via-green-50 to-green-100 font-sans text-green-950 antialiased">
        <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-green-900 focus:shadow-lg">
            Skip to content
        </a>

        <main id="main-content" class="w-full max-w-md px-4 py-10">
            @yield('content')
        </main>
    </body>
</html>
