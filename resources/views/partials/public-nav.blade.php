<header class="sticky top-0 z-30 bg-[#F5F4EE]/90 backdrop-blur-md border-b border-stone-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
        {{-- Brand --}}
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0 group">
            <img src="{{ asset('assets/images/bowo.png') }}" alt="BOWO Logo" class="h-8 w-8 object-contain">
            <div class="leading-tight">
                <span class="font-display font-extrabold text-lg tracking-tight text-stone-900 group-hover:text-emerald-700 transition-colors">BOWO</span>
                <span class="hidden sm:inline-block ml-1.5 text-[11px] font-semibold uppercase tracking-wider text-emerald-700 bg-emerald-100/80 border border-emerald-200 px-2 py-0.5 rounded-full">Bank Sampah</span>
            </div>
        </a>

        {{-- Desktop Navigation --}}
        <nav class="hidden md:flex items-center gap-1 text-sm font-medium" aria-label="Navigasi Utama">
            <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-xl transition-colors {{ request()->routeIs('home') ? 'bg-stone-900 text-white font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-200/60' }}">
                Beranda
            </a>
            <a href="{{ route('leaderboard') }}" class="px-3.5 py-2 rounded-xl transition-colors {{ request()->routeIs('leaderboard') ? 'bg-stone-900 text-white font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-200/60' }}">
                Leaderboard
            </a>
        </nav>

        {{-- Desktop Auth Actions --}}
        <div class="hidden md:flex items-center gap-2.5 shrink-0">
            @auth
                @php
                    $dashboardRoute = auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard');
                @endphp
                <a href="{{ $dashboardRoute }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold tactile-press shadow-sm">
                    <span>Dashboard</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-3.5 py-2 rounded-xl border border-stone-300 bg-white hover:bg-stone-100 text-stone-700 text-sm font-semibold tactile-press cursor-pointer">
                        Keluar
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl text-sm font-semibold text-stone-700 hover:text-stone-900 hover:bg-stone-200/60 transition-colors">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold tactile-press shadow-sm">
                    Daftar
                </a>
            @endauth
        </div>

        {{-- Mobile Hamburger Trigger --}}
        <button
            type="button"
            data-drawer-toggle="public-mobile-drawer"
            aria-controls="public-mobile-drawer"
            aria-expanded="false"
            aria-label="Buka menu navigasi"
            class="md:hidden inline-flex items-center justify-center p-2 rounded-xl border border-stone-300 bg-white text-stone-700 hover:bg-stone-100 focus:outline-none focus:ring-2 focus:ring-emerald-600 tactile-press"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </div>
</header>

{{-- Mobile Drawer Backdrop (sibling outside sticky backdrop-blur header) --}}
<div
    id="public-mobile-backdrop"
    data-drawer-backdrop="public-mobile-drawer"
    data-drawer-close="public-mobile-drawer"
    class="fixed inset-0 bg-stone-950/50 backdrop-blur-xs z-40 hidden md:hidden"
></div>

{{-- Mobile Slide Drawer --}}
<aside
    id="public-mobile-drawer"
    data-drawer-backdrop="public-mobile-backdrop"
    data-drawer-direction="right"
    data-drawer-breakpoint="768"
    aria-label="Menu Mobile"
    class="fixed inset-y-0 right-0 z-50 w-72 max-w-[85vw] bg-[#F5F4EE] border-l border-stone-200 p-5 flex flex-col justify-between transform translate-x-full transition-transform duration-200 ease-out md:hidden shadow-2xl"
>
    <div class="space-y-6">
        <div class="flex items-center justify-between pb-4 border-b border-stone-200">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('assets/images/bowo.png') }}" alt="BOWO Logo" class="h-7 w-7 object-contain">
                <span class="font-display font-extrabold text-lg text-stone-900">BOWO</span>
            </a>
            <button
                type="button"
                data-drawer-close="public-mobile-drawer"
                aria-label="Tutup menu"
                class="p-1.5 rounded-lg text-stone-500 hover:text-stone-900 hover:bg-stone-200/70"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <nav class="space-y-1.5 text-sm font-medium">
            <a href="{{ route('home') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl {{ request()->routeIs('home') ? 'bg-stone-900 text-white font-semibold' : 'text-stone-700 hover:bg-stone-200/70' }}">
                <span>Beranda</span>
            </a>
            <a href="{{ route('leaderboard') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl {{ request()->routeIs('leaderboard') ? 'bg-stone-900 text-white font-semibold' : 'text-stone-700 hover:bg-stone-200/70' }}">
                <span>Leaderboard</span>
            </a>
        </nav>
    </div>

    <div class="pt-4 border-t border-stone-200 space-y-2.5">
        @auth
            @php
                $dashboardRoute = auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard');
            @endphp
            <a href="{{ $dashboardRoute }}" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold tactile-press">
                <span>Dashboard</span>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full px-4 py-2.5 rounded-xl border border-stone-300 bg-white hover:bg-stone-100 text-stone-700 text-sm font-semibold tactile-press cursor-pointer">
                    Keluar
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-stone-300 bg-white hover:bg-stone-100 text-stone-800 text-sm font-semibold tactile-press">
                Masuk
            </a>
            <a href="{{ route('register') }}" class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold tactile-press">
                Daftar
            </a>
        @endauth
    </div>
</aside>
