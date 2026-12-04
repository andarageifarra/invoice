<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Master Pelanggan') &middot; Urban Access</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-3 sm:px-6 md:flex-row md:items-center md:justify-between">
            <a href="{{ auth()->check() ? route('data-user.index') : route('login') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-sm font-bold text-white shadow-sm shadow-indigo-600/30">
                    DPI
                </span>
                <span>
                    <span class="block text-sm font-semibold tracking-wide text-slate-900">Urban Access</span>
                    <span class="block text-xs text-slate-500">PT. Distribution Point International</span>
                </span>
            </a>

            @auth
                <nav class="flex flex-wrap items-center gap-2 text-sm font-medium">
                    <a href="{{ route('data-user.index') }}"
                       class="rounded-lg px-3 py-2 transition {{ request()->routeIs('data-user.*') && ! request()->routeIs('data-user.create') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        Master Pelanggan
                    </a>
                    <a href="{{ route('data-layanan.index') }}"
                       class="rounded-lg px-3 py-2 transition {{ request()->routeIs('data-layanan.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        Paket Layanan
                    </a>
                    <a href="{{ route('data-user.create') }}"
                       class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-3 py-2 text-white shadow-sm shadow-indigo-600/30 transition hover:bg-indigo-700 {{ request()->routeIs('data-user.create') ? 'ring-2 ring-indigo-300 ring-offset-2' : '' }}">
                        <span class="text-base leading-none">+</span>
                        Tambah User
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit"
                                class="rounded-lg border border-slate-200 px-3 py-2 text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">
                            Keluar
                        </button>
                    </form>
                </nav>
            @endauth
        </div>
    </header>

    <main class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6">
        @if (session('success'))
            <div class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-xs font-bold text-white">&#10003;</span>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-rose-600 text-xs font-bold text-white">!</span>
                <p>{{ session('error') }}</p>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="mx-auto max-w-7xl px-4 pb-8 text-center text-xs text-slate-400 sm:px-6">
        Urban Access &middot; Sistem Invoice &amp; Master Pelanggan
    </footer>

    @stack('scripts')
</body>
</html>
