<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('portfolio.name') . ' - Portfolio')</title>
    <meta name="description" content="@yield('meta_description', config('portfolio.headline'))">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet" />
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
        [x-cloak] { display: none !important; }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-slate-50 text-slate-800 antialiased">
    @php
        $navLink = fn ($pattern) => request()->routeIs($pattern)
            ? 'bg-slate-900 text-white'
            : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900';
        $initial = Str::upper(Str::substr(config('portfolio.name'), 0, 1));
    @endphp

    <header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-slate-200/70 bg-white/80 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-bold text-slate-900">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-indigo-600 to-violet-500 text-sm text-white">{{ $initial }}</span>
                <span class="hidden sm:inline">{{ config('portfolio.name') }}</span>
            </a>

            <nav class="hidden items-center gap-1 text-sm font-medium md:flex">
                <a href="{{ route('home') }}" class="rounded-full px-4 py-2 transition {{ $navLink('home') }}">Home</a>
                <a href="{{ route('projects') }}" class="rounded-full px-4 py-2 transition {{ $navLink('projects*') }}">Projects</a>
                <a href="{{ route('about') }}" class="rounded-full px-4 py-2 transition {{ $navLink('about') }}">About</a>
                <a href="{{ route('contact') }}" class="rounded-full px-4 py-2 transition {{ $navLink('contact') }}">Kontak</a>
            </nav>

            <div class="hidden items-center gap-3 text-sm font-medium md:flex">
                @auth
                    <a href="{{ route('post.dashboard') }}" class="rounded-full px-4 py-2 text-indigo-700 hover:bg-indigo-50">Kelola</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-full px-4 py-2 text-slate-600 hover:bg-slate-100">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-full bg-slate-900 px-5 py-2 text-white transition hover:bg-slate-700">Login</a>
                @endauth
            </div>

            <button type="button" @click="open = ! open" aria-label="Buka menu"
                    class="grid h-10 w-10 place-items-center rounded-xl text-slate-700 hover:bg-slate-100 md:hidden">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path x-show="! open" stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                    <path x-show="open" x-cloak stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </div>

        <div x-show="open" x-cloak x-transition class="border-t border-slate-200 bg-white md:hidden">
            <nav class="mx-auto flex max-w-6xl flex-col gap-1 px-4 py-3 text-sm font-medium">
                <a href="{{ route('home') }}" class="rounded-xl px-4 py-3 {{ $navLink('home') }}">Home</a>
                <a href="{{ route('projects') }}" class="rounded-xl px-4 py-3 {{ $navLink('projects*') }}">Projects</a>
                <a href="{{ route('about') }}" class="rounded-xl px-4 py-3 {{ $navLink('about') }}">About</a>
                <a href="{{ route('contact') }}" class="rounded-xl px-4 py-3 {{ $navLink('contact') }}">Kontak</a>

                @auth
                    <a href="{{ route('post.dashboard') }}" class="rounded-xl px-4 py-3 text-indigo-700">Kelola</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full rounded-xl px-4 py-3 text-left text-slate-600">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-xl bg-slate-900 px-4 py-3 text-center text-white">Login</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-10">
        @yield('content')
    </main>

    <footer class="mt-16 border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-8 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} {{ config('portfolio.name') }}</p>
            <nav class="flex gap-5">
                <a href="{{ route('projects') }}" class="hover:text-indigo-600">Projects</a>
                <a href="{{ route('about') }}" class="hover:text-indigo-600">About</a>
                <a href="{{ route('contact') }}" class="hover:text-indigo-600">Kontak</a>
            </nav>
        </div>
    </footer>
</body>
</html>
