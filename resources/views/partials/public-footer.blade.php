<footer class="bg-forest-dots text-stone-300 border-t border-emerald-900/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6 pb-8 border-b border-emerald-900/80">
            <div class="flex items-start gap-3 max-w-md">
                <img src="{{ asset('assets/images/bowo.png') }}" alt="BOWO Logo" class="h-9 w-9 object-contain shrink-0">
                <div>
                    <span class="font-display font-bold text-lg text-white tracking-tight block">BOWO</span>
                    <p class="text-sm text-emerald-100/75 mt-1 leading-relaxed">
                        Bank of Waste Online — pencatatan setoran sampah terpilah dan saldo nasabah secara transparan.
                    </p>
                </div>
            </div>

            <nav class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm font-medium" aria-label="Footer Navigation">
                <a href="{{ route('home') }}" class="text-emerald-100/80 hover:text-[#34D399] transition-colors">Beranda</a>
                <a href="{{ route('leaderboard') }}" class="text-emerald-100/80 hover:text-[#34D399] transition-colors">Leaderboard</a>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="text-emerald-100/80 hover:text-[#34D399] transition-colors">Dashboard Admin</a>
                    @else
                        <a href="{{ route('user.setor') }}" class="text-emerald-100/80 hover:text-[#34D399] transition-colors">Setor Sampah</a>
                        <a href="{{ route('user.dashboard') }}" class="text-emerald-100/80 hover:text-[#34D399] transition-colors">Dashboard</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="text-emerald-100/80 hover:text-[#34D399] transition-colors">Masuk</a>
                    <a href="{{ route('register') }}" class="text-[#34D399] hover:text-emerald-300 font-semibold transition-colors">Daftar</a>
                @endauth
            </nav>
        </div>

        <div class="pt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs text-emerald-200/60">
            <span>&copy; {{ date('Y') }} BOWO — Bank of Waste Online.</span>
            <span>Tabungan Sampah Terpilah</span>
        </div>
    </div>
</footer>
