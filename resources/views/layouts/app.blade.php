<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Master Pelanggan') &middot; Urban Access</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#DDE6F3] text-slate-800 antialiased">
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-wrap items-end justify-between gap-x-4 px-4 sm:px-6">

            {{-- Logo + nama (kiri) --}}
            <a href="{{ auth()->check() ? route('data-user.index') : route('login') }}"
               class="flex items-center gap-3 rounded-lg py-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#082567] focus-visible:ring-offset-2">
                <span class="flex items-center gap-2">
                    <img src="{{ asset('images/URBAN copy.png') }}" alt="Logo 1" class="h-10 w-auto object-contain">
                    <img src="{{ asset('images/dipointer.png') }}" alt="Logo 2" class="h-10 w-auto object-contain">
                </span>
                <span class="hidden h-8 w-px bg-slate-200 sm:block"></span>
                <span>
                    <span class="block text-sm font-semibold tracking-wide text-slate-900">Urban Access</span>
                    <span class="block text-xs text-slate-500">PT. Distribution Point International</span>
                </span>
            </a>

            {{-- Menu tab (kanan) --}}
            @auth
                @php
                    $tabBase = 'inline-flex shrink-0 items-center gap-2 rounded-t-2xl px-5 py-2.5 text-sm font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-[#6082B6]';
                    $tabOn   = 'bg-[#082567] text-white';
                    $tabOff  = 'bg-[#EDF2F9] text-[#082567] hover:bg-[#D3DEEE]';

                    $tabs = [
                        [
                            'label'  => 'Master Pelanggan',
                            'url'    => route('data-user.index'),
                            'active' => request()->routeIs('data-user.*'),
                        ],
                        [
                            'label'  => 'Paket Layanan',
                            'url'    => route('data-layanan.index'),
                            'active' => request()->routeIs('data-layanan.*'),
                        ],
                    ];
                @endphp

                <nav aria-label="Menu utama" class="-mb-px ml-auto flex items-end gap-1.5 overflow-x-auto">
                    @foreach ($tabs as $tab)
                        <a href="{{ $tab['url'] }}"
                           @if ($tab['active']) aria-current="page" @endif
                           class="{{ $tabBase }} {{ $tab['active'] ? $tabOn : $tabOff }}">
                            @if ($tab['active'])
                                <span class="h-2 w-2 rounded-full bg-[#F8E6A0]"></span>
                            @endif
                            {{ $tab['label'] }}
                        </a>
                    @endforeach

                    <form method="POST" action="{{ route('logout') }}" class="flex">
                        @csrf
                        <button type="submit" class="{{ $tabBase }} {{ $tabOff }}">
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

    <footer class="mx-auto max-w-7xl px-4 pb-8 text-center text-xs text-slate-600 sm:px-6">
        Urban Access &middot; Sistem Invoice &amp; Master Pelanggan
    </footer>

    @stack('scripts')
</body>
</html>