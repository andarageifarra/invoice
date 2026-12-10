<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Master Pelanggan') &middot; Urban Access</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-slate-800 antialiased">
    @auth
        <div class="flex min-h-screen flex-col bg-[#FAFAFA] lg:flex-row">
            {{-- Sidebar kiri (dominan putih/abu sangat lembut dengan garis tipis) --}}
            <aside id="app-sidebar" aria-label="Sidebar utama" class="app-sidebar fixed bottom-3 left-3 top-3 z-50 flex w-72 shrink-0 -translate-x-full flex-col justify-between overflow-y-auto rounded-2xl border-r border-slate-200 bg-[#FAFAFA] shadow-[0_12px_36px_rgba(15,23,42,0.22)] transition-[width,transform] duration-300 ease-in-out lg:sticky lg:bottom-auto lg:left-auto lg:top-0 lg:h-screen lg:w-[4.75rem] lg:translate-x-0 lg:overflow-hidden lg:rounded-none lg:border-b-0 lg:border-r lg:shadow-none lg:hover:w-64">
                <div class="flex min-h-0 flex-1 flex-col lg:flex lg:flex-col">
                    {{-- Logo Urban Access + Dipointer --}}
                    <div class="brand-wrap flex items-center justify-between border-b border-slate-200 px-5 py-4 lg:block">
                        <a href="{{ route('dashboard') }}" aria-label="Kembali ke Dashboard Urban Access dan Dipointer" class="brand-link flex flex-col items-start gap-1.5 focus:outline-none focus-visible:rounded-lg focus-visible:ring-2 focus-visible:ring-blue-500">
                            <span class="flex items-center gap-2.5">
                                <img src="{{ asset('images/URBAN copy.png') }}" alt="Urban Access" class="brand-urban h-8 w-auto object-contain">
                                <img src="{{ asset('images/dipointer.png') }}" alt="Dipointer" class="h-7 w-auto object-contain">
                            </span>
                            <span class="brand-subtitle text-[11px] font-medium text-slate-500">Urban Access &middot; PT. DPI</span>
                        </a>
                        <button type="button"
                                data-sidebar-close
                                aria-label="Tutup sidebar"
                                class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 lg:hidden">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
                            </svg>
                        </button>
                    </div>

                    {{-- Menu utama --}}
                    <nav id="sidebar-navigation" aria-label="Menu utama" class="min-h-0 flex-1 space-y-6 overflow-y-auto px-3 py-5 lg:overflow-y-auto">
                        <div>
                            <p class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Menu Utama</p>
                            <div class="space-y-1">
                                <a href="{{ route('dashboard') }}"
                                   @if (request()->routeIs('dashboard')) aria-current="page" @endif
                                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'border border-slate-200 bg-white font-semibold text-slate-900 shadow-xs' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}">
                                    <svg class="h-4 w-4 {{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75h6.75v6.75H3.75V3.75Zm10.5 0h6.75v6.75h-6.75V3.75Zm-10.5 10.5h6.75v6.75H3.75v-6.75Zm10.5 0h6.75v6.75h-6.75v-6.75Z" />
                                    </svg>
                                    <span>Dashboard</span>
                                    @if (request()->routeIs('dashboard'))
                                        <span class="ml-auto h-1.5 w-1.5 rounded-full bg-amber-400"></span>
                                    @endif
                                </a>

                                <a href="{{ route('data-user.index') }}"
                                   @if (request()->routeIs('data-user.index') || request()->routeIs('data-user.show') || request()->routeIs('data-user.edit') || request()->routeIs('data-user.invoices*')) aria-current="page" @endif
                                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ (request()->routeIs('data-user.index') || request()->routeIs('data-user.show') || request()->routeIs('data-user.edit') || request()->routeIs('data-user.invoices*')) ? 'border border-slate-200 bg-white font-semibold text-slate-900 shadow-xs' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}">
                                    <svg class="h-4 w-4 {{ (request()->routeIs('data-user.index') || request()->routeIs('data-user.show') || request()->routeIs('data-user.edit') || request()->routeIs('data-user.invoices*')) ? 'text-blue-600' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                    </svg>
                                    <span>Master Pelanggan</span>
                                    @if (request()->routeIs('data-user.index') || request()->routeIs('data-user.show') || request()->routeIs('data-user.edit') || request()->routeIs('data-user.invoices*'))
                                        <span class="ml-auto h-1.5 w-1.5 rounded-full bg-amber-400"></span>
                                    @endif
                                </a>

                                <a href="{{ route('invoices.index') }}"
                                   @if (request()->routeIs('invoices.*')) aria-current="page" @endif
                                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('invoices.*') ? 'border border-slate-200 bg-white font-semibold text-slate-900 shadow-xs' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}">
                                    <svg class="h-4 w-4 {{ request()->routeIs('invoices.*') ? 'text-blue-600' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                    </svg>
                                    <span>riwayat Invoice</span>
                                    @if (request()->routeIs('invoices.*'))
                                        <span class="ml-auto h-1.5 w-1.5 rounded-full bg-amber-400"></span>
                                    @endif
                                </a>

                                <a href="{{ route('pengajuan.index') }}"
                                   @if (request()->routeIs('pengajuan.*') && ! request()->routeIs('pengajuan.history')) aria-current="page" @endif
                                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('pengajuan.*') && ! request()->routeIs('pengajuan.history') ? 'border border-slate-200 bg-white font-semibold text-slate-900 shadow-xs' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}">
                                    <svg class="h-4 w-4 {{ request()->routeIs('pengajuan.*') && ! request()->routeIs('pengajuan.history') ? 'text-blue-600' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
                                    </svg>
                                    <span>Pengajuan</span>
                                    @if (request()->routeIs('pengajuan.*') && ! request()->routeIs('pengajuan.history'))
                                        <span class="ml-auto h-1.5 w-1.5 rounded-full bg-amber-400"></span>
                                    @endif
                                </a>

                                <a href="{{ route('pengajuan.history') }}"
                                   @if (request()->routeIs('pengajuan.history')) aria-current="page" @endif
                                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('pengajuan.history') ? 'border border-slate-200 bg-white font-semibold text-slate-900 shadow-xs' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}">
                                    <svg class="h-4 w-4 {{ request()->routeIs('pengajuan.history') ? 'text-blue-600' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m4.5-2a8.5 8.5 0 1 1-2.49-6.01L20.5 8M20.5 3.5V8h-4.5" />
                                    </svg>
                                    <span>Riwayat Pengajuan</span>
                                    @if (request()->routeIs('pengajuan.history'))
                                        <span class="ml-auto h-1.5 w-1.5 rounded-full bg-amber-400"></span>
                                    @endif
                                </a>

                                @if (Route::has('data-layanan.index'))
                                    <a href="{{ route('data-layanan.index') }}"
                                       @if (request()->routeIs('data-layanan.*')) aria-current="page" @endif
                                       class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('data-layanan.*') ? 'border border-slate-200 bg-white font-semibold text-slate-900 shadow-xs' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}">
                                        <svg class="h-4 w-4 {{ request()->routeIs('data-layanan.*') ? 'text-blue-600' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 0 0 2.25-2.25V6.75a2.25 2.25 0 0 0-2.25-2.25H6.75A2.25 2.25 0 0 0 4.5 6.75v10.5a2.25 2.25 0 0 0 2.25 2.25Zm.75-12h9v9h-9v-9Z" />
                                        </svg>
                                        <span>Paket Layanan</span>
                                        @if (request()->routeIs('data-layanan.*'))
                                            <span class="ml-auto h-1.5 w-1.5 rounded-full bg-amber-400"></span>
                                        @endif
                                    </a>
                                @endif

                                <a href="{{ route('data-user.create') }}"
                                   @if (request()->routeIs('data-user.create')) aria-current="page" @endif
                                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('data-user.create') ? 'border border-slate-200 bg-white font-semibold text-slate-900 shadow-xs' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}">
                                    <svg class="h-4 w-4 {{ request()->routeIs('data-user.create') ? 'text-blue-600' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                                    </svg>
                                    <span>Tambah User</span>
                                </a>
                            </div>
                        </div>

                        <div>
                            <p class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Data Excel</p>
                            <div class="space-y-1">
                                <a href="{{ route('data-user.import') }}"
                                   @if (request()->routeIs('data-user.import*')) aria-current="page" @endif
                                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('data-user.import*') ? 'border border-slate-200 bg-white font-semibold text-slate-900 shadow-xs' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}">
                                    <svg class="h-4 w-4 {{ request()->routeIs('data-user.import*') ? 'text-blue-600' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 7.5 12 3m0 0L7.5 7.5M12 3v13.5" />
                                    </svg>
                                    <span>Import Excel</span>
                                </a>

                                <a href="{{ route('data-user.export') }}"
                                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-white/70 hover:text-slate-900">
                                    <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                    </svg>
                                    <span>Export Excel</span>
                                </a>
                            </div>
                        </div>
                    </nav>
                </div>

                {{-- Footer user + logout --}}
                <div class="border-t border-slate-200 px-4 py-3.5">
                    <div class="sidebar-footer flex items-center justify-between gap-2">
                        <div class="flex min-w-0 items-center gap-2.5">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-50 text-xs font-bold text-blue-700 ring-1 ring-inset ring-blue-200">
                                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
                            </span>
                            <div class="sidebar-footer-hide min-w-0">
                                <p class="truncate text-xs font-semibold text-slate-900">{{ auth()->user()->name ?? 'Admin' }}</p>
                                <p class="truncate text-[11px] text-slate-500">{{ auth()->user()->email ?? '' }}</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="sidebar-footer-hide">
                            @csrf
                            <button type="submit" title="Keluar"
                                    class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-600 transition hover:border-slate-300 hover:text-slate-900">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <button type="button"
                    data-sidebar-backdrop
                    aria-label="Tutup sidebar"
                    class="fixed inset-0 z-40 hidden cursor-default bg-slate-950/40 lg:hidden"></button>

            {{-- Area konten utama --}}
            <div class="relative flex min-h-[calc(100vh-1.5rem)] min-w-0 flex-1 flex-col overflow-x-hidden bg-[#FAFAFA] p-3 sm:min-h-[calc(100vh-2rem)] sm:p-4 lg:p-4">
                <div class="relative flex min-w-0 flex-1 flex-col overflow-hidden rounded-xl border border-slate-100 bg-white shadow-[0_0_32px_rgba(15,23,42,0.12),0_12px_30px_rgba(15,23,42,0.08)] lg:rounded-2xl">
                <header class="flex items-center gap-3 border-b border-slate-200 bg-white px-4 py-3 lg:hidden">
                    <button type="button"
                            data-sidebar-toggle
                            aria-controls="app-sidebar"
                            aria-expanded="false"
                            aria-label="Buka menu navigasi"
                            class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                    <a href="{{ route('dashboard') }}" aria-label="Kembali ke Dashboard" class="flex min-w-0 items-center gap-2">
                        <img src="{{ asset('images/URBAN copy.png') }}" alt="" class="h-7 w-auto object-contain">
                        <img src="{{ asset('images/dipointer.png') }}" alt="" class="h-7 w-auto object-contain">
                    </a>
                </header>

                <img src="{{ asset('images/corner-ornament.png') }}"
                     alt=""
                     aria-hidden="true"
                     class="pointer-events-none absolute bottom-0 right-0 z-0 w-44 -scale-x-100 select-none opacity-25 sm:w-56">

                <main class="relative z-10 mx-auto w-full max-w-none flex-1 px-4 py-6 sm:px-8">
                    @if (session('success'))
                        <div class="mb-5 flex items-center gap-2.5 rounded-lg border border-emerald-200 bg-emerald-50/70 px-4 py-2.5 text-sm text-emerald-800">
                            <span class="h-2 w-2 shrink-0 rounded-full bg-emerald-500"></span>
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-5 flex items-center gap-2.5 rounded-lg border border-rose-200 bg-rose-50/70 px-4 py-2.5 text-sm text-rose-800">
                            <span class="h-2 w-2 shrink-0 rounded-full bg-rose-500"></span>
                            <p>{{ session('error') }}</p>
                        </div>
                    @endif

                    @yield('content')
                </main>

                <footer class="relative z-10 border-t border-slate-100 px-8 py-4 text-center text-xs text-slate-400">
                    Urban Access &middot; PT. Distribution Point International
                </footer>
                </div>
            </div>
        </div>
    @else
        <header class="border-b border-slate-200 bg-white">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3 sm:px-6">
                <a href="{{ route('login') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/URBAN copy.png') }}" alt="Urban Access" class="h-9 w-auto object-contain">
                    <img src="{{ asset('images/dipointer.png') }}" alt="Dipointer" class="h-8 w-auto object-contain">
                    <span class="hidden h-7 w-px bg-slate-200 sm:block"></span>
                    <span class="hidden sm:block">
                        <span class="block text-sm font-semibold text-slate-900">Urban Access</span>
                        <span class="block text-xs text-slate-500">PT. Distribution Point International</span>
                    </span>
                </a>
            </div>
        </header>

        <main class="mx-auto w-full max-w-6xl px-4 py-8 sm:px-6">
            @yield('content')
        </main>
    @endauth

    @stack('scripts')
</body>
</html>
