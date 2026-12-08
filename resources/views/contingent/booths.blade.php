
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#480913">
    <title>Daftar Booth | PROCOMA 2026</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        procoma: {
                            maroon: '#650D1B',
                            dark: '#480913',
                            gold: '#D8B45A',
                            cream: '#FBF8F0'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { -webkit-tap-highlight-color: transparent; }
        .bottom-safe { padding-bottom: calc(82px + env(safe-area-inset-bottom)); }
    </style>
</head>

<body class="min-h-screen bg-slate-50 text-slate-800">

@php
    $currentPage = 'booths';
@endphp

<!-- Header -->
<header class="sticky top-0 z-30 bg-procoma-dark text-white shadow-md">
    <div class="mx-auto flex max-w-5xl items-center gap-3 px-4 py-3.5">
        <a href="{{ route('dashboard') }}"
           aria-label="Kembali ke beranda"
           class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10">
            <svg width="21" height="21" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2">
                <path d="m15 18-6-6 6-6"/>
            </svg>
        </a>

        <div class="min-w-0 flex-1">
            <p class="text-xs font-medium text-white/60">PROCOMA 2026</p>
            <h1 class="truncate text-base font-extrabold">Daftar Booth</h1>
        </div>

        <div class="rounded-lg bg-white/10 px-2.5 py-1.5 text-xs font-bold text-procoma-gold">
            {{ $progress }}%
        </div>
    </div>
</header>

<main class="bottom-safe mx-auto max-w-5xl px-4 py-5 sm:px-6 sm:py-8">

    <!-- Progress -->
    <section class="rounded-2xl bg-procoma-maroon p-5 text-white shadow-sm sm:p-6">
        <p class="text-sm text-white/75">Progres kunjungan kontingen</p>

        <div class="mt-2 flex items-end justify-between gap-3">
            <div>
                <p class="text-3xl font-extrabold">{{ $visitedCount }}<span class="text-lg text-white/60">/{{ $totalBooths }}</span></p>
                <p class="mt-1 text-xs text-white/65">Booth telah dikunjungi</p>
            </div>
            <p class="text-2xl font-extrabold text-procoma-gold">{{ $progress }}%</p>
        </div>

        <div class="mt-5 h-2.5 overflow-hidden rounded-full bg-white/20">
            <div class="h-full rounded-full bg-procoma-gold transition-all"
                 style="width: {{ $progress }}%"></div>
        </div>

        <div class="mt-4 grid grid-cols-2 gap-3">
            <div class="rounded-xl bg-white/10 p-3">
                <p class="text-xs text-white/70">Sudah dikunjungi</p>
                <p class="mt-1 text-xl font-extrabold">{{ $visitedCount }}</p>
            </div>
            <div class="rounded-xl bg-white/10 p-3">
                <p class="text-xs text-white/70">Belum dikunjungi</p>
                <p class="mt-1 text-xl font-extrabold">{{ $notVisitedCount }}</p>
            </div>
        </div>
    </section>

    <!-- Search and filter -->
    <section class="mt-6">
        <label for="searchBooth" class="mb-2 block text-sm font-bold text-slate-700">
            Cari booth
        </label>

        <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-3.5 shadow-sm focus-within:border-procoma-maroon">
            <svg width="19" height="19" viewBox="0 0 24 24"
                 fill="none" stroke="#94A3B8" stroke-width="2">
                <circle cx="11" cy="11" r="7"/>
                <path d="m16 16 4 4"/>
            </svg>
            <input id="searchBooth" type="search"
                   placeholder="Nama booth atau nama KPM..."
                   class="min-w-0 flex-1 border-0 bg-transparent py-3 text-sm outline-none"
                   autocomplete="off">
        </div>

        <div class="mt-3 flex gap-2 overflow-x-auto pb-1">
            <button type="button" data-filter="all"
                class="filter-btn shrink-0 rounded-full bg-procoma-maroon px-4 py-2 text-xs font-bold text-white">
                Semua ({{ $totalBooths }})
            </button>
            <button type="button" data-filter="visited"
                class="filter-btn shrink-0 rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-600">
                Sudah ({{ $visitedCount }})
            </button>
            <button type="button" data-filter="pending"
                class="filter-btn shrink-0 rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-600">
                Belum ({{ $notVisitedCount }})
            </button>
        </div>
    </section>

    <!-- Booth cards -->
    <section class="mt-6">
        <div class="mb-3 flex items-center justify-between gap-3">
            <h2 class="text-base font-extrabold">Semua Booth</h2>
            <span id="resultCount" class="text-xs text-slate-500">
                {{ $totalBooths }} booth
            </span>
        </div>

        @if (!$contingent)
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm leading-6 text-amber-800">
                Akun kamu belum terhubung dengan data kontingen. Hubungi admin agar progres dapat dicatat.
            </div>
        @elseif ($activeBooths->isEmpty())
            <div class="rounded-2xl border border-slate-200 bg-white px-5 py-10 text-center">
                <p class="font-bold">Belum ada booth aktif</p>
                <p class="mt-2 text-sm text-slate-500">Silakan periksa kembali nanti.</p>
            </div>
        @else
            <div id="boothList" class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($activeBooths as $booth)
                    @php
                        $visited = $visitedBoothIds->contains($booth->id);
                    @endphp

                    <article
                        data-booth-card
                        data-status="{{ $visited ? 'visited' : 'pending' }}"
                        data-search="{{ strtolower($booth->nama_booth . ' ' . ($booth->kpm?->nama_kpm ?? '') . ' ' . ($booth->lokasi ?? '')) }}"
                        class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">

                        <div class="flex items-start gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $visited ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-procoma-maroon' }}">
                                @if ($visited)
                                    <svg width="22" height="22" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor" stroke-width="2.2">
                                        <path d="m5 12 4 4L19 6"/>
                                    </svg>
                                @else
                                    <svg width="22" height="22" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor" stroke-width="1.7">
                                        <path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/>
                                        <path d="M9 9v.01M9 12v.01M9 15v.01"/>
                                    </svg>
                                @endif
                            </div>

                            <div class="min-w-0 flex-1">
                                <h3 class="break-words text-sm font-extrabold leading-5 text-slate-800">
                                    {{ $booth->nama_booth }}
                                </h3>
                                <p class="mt-1 break-words text-xs leading-5 text-slate-500">
                                    {{ $booth->kpm?->nama_kpm ?? 'KPM tidak tersedia' }}
                                </p>
                            </div>
                        </div>

                        <div class="mt-4 flex items-start gap-2 border-t border-slate-100 pt-3">
                            <svg class="mt-0.5 shrink-0" width="15" height="15"
                                 viewBox="0 0 24 24" fill="none"
                                 stroke="#94A3B8" stroke-width="1.8">
                                <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/>
                                <circle cx="12" cy="10" r="2.5"/>
                            </svg>
                            <p class="break-words text-xs leading-5 text-slate-500">
                                {{ $booth->lokasi ?: 'Lokasi belum ditentukan' }}
                            </p>
                        </div>

                        <div class="mt-3">
                            @if ($visited)
                                <div class="flex items-center justify-center gap-2 rounded-lg bg-emerald-50 px-3 py-2.5 text-xs font-bold text-emerald-700">
                                    <span>✓</span> Sudah dikunjungi
                                </div>
                            @else
                                <div class="flex items-center justify-center gap-2 rounded-lg bg-amber-50 px-3 py-2.5 text-xs font-bold text-amber-700">
                                    <span>○</span> Belum dikunjungi
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <div id="emptySearch" class="hidden rounded-2xl border border-slate-200 bg-white p-8 text-center">
                <p class="font-bold text-slate-700">Booth tidak ditemukan</p>
                <p class="mt-1 text-sm text-slate-500">Coba kata kunci atau filter yang berbeda.</p>
            </div>
        @endif
    </section>
</main>

<!-- Mobile bottom navigation -->
<nav class="fixed inset-x-0 bottom-0 z-40 border-t border-slate-200 bg-white/95 pb-[env(safe-area-inset-bottom)] shadow-[0_-5px_20px_rgba(15,23,42,0.06)] backdrop-blur md:hidden">
    <div class="mx-auto grid max-w-lg grid-cols-3 px-2 pt-2">
        <a href="{{ route('dashboard') }}"
           class="flex flex-col items-center gap-1 rounded-xl px-2 py-2 text-slate-400">
            <svg width="21" height="21" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="1.8">
                <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                <rect x="14" y="14" width="7" height="7" rx="1.5"/>
            </svg>
            <span class="text-[10px] font-semibold">Beranda</span>
        </a>

        <a href="{{ route('contingent.booths') }}"
           aria-current="page"
           class="flex flex-col items-center gap-1 rounded-xl px-2 py-2 text-procoma-maroon">
            <svg width="21" height="21" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/>
                <path d="M9 9v.01M9 12v.01M9 15v.01"/>
            </svg>
            <span class="text-[10px] font-extrabold">Daftar Booth</span>
        </a>

        <a href="{{ route('contingent.visits') }}"
           class="flex flex-col items-center gap-1 rounded-xl px-2 py-2 text-slate-400">
            <svg width="21" height="21" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="1.8">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 7v5l3 2"/>
            </svg>
            <span class="text-[10px] font-semibold">Riwayat</span>
        </a>
    </div>
</nav>

<!-- Desktop navigation -->
<div class="fixed bottom-5 right-5 z-30 hidden md:block">
    <div class="flex items-center gap-1 rounded-2xl border border-slate-200 bg-white p-2 shadow-lg">
        <a href="{{ route('dashboard') }}" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-500 hover:bg-slate-50">
            Beranda
        </a>
        <a href="{{ route('contingent.booths') }}" class="rounded-xl bg-procoma-maroon px-4 py-2 text-sm font-bold text-white">
            Daftar Booth
        </a>
        <a href="{{ route('contingent.visits') }}" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-500 hover:bg-slate-50">
            Riwayat
        </a>
    </div>
</div>

<script>
    const searchInput = document.getElementById('searchBooth');
    const cards = [...document.querySelectorAll('[data-booth-card]')];
    const filterButtons = [...document.querySelectorAll('[data-filter]')];
    const resultCount = document.getElementById('resultCount');
    const emptySearch = document.getElementById('emptySearch');

    let activeFilter = 'all';

    function filterBooths() {
        const keyword = (searchInput?.value || '').trim().toLowerCase();
        let visible = 0;

        cards.forEach(card => {
            const matchesKeyword = card.dataset.search.includes(keyword);
            const matchesFilter = activeFilter === 'all'
                || card.dataset.status === activeFilter;

            const show = matchesKeyword && matchesFilter;

            card.classList.toggle('hidden', !show);

            if (show) visible++;
        });

        if (resultCount) {
            resultCount.textContent = visible + ' booth';
        }

        if (emptySearch) {
            emptySearch.classList.toggle('hidden', visible !== 0);
        }
    }

    searchInput?.addEventListener('input', filterBooths);

    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            activeFilter = button.dataset.filter;

            filterButtons.forEach(item => {
                const selected = item === button;

                item.classList.toggle('bg-procoma-maroon', selected);
                item.classList.toggle('text-white', selected);
                item.classList.toggle('border-slate-200', !selected);
                item.classList.toggle('bg-white', !selected);
                item.classList.toggle('text-slate-600', !selected);
            });

            filterBooths();
        });
    });
</script>

</body>
</html>