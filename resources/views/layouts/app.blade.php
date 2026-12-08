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
        <div class="flex min-h-screen flex-col lg:flex-row">
            <header class="flex items-center justify-between border-b border-slate-200 bg-white px-4 py-3 lg:hidden">
                <a href="{{ route('data-user.index') }}" class="flex items-center gap-2.5">
                    <img src="{{ asset('images/URBAN copy.png') }}" alt="Urban Access" class="h-7 w-auto object-contain">
                    <img src="{{ asset('images/dipointer.png') }}" alt="Dipointer" class="h-6 w-auto object-contain">
                </a>
                <button id="sidebar-toggle" type="button" aria-controls="app-sidebar" aria-expanded="false" aria-label="Buka menu navigasi"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
            </header>

            <button id="sidebar-backdrop" type="button" aria-label="Tutup menu navigasi"
                    class="fixed inset-0 z-40 hidden bg-slate-900/30 lg:hidden"></button>

            {{-- Sidebar kiri (dominan putih/abu sangat lembut dengan garis tipis) --}}
            <aside id="app-sidebar" class="group/sidebar fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full shrink-0 flex-col justify-between overflow-y-auto border-r border-slate-200 bg-[#FAFAFA] transition-transform duration-200 ease-out lg:relative lg:inset-auto lg:z-auto lg:w-[4.75rem] lg:translate-x-0 lg:overflow-hidden lg:border-b-0 lg:hover:w-64 lg:hover:overflow-visible lg:border-r lg:transition-[width] lg:duration-300">
                <div>
                    {{-- Logo Urban Access + Dipointer --}}
                    <div class="border-b border-slate-200 px-4 py-4">
                        <a href="{{ route('data-user.index') }}" class="flex items-center justify-center gap-2.5 focus:outline-none lg:group-hover/sidebar:justify-start">
                            <img src="{{ asset('images/dipointer.png') }}" alt="Dipointer" class="hidden h-8 w-auto object-contain lg:block lg:group-hover/sidebar:hidden">
                            <span class="flex items-center gap-2.5 lg:hidden lg:group-hover/sidebar:flex">
                                <img src="{{ asset('images/URBAN copy.png') }}" alt="Urban Access" class="h-8 w-auto object-contain">
                                <img src="{{ asset('images/dipointer.png') }}" alt="Dipointer" class="h-7 w-auto object-contain">
                            </span>
                        </a>
                        <p class="mt-1.5 text-[11px] font-medium text-slate-500 lg:hidden lg:group-hover/sidebar:block">Urban Access &middot; PT. DPI</p>
                    </div>

                    {{-- Menu utama --}}
                    <nav aria-label="Menu utama" class="space-y-6 px-3 py-5">
                        <div>
                            <p class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 lg:hidden lg:group-hover/sidebar:block">Menu Utama</p>
                            <div class="space-y-1">
                                <a href="{{ route('data-user.index') }}"
                                   @if (request()->routeIs('data-user.index') || request()->routeIs('data-user.show') || request()->routeIs('data-user.edit') || request()->routeIs('data-user.invoices*')) aria-current="page" @endif
                                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition lg:justify-center lg:group-hover/sidebar:justify-start {{ (request()->routeIs('data-user.index') || request()->routeIs('data-user.show') || request()->routeIs('data-user.edit') || request()->routeIs('data-user.invoices*')) ? 'border border-slate-200 bg-white font-semibold text-slate-900 shadow-xs' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}">
                                    <svg class="h-4 w-4 {{ (request()->routeIs('data-user.index') || request()->routeIs('data-user.show') || request()->routeIs('data-user.edit') || request()->routeIs('data-user.invoices*')) ? 'text-blue-600' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                    </svg>
                                    <span class="lg:hidden lg:group-hover/sidebar:inline">Master Pelanggan</span>
                                    @if (request()->routeIs('data-user.index') || request()->routeIs('data-user.show') || request()->routeIs('data-user.edit') || request()->routeIs('data-user.invoices*'))
                                        <span class="ml-auto h-1.5 w-1.5 rounded-full bg-amber-400 lg:hidden lg:group-hover/sidebar:inline-block"></span>
                                    @endif
                                </a>

                                <a href="{{ route('invoices.index') }}"
                                   @if (request()->routeIs('invoices.*')) aria-current="page" @endif
                                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition lg:justify-center lg:group-hover/sidebar:justify-start {{ request()->routeIs('invoices.*') ? 'border border-slate-200 bg-white font-semibold text-slate-900 shadow-xs' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}">
                                    <svg class="h-4 w-4 {{ request()->routeIs('invoices.*') ? 'text-blue-600' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                    </svg>
                                    <span class="lg:hidden lg:group-hover/sidebar:inline">Semua Invoice</span>
                                    @if (request()->routeIs('invoices.*'))
                                        <span class="ml-auto h-1.5 w-1.5 rounded-full bg-amber-400 lg:hidden lg:group-hover/sidebar:inline-block"></span>
                                    @endif
                                </a>

                                <a href="{{ route('data-user.create') }}"
                                   @if (request()->routeIs('data-user.create')) aria-current="page" @endif
                                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition lg:justify-center lg:group-hover/sidebar:justify-start {{ request()->routeIs('data-user.create') ? 'border border-slate-200 bg-white font-semibold text-slate-900 shadow-xs' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}">
                                    <svg class="h-4 w-4 {{ request()->routeIs('data-user.create') ? 'text-blue-600' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                                    </svg>
                                    <span class="lg:hidden lg:group-hover/sidebar:inline">Tambah User</span>
                                </a>
                            </div>
                        </div>

                        <div>
                            <p class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 lg:hidden lg:group-hover/sidebar:block">Data Excel</p>
                            <div class="space-y-1">
                                <a href="{{ route('data-user.import') }}"
                                   @if (request()->routeIs('data-user.import*')) aria-current="page" @endif
                                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition lg:justify-center lg:group-hover/sidebar:justify-start {{ request()->routeIs('data-user.import*') ? 'border border-slate-200 bg-white font-semibold text-slate-900 shadow-xs' : 'text-slate-600 hover:bg-white/70 hover:text-slate-900' }}">
                                    <svg class="h-4 w-4 {{ request()->routeIs('data-user.import*') ? 'text-blue-600' : 'text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 7.5 12 3m0 0L7.5 7.5M12 3v13.5" />
                                    </svg>
                                    <span class="lg:hidden lg:group-hover/sidebar:inline">Import Excel</span>
                                </a>

                                <a href="{{ route('data-user.export') }}"
                                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-white/70 hover:text-slate-900 lg:justify-center lg:group-hover/sidebar:justify-start">
                                    <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                    </svg>
                                    <span class="lg:hidden lg:group-hover/sidebar:inline">Export Excel</span>
                                </a>
                            </div>
                        </div>
                    </nav>
                </div>

                {{-- Footer user + logout --}}
                <div class="border-t border-slate-200 px-4 py-3.5">
                    <div class="flex items-center justify-between gap-2 lg:justify-center lg:group-hover/sidebar:justify-between">
                        <div class="flex min-w-0 items-center gap-2.5">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-50 text-xs font-bold text-blue-700 ring-1 ring-inset ring-blue-200">
                                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
                            </span>
                            <div class="min-w-0 lg:hidden lg:group-hover/sidebar:block">
                                <p class="truncate text-xs font-semibold text-slate-900">{{ auth()->user()->name ?? 'Admin' }}</p>
                                <p class="truncate text-[11px] text-slate-500">{{ auth()->user()->email ?? '' }}</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="lg:hidden lg:group-hover/sidebar:block">
                            @csrf
                            <button type="submit" title="Keluar"
                                    class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-600 transition hover:border-slate-300 hover:text-slate-900">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            {{-- Area konten utama --}}
            <div class="relative flex min-w-0 flex-1 flex-col overflow-x-hidden bg-white">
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
    @auth
        <script>
            (() => {
                const toggle = document.getElementById('sidebar-toggle');
                const sidebar = document.getElementById('app-sidebar');
                const backdrop = document.getElementById('sidebar-backdrop');

                if (!toggle || !sidebar || !backdrop) {
                    return;
                }

                const closeSidebar = () => {
                    sidebar.classList.add('-translate-x-full');
                    backdrop.classList.add('hidden');
                    toggle.setAttribute('aria-expanded', 'false');
                    toggle.setAttribute('aria-label', 'Buka menu navigasi');
                };

                toggle.addEventListener('click', () => {
                    const isExpanded = toggle.getAttribute('aria-expanded') === 'true';

                    if (isExpanded) {
                        closeSidebar();
                        return;
                    }

                    sidebar.classList.remove('-translate-x-full');
                    backdrop.classList.remove('hidden');
                    toggle.setAttribute('aria-expanded', 'true');
                    toggle.setAttribute('aria-label', 'Tutup menu navigasi');
                });

                backdrop.addEventListener('click', closeSidebar);
                sidebar.querySelectorAll('nav a').forEach((link) => {
                    link.addEventListener('click', closeSidebar);
                });
                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') {
                        closeSidebar();
                    }
                });
            })();
        </script>
    @endauth
</body>
</html>
