@extends('layouts.app', ['title' => 'Leaderboard — BOWO'])

@section('body')
    @include('partials.public-nav')

    <main class="py-10 sm:py-14 bg-[#F5F4EE] min-h-[70vh]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 sm:space-y-10">
            {{-- Concise Page Header --}}
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 border-b border-stone-200/90 pb-6">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-emerald-700 block">Top 10 Kontributor</span>
                    <h1 class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight text-stone-900 mt-1">
                        Peringkat Nasabah
                    </h1>
                </div>
                <a href="{{ auth()->check() && auth()->user()->role !== 'admin' ? route('user.setor') : route('home') }}" class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-emerald-700 hover:text-emerald-800 transition-colors">
                    <span>{{ auth()->check() && auth()->user()->role !== 'admin' ? 'Setor Sampah Sekarang' : 'Kembali ke Beranda' }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
            </div>

            @if($rankings->isEmpty())
                <div class="bg-white border border-stone-200/90 rounded-2xl p-10 text-center shadow-[0_1px_2px_rgba(0,0,0,0.03)] space-y-3">
                    <p class="font-display text-lg font-bold text-stone-900">Belum ada nasabah di peringkat</p>
                    <p class="text-sm text-stone-500">Daftar dan selesaikan setoran terverifikasi pertama Anda untuk masuk papan peringkat.</p>
                    <div class="pt-2">
                        <a href="{{ auth()->check() ? route('home') : route('register') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold tactile-press">
                            {{ auth()->check() ? 'Kembali ke Beranda' : 'Daftar Sekarang' }}
                        </a>
                    </div>
                </div>
            @else
                @php
                    $top1 = $rankings->get(0);
                    $top2 = $rankings->get(1);
                    $top3 = $rankings->get(2);
                    $rest = $rankings->slice(3);
                @endphp

                {{-- True 2 — 1 — 3 Podium (stacks 1, 2, 3 on 360px mobile; 2 - 1 - 3 on sm+) --}}
                <section aria-label="Podium 3 Besar">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5 items-end">
                        {{-- Rank #2 (Left on sm+, 2nd on mobile) --}}
                        @if($top2)
                            @php
                                $initial2 = strtoupper(mb_substr($top2->name, 0, 1));
                                $weight2 = (float) ($top2->total_weight ?? 0);
                            @endphp
                            <article class="order-2 sm:order-1 bg-white border border-stone-200/90 rounded-2xl p-5 sm:p-6 shadow-[0_1px_2px_rgba(0,0,0,0.03)] text-center flex flex-col items-center gap-3 min-w-0">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-stone-100 border border-stone-300/80 text-xs font-bold text-stone-700 tabular-nums">
                                    #2
                                </span>

                                <div class="w-16 h-16 rounded-full overflow-hidden bg-stone-100 ring-2 ring-stone-300 flex items-center justify-center shrink-0">
                                    @if($top2->avatar_url)
                                        <img src="{{ $top2->avatar_url }}" alt="{{ $top2->name }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="font-display text-xl font-extrabold text-stone-700">{{ $initial2 }}</span>
                                    @endif
                                </div>

                                <div class="w-full min-w-0">
                                    <h2 class="font-display text-base sm:text-lg font-bold text-stone-900 truncate">{{ $top2->name }}</h2>
                                    <p class="text-xs text-stone-500 mt-0.5 tabular-nums">
                                        {{ number_format($weight2, 1, ',', '.') }} kg terverifikasi
                                    </p>
                                </div>

                                <div class="w-full pt-3 border-t border-stone-100">
                                    <span class="font-display text-xl sm:text-2xl font-extrabold text-emerald-700 tabular-nums">
                                        {{ number_format($top2->points, 0, ',', '.') }} <span class="text-xs font-semibold text-stone-500">Pts</span>
                                    </span>
                                </div>
                            </article>
                        @endif

                        {{-- Rank #1 (Elevated Center on sm+, 1st on mobile) --}}
                        @if($top1)
                            @php
                                $initial1 = strtoupper(mb_substr($top1->name, 0, 1));
                                $weight1 = (float) ($top1->total_weight ?? 0);
                                $centerClass = !$top2 && !$top3 ? 'sm:col-start-2' : '';
                            @endphp
                            <article class="order-1 sm:order-2 {{ $centerClass }} bg-forest-dots border border-amber-400/60 rounded-2xl p-6 sm:p-7 sm:pb-8 text-white shadow-xl text-center flex flex-col items-center gap-3.5 min-w-0">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#F59E0B] text-stone-950 text-xs font-extrabold tabular-nums shadow-sm">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M5 16L3 5l5.5 5L12 4l3.5 6L21 5l-2 11H5zm0 3a1 1 0 001 1h12a1 1 0 001-1v-1H5v1z"/>
                                    </svg>
                                    <span>#1 Juara</span>
                                </span>

                                <div class="w-20 h-20 rounded-full overflow-hidden bg-emerald-900 ring-4 ring-[#F59E0B]/75 flex items-center justify-center shrink-0">
                                    @if($top1->avatar_url)
                                        <img src="{{ $top1->avatar_url }}" alt="{{ $top1->name }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="font-display text-2xl font-extrabold text-[#F59E0B]">{{ $initial1 }}</span>
                                    @endif
                                </div>

                                <div class="w-full min-w-0">
                                    <h2 class="font-display text-lg sm:text-xl font-extrabold text-white truncate">{{ $top1->name }}</h2>
                                    <p class="text-xs text-emerald-100/80 mt-0.5 tabular-nums">
                                        {{ number_format($weight1, 1, ',', '.') }} kg terverifikasi
                                    </p>
                                </div>

                                <div class="w-full pt-3.5 border-t border-emerald-900/80">
                                    <span class="font-display text-2xl sm:text-3xl font-extrabold text-[#34D399] tabular-nums">
                                        {{ number_format($top1->points, 0, ',', '.') }} <span class="text-xs font-semibold text-emerald-200/80">Pts</span>
                                    </span>
                                </div>
                            </article>
                        @endif

                        {{-- Rank #3 (Right on sm+, 3rd on mobile) --}}
                        @if($top3)
                            @php
                                $initial3 = strtoupper(mb_substr($top3->name, 0, 1));
                                $weight3 = (float) ($top3->total_weight ?? 0);
                            @endphp
                            <article class="order-3 sm:order-3 bg-white border border-stone-200/90 rounded-2xl p-5 sm:p-6 shadow-[0_1px_2px_rgba(0,0,0,0.03)] text-center flex flex-col items-center gap-3 min-w-0">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 border border-amber-300/80 text-xs font-bold text-amber-800 tabular-nums">
                                    #3
                                </span>

                                <div class="w-16 h-16 rounded-full overflow-hidden bg-amber-50 ring-2 ring-amber-300/80 flex items-center justify-center shrink-0">
                                    @if($top3->avatar_url)
                                        <img src="{{ $top3->avatar_url }}" alt="{{ $top3->name }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="font-display text-xl font-extrabold text-amber-800">{{ $initial3 }}</span>
                                    @endif
                                </div>

                                <div class="w-full min-w-0">
                                    <h2 class="font-display text-base sm:text-lg font-bold text-stone-900 truncate">{{ $top3->name }}</h2>
                                    <p class="text-xs text-stone-500 mt-0.5 tabular-nums">
                                        {{ number_format($weight3, 1, ',', '.') }} kg terverifikasi
                                    </p>
                                </div>

                                <div class="w-full pt-3 border-t border-stone-100">
                                    <span class="font-display text-xl sm:text-2xl font-extrabold text-emerald-700 tabular-nums">
                                        {{ number_format($top3->points, 0, ',', '.') }} <span class="text-xs font-semibold text-stone-500">Pts</span>
                                    </span>
                                </div>
                            </article>
                        @endif
                    </div>
                </section>

                {{-- Ranks #4-#10: Responsive Hybrid Table-to-Card --}}
                @if($rest->isNotEmpty())
                    <section aria-label="Peringkat 4 sampai 10" class="space-y-3">
                        <h2 class="font-display text-lg font-bold text-stone-900">Peringkat #4 &ndash; #{{ $rankings->count() }}</h2>

                        {{-- Desktop Table (md+) --}}
                        <div class="hidden md:block bg-white border border-stone-200/90 rounded-2xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-stone-200/80 bg-stone-50/80 text-[11px] font-semibold uppercase tracking-wider text-stone-500">
                                        <th class="py-3.5 px-5 w-24">Peringkat</th>
                                        <th class="py-3.5 px-5">Nasabah</th>
                                        <th class="py-3.5 px-5 text-right">Total Berat</th>
                                        <th class="py-3.5 px-5 text-right">Poin</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-stone-100 text-sm">
                                    @foreach($rest as $rank)
                                        @php
                                            $pos = $loop->iteration + 3;
                                            $initial = strtoupper(mb_substr($rank->name, 0, 1));
                                            $weight = (float) ($rank->total_weight ?? 0);
                                        @endphp
                                        <tr class="hover:bg-stone-50/80 transition-colors">
                                            <td class="py-3.5 px-5 font-display font-bold text-stone-600 tabular-nums">
                                                #{{ $pos }}
                                            </td>
                                            <td class="py-3.5 px-5">
                                                <div class="flex items-center gap-3 min-w-0">
                                                    <div class="w-9 h-9 rounded-full overflow-hidden bg-emerald-50 border border-emerald-200/80 flex items-center justify-center shrink-0">
                                                        @if($rank->avatar_url)
                                                            <img src="{{ $rank->avatar_url }}" alt="{{ $rank->name }}" class="w-full h-full object-cover">
                                                        @else
                                                            <span class="font-display text-xs font-bold text-emerald-700">{{ $initial }}</span>
                                                        @endif
                                                    </div>
                                                    <span class="font-semibold text-stone-900 truncate">{{ $rank->name }}</span>
                                                </div>
                                            </td>
                                            <td class="py-3.5 px-5 text-right font-medium text-stone-600 tabular-nums">
                                                {{ number_format($weight, 1, ',', '.') }} kg
                                            </td>
                                            <td class="py-3.5 px-5 text-right font-display font-bold text-emerald-700 tabular-nums">
                                                {{ number_format($rank->points, 0, ',', '.') }} Pts
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Mobile Compact Cards (<768px) --}}
                        <div class="md:hidden space-y-2.5">
                            @foreach($rest as $rank)
                                @php
                                    $pos = $loop->iteration + 3;
                                    $initial = strtoupper(mb_substr($rank->name, 0, 1));
                                    $weight = (float) ($rank->total_weight ?? 0);
                                @endphp
                                <div class="bg-white border border-stone-200/90 rounded-2xl p-4 shadow-[0_1px_2px_rgba(0,0,0,0.03)] flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <span class="w-8 h-8 rounded-full bg-stone-100 border border-stone-200 flex items-center justify-center font-display text-xs font-bold text-stone-700 tabular-nums shrink-0">
                                            #{{ $pos }}
                                        </span>
                                        <div class="w-9 h-9 rounded-full overflow-hidden bg-emerald-50 border border-emerald-200/80 flex items-center justify-center shrink-0">
                                            @if($rank->avatar_url)
                                                <img src="{{ $rank->avatar_url }}" alt="{{ $rank->name }}" class="w-full h-full object-cover">
                                            @else
                                                <span class="font-display text-xs font-bold text-emerald-700">{{ $initial }}</span>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <h3 class="font-semibold text-sm text-stone-900 truncate">{{ $rank->name }}</h3>
                                            <p class="text-xs text-stone-500 tabular-nums">{{ number_format($weight, 1, ',', '.') }} kg</p>
                                        </div>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <span class="font-display font-bold text-base text-emerald-700 tabular-nums">
                                            {{ number_format($rank->points, 0, ',', '.') }}
                                        </span>
                                        <span class="block text-[11px] font-medium text-stone-500">Pts</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endif
        </div>
    </main>

    @include('partials.public-footer')
@endsection
