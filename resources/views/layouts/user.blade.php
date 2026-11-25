<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('assets/images/bowo.png') }}?v=3">
    <title>{{ $title ?? 'Nasabah — BOWO' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-[#F5F4EE] text-stone-900 min-h-screen md:h-screen md:overflow-hidden flex flex-col md:flex-row antialiased overflow-x-hidden">

    {{-- Mobile Topbar --}}
    <header class="md:hidden bg-[#062C1E] text-white px-4 py-3 flex items-center justify-between sticky top-0 z-30 border-b border-emerald-900/70">
        <a href="{{ route('user.dashboard') }}" class="flex items-center gap-2.5">
            <img src="{{ asset('assets/images/bowo.png') }}" alt="BOWO Logo" class="h-7 w-7 object-contain">
            <span class="font-display font-extrabold text-lg tracking-tight text-white">BOWO</span>
        </a>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('user.profil') }}" class="w-8 h-8 rounded-full overflow-hidden bg-emerald-900 ring-2 ring-[#34D399]/50 flex items-center justify-center shrink-0" title="Profil Saya">
                @if(auth()->user() && auth()->user()->avatar_url)
                    <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                @else
                    <span class="text-xs font-bold text-[#34D399]">{{ strtoupper(substr(auth()->user()->name ?? 'N', 0, 1)) }}</span>
                @endif
            </a>
            <button
                type="button"
                data-drawer-toggle="user-sidebar"
                aria-controls="user-sidebar"
                aria-expanded="false"
                aria-label="Buka Menu"
                class="p-2 rounded-xl bg-emerald-900/80 text-emerald-100 hover:text-white focus:outline-none focus:ring-2 focus:ring-[#34D399] tactile-press"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </header>

    {{-- Mobile Backdrop --}}
    <div
        id="sidebar-backdrop"
        data-drawer-backdrop="user-sidebar"
        data-drawer-close="user-sidebar"
        class="fixed inset-0 bg-stone-950/60 backdrop-blur-xs z-40 hidden md:hidden"
    ></div>

    {{-- Deep Forest Nasabah Sidebar --}}
    <aside
        id="user-sidebar"
        data-drawer-backdrop="sidebar-backdrop"
        data-drawer-direction="left"
        data-drawer-breakpoint="768"
        class="fixed inset-y-0 left-0 z-50 w-72 md:w-64 bg-[#062C1E] text-emerald-100 flex flex-col p-5 space-y-6 transform -translate-x-full md:translate-x-0 md:sticky md:top-0 md:inset-auto md:h-screen md:shrink-0 md:overflow-y-auto transition-transform duration-200 ease-out shadow-2xl md:shadow-none border-r border-emerald-900/60"
    >
        <div class="flex items-center justify-between px-1">
            <a href="{{ route('user.dashboard') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('assets/images/bowo.png') }}" alt="BOWO Logo" class="h-8 w-8 object-contain">
                <div>
                    <span class="font-display font-extrabold text-xl tracking-tight text-white block leading-none">BOWO</span>
                    <span class="text-[10px] font-semibold uppercase tracking-widest text-[#34D399]">Nasabah</span>
                </div>
            </a>
            <button type="button" data-drawer-close="user-sidebar" aria-label="Tutup Menu" class="md:hidden p-1.5 text-emerald-300 hover:text-white rounded-lg focus:outline-none">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <nav class="flex-1 space-y-1.5 text-sm font-medium" aria-label="Navigasi Nasabah">
            <a href="{{ route('user.dashboard') }}" class="flex items-center gap-3 py-2.5 px-3.5 rounded-xl transition-colors {{ request()->routeIs('user.dashboard') ? 'bg-emerald-900/80 text-white font-semibold border-l-2 border-[#34D399]' : 'text-emerald-100/80 hover:bg-emerald-900/40 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('user.dashboard') ? 'text-[#34D399]' : 'opacity-75' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Ringkasan</span>
            </a>

            <a href="{{ route('user.setor') }}" class="flex items-center gap-3 py-2.5 px-3.5 rounded-xl transition-colors {{ request()->routeIs('user.setor*') ? 'bg-emerald-900/80 text-white font-semibold border-l-2 border-[#34D399]' : 'text-emerald-100/80 hover:bg-emerald-900/40 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('user.setor*') ? 'text-[#34D399]' : 'opacity-75' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                <span>Setor Sampah</span>
            </a>

            <a href="{{ route('user.riwayat') }}" class="flex items-center gap-3 py-2.5 px-3.5 rounded-xl transition-colors {{ request()->routeIs('user.riwayat*') ? 'bg-emerald-900/80 text-white font-semibold border-l-2 border-[#34D399]' : 'text-emerald-100/80 hover:bg-emerald-900/40 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('user.riwayat*') ? 'text-[#34D399]' : 'opacity-75' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                <span>Riwayat &amp; Saldo</span>
            </a>

            <a href="{{ route('user.profil') }}" class="flex items-center gap-3 py-2.5 px-3.5 rounded-xl transition-colors {{ request()->routeIs('user.profil*') ? 'bg-emerald-900/80 text-white font-semibold border-l-2 border-[#34D399]' : 'text-emerald-100/80 hover:bg-emerald-900/40 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('user.profil*') ? 'text-[#34D399]' : 'opacity-75' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <span>Profil</span>
            </a>

            <a href="{{ route('leaderboard') }}" class="flex items-center gap-3 py-2.5 px-3.5 rounded-xl transition-colors {{ request()->routeIs('leaderboard') ? 'bg-emerald-900/80 text-white font-semibold border-l-2 border-[#34D399]' : 'text-emerald-100/80 hover:bg-emerald-900/40 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0 {{ request()->routeIs('leaderboard') ? 'text-[#34D399]' : 'opacity-75' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                <span>Leaderboard</span>
            </a>

            <div class="pt-3 mt-3 border-t border-emerald-900/70">
                <form action="{{ route('logout') }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 py-2.5 px-3.5 text-rose-300 hover:bg-rose-950/60 hover:text-rose-200 rounded-xl transition-colors text-left font-medium cursor-pointer">
                        <svg class="w-5 h-5 shrink-0 opacity-85" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </nav>

        <a href="{{ route('user.profil') }}" class="flex items-center gap-3 pt-4 border-t border-emerald-900/70 hover:bg-emerald-900/40 p-2 -mx-2 rounded-xl transition-colors group">
            <div class="w-9 h-9 rounded-full overflow-hidden bg-emerald-900 ring-2 ring-[#34D399]/35 flex items-center justify-center shrink-0">
                @if(auth()->user() && auth()->user()->avatar_url)
                    <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                @else
                    <span class="text-sm font-bold text-[#34D399]">
                        {{ strtoupper(substr(auth()->user()->name ?? 'N', 0, 1)) }}
                    </span>
                @endif
            </div>
            <div class="min-w-0 flex-1">
                <div class="text-[11px] text-emerald-300/80 group-hover:text-[#34D399] transition-colors">Nasabah</div>
                <b class="text-white block text-xs truncate">{{ auth()->user()->name ?? 'Nasabah' }}</b>
            </div>
            <svg class="w-4 h-4 text-[#34D399] opacity-0 group-hover:opacity-100 transition-opacity shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </aside>

    {{-- Main Content Area --}}
    <main class="flex-1 p-4 sm:p-6 lg:p-8 min-w-0 h-full overflow-y-auto">
        {{-- Flash Notifications --}}
        @if(session('success'))
            <div role="alert" data-flash-alert class="bg-emerald-50 border border-emerald-300 text-emerald-900 px-4 py-3 rounded-xl text-sm mb-6 flex items-center justify-between gap-3 shadow-xs">
                <span class="font-medium">{{ session('success') }}</span>
                <button type="button" data-flash-dismiss aria-label="Tutup notifikasi" class="text-emerald-700 hover:text-emerald-950 font-bold text-lg leading-none px-1 cursor-pointer">&times;</button>
            </div>
        @endif

        @if(session('warning'))
            <div role="alert" data-flash-alert class="bg-amber-50 border border-amber-300 text-amber-900 px-4 py-3 rounded-xl text-sm mb-6 flex items-center justify-between gap-3 shadow-xs">
                <span class="font-medium">{{ session('warning') }}</span>
                <button type="button" data-flash-dismiss aria-label="Tutup notifikasi" class="text-amber-700 hover:text-amber-950 font-bold text-lg leading-none px-1 cursor-pointer">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <div role="alert" data-flash-alert class="bg-rose-50 border border-rose-300 text-rose-900 px-4 py-3 rounded-xl text-sm mb-6 flex items-center justify-between gap-3 shadow-xs">
                <span class="font-medium">{{ session('error') }}</span>
                <button type="button" data-flash-dismiss aria-label="Tutup notifikasi" class="text-rose-700 hover:text-rose-950 font-bold text-lg leading-none px-1 cursor-pointer">&times;</button>
            </div>
        @endif

        @if($errors->any())
            <div role="alert" data-flash-alert class="bg-rose-50 border border-rose-300 text-rose-900 px-4 py-3 rounded-xl text-sm mb-6 flex items-start justify-between gap-3 shadow-xs">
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
