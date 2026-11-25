<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('assets/images/bowo.png') }}?v=3">
    <title>{{ $title ?? 'Admin — BOWO' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-[#F5F4EE] text-stone-900 min-h-screen md:h-screen md:overflow-hidden flex flex-col md:flex-row antialiased overflow-x-hidden">

    {{-- Mobile Topbar --}}
    <header class="md:hidden bg-stone-950 text-white px-4 py-3 flex items-center justify-between sticky top-0 z-30 border-b border-stone-800 no-print">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
            <img src="{{ asset('assets/images/bowo.png') }}" alt="BOWO Logo" class="h-7 w-7 object-contain">
            <span class="font-display font-extrabold text-lg tracking-tight text-white">BOWO <span class="text-[#34D399] font-semibold text-sm">Admin</span></span>
        </a>
        <button
            type="button"
            data-drawer-toggle="admin-sidebar"
            aria-controls="admin-sidebar"
            aria-expanded="false"
            aria-label="Buka Menu"
            class="p-2 rounded-xl bg-stone-900 text-stone-300 hover:text-white focus:outline-none focus:ring-2 focus:ring-[#34D399] tactile-press"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </header>

    {{-- Mobile Backdrop --}}
    <div
        id="sidebar-backdrop"
        data-drawer-backdrop="admin-sidebar"
        data-drawer-close="admin-sidebar"
        class="fixed inset-0 bg-stone-950/60 backdrop-blur-xs z-40 hidden md:hidden no-print"
    ></div>

    {{-- Stone-950 Admin Sidebar --}}
    <aside
        id="admin-sidebar"
        data-drawer-backdrop="sidebar-backdrop"
        data-drawer-direction="left"
        data-drawer-breakpoint="768"
        class="fixed inset-y-0 left-0 z-50 w-72 md:w-64 bg-stone-950 text-stone-300 flex flex-col p-5 space-y-6 no-print transform -translate-x-full md:translate-x-0 md:sticky md:top-0 md:inset-auto md:h-screen md:shrink-0 md:overflow-y-auto transition-transform duration-200 ease-out shadow-2xl md:shadow-none border-r border-stone-800"
    >
        <div class="flex items-center justify-between px-1">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('assets/images/bowo.png') }}" alt="BOWO Logo" class="h-8 w-8 object-contain">
                <div>
                    <span class="font-display font-extrabold text-xl tracking-tight text-white block leading-none">BOWO</span>
                    <span class="text-[10px] font-semibold uppercase tracking-widest text-[#F59E0B]">Admin Panel</span>
                </div>
            </a>
            <button type="button" data-drawer-close="admin-sidebar" aria-label="Tutup Menu" class="md:hidden p-1.5 text-stone-400 hover:text-white rounded-lg focus:outline-none">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <nav class="flex-1 space-y-1.5 text-sm font-medium" aria-label="Navigasi Admin">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 py-2.5 px-3.5 rounded-xl transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-stone-900 text-white font-semibold border-l-2 border-[#34D399]' : 'text-stone-300 hover:bg-stone-900/70 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('admin.dashboard') ? 'text-[#34D399]' : 'opacity-75' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                <span>Verifikasi &amp; Antrean</span>
            </a>

            <a href="{{ route('admin.wastes') }}" class="flex items-center gap-3 py-2.5 px-3.5 rounded-xl transition-colors {{ request()->routeIs('admin.wastes*') ? 'bg-stone-900 text-white font-semibold border-l-2 border-[#34D399]' : 'text-stone-300 hover:bg-stone-900/70 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('admin.wastes*') ? 'text-[#34D399]' : 'opacity-75' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                <span>Jenis Sampah</span>
            </a>

            <a href="{{ route('admin.reports') }}" class="flex items-center gap-3 py-2.5 px-3.5 rounded-xl transition-colors {{ request()->routeIs('admin.reports') ? 'bg-stone-900 text-white font-semibold border-l-2 border-[#34D399]' : 'text-stone-300 hover:bg-stone-900/70 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('admin.reports') ? 'text-[#34D399]' : 'opacity-75' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                <span>Laporan Rekap</span>
            </a>

            <div class="pt-3 mt-3 border-t border-stone-800">
                <form action="{{ route('logout') }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 py-2.5 px-3.5 text-rose-400 hover:bg-stone-900 hover:text-rose-300 rounded-xl transition-colors text-left font-medium cursor-pointer">
                        <svg class="w-5 h-5 shrink-0 opacity-85" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </nav>

        <div class="flex items-center gap-3 pt-4 border-t border-stone-800 px-1">
            <div class="w-9 h-9 rounded-full bg-stone-900 ring-2 ring-[#F59E0B]/40 flex items-center justify-center shrink-0">
                <span class="text-sm font-bold text-[#F59E0B]">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[11px] text-stone-400">Administrator</div>
                <b class="text-stone-100 block text-xs truncate">{{ auth()->user()->name ?? 'Administrator' }}</b>
            </div>
        </div>
    </aside>

    {{-- Main Content Area --}}
    <main class="flex-1 p-4 sm:p-6 lg:p-8 min-w-0 h-full overflow-y-auto">
        {{-- Flash Notifications --}}
        @if(session('success'))
            <div role="alert" data-flash-alert class="no-print bg-emerald-50 border border-emerald-300 text-emerald-900 px-4 py-3 rounded-xl text-sm mb-6 flex items-center justify-between gap-3 shadow-xs">
                <span class="font-medium">{{ session('success') }}</span>
                <button type="button" data-flash-dismiss aria-label="Tutup notifikasi" class="text-emerald-700 hover:text-emerald-950 font-bold text-lg leading-none px-1 cursor-pointer">&times;</button>
            </div>
        @endif

        @if(session('warning'))
            <div role="alert" data-flash-alert class="no-print bg-amber-50 border border-amber-300 text-amber-900 px-4 py-3 rounded-xl text-sm mb-6 flex items-center justify-between gap-3 shadow-xs">
                <span class="font-medium">{{ session('warning') }}</span>
                <button type="button" data-flash-dismiss aria-label="Tutup notifikasi" class="text-amber-700 hover:text-amber-950 font-bold text-lg leading-none px-1 cursor-pointer">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <div role="alert" data-flash-alert class="no-print bg-rose-50 border border-rose-300 text-rose-900 px-4 py-3 rounded-xl text-sm mb-6 flex items-center justify-between gap-3 shadow-xs">
                <span class="font-medium">{{ session('error') }}</span>
                <button type="button" data-flash-dismiss aria-label="Tutup notifikasi" class="text-rose-700 hover:text-rose-950 font-bold text-lg leading-none px-1 cursor-pointer">&times;</button>
            </div>
        @endif

        @if($errors->any())
            <div role="alert" data-flash-alert class="no-print bg-rose-50 border border-rose-300 text-rose-900 px-4 py-3 rounded-xl text-sm mb-6 flex items-start justify-between gap-3 shadow-xs">
                <ul class="list-disc pl-5 space-y-1 font-medium">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
                <button type="button" data-flash-dismiss aria-label="Tutup notifikasi" class="text-rose-700 hover:text-rose-950 font-bold text-lg leading-none px-1 cursor-pointer">&times;</button>
            </div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
