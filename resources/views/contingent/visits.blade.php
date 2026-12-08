
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#480913">
    <title>Riwayat Kunjungan | PROCOMA 2026</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        procoma: {
                            maroon: '#650D1B',
                            dark: '#480913',
                            gold: '#D8B45A'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .bottom-safe { padding-bottom: calc(82px + env(safe-area-inset-bottom)); }
    </style>
</head>

<body class="min-h-screen bg-slate-50 text-slate-800">

<header class="sticky top-0 z-30 bg-procoma-dark text-white shadow-md">
    <div class="mx-auto flex max-w-4xl items-center gap-3 px-4 py-3.5">
        <a href="{{ route('dashboard') }}"
           class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10"
           aria-label="Kembali ke beranda">
            <svg width="21" height="21" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2">
                <path d="m15 18-6-6 6-6"/>
            </svg>
        </a>
        <div>
            <p class="text-xs text-white/60">PROCOMA 2026</p>
            <h1 class="text-base font-extrabold">Riwayat Kunjungan</h1>
        </div>
    </div>
</header>

<main class="bottom-safe mx-auto max-w-4xl px-4 py-5 sm:px-6 sm:py-8">

    <section class="rounded-2xl bg-procoma-maroon p-5 text-white shadow-sm">
        <p class="text-sm text-white/70">Total kunjungan tercatat</p>
        <p class="mt-2 text-3xl font-extrabold">{{ $visits->count() }}</p>
        <p class="mt-1 text-xs text-white/65">
            {{ $contingent?->nama_kontingen ?? 'Kontingen belum terdaftar' }}
        </p>
    </section>

    <section class="mt-6">
        <h2 class="text-lg font-extrabold">Aktivitas Kontingen</h2>
        <p class="mt-1 text-sm text-slate-500">
            Waktu kunjungan ditampilkan dalam WIB.
        </p>

        @if ($visits->isEmpty())
            <div class="mt-4 rounded-2xl border border-slate-200 bg-white px-5 py-10 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-rose-50 text-procoma-maroon">
                    <svg width="24" height="24" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v5l3 2"/>
                    </svg>
                </div>
                <h3 class="mt-4 font-bold">Belum Ada Kunjungan</h3>
                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Riwayat akan tampil setelah kamu memindai QR booth
                    dan kunjungan berhasil dicatat.
                </p>
                <a href="{{ route('contingent.booths') }}"
                   class="mt-5 inline-flex rounded-xl bg-procoma-maroon px-4 py-3 text-sm font-bold text-white">
                    Lihat Daftar Booth
                </a>
            </div>
        @else
            <div class="mt-4 space-y-3">
                @foreach ($visits as $visit)
                    <article class="flex items-start gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                            <svg width="22" height="22" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m5 12 4 4L19 6"/>
                            </svg>
                        </div>

                        <div class="min-w-0 flex-1">
                            <h3 class="break-words text-sm font-extrabold text-slate-800">
                                {{ $visit->booth?->nama_booth ?? 'Booth tidak tersedia' }}
                            </h3>

                            <p class="mt-1 break-words text-xs text-slate-500">
                                {{ $visit->booth?->kpm?->nama_kpm ?? 'KPM tidak tersedia' }}
                            </p>

                            <p class="mt-2 text-xs text-slate-500">
                                {{ $visit->booth?->lokasi ?: 'Lokasi belum ditentukan' }}
                            </p>

                            <p class="mt-3 text-xs font-semibold text-procoma-maroon">
                                {{ $visit->visited_at
                                    ? $visit->visited_at->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB'
                                    : 'Waktu tidak tersedia' }}
                            </p>
                        </div>

                        <span class="shrink-0 rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold text-emerald-700">
                            Berhasil
                        </span>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</main>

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
           class="flex flex-col items-center gap-1 rounded-xl px-2 py-2 text-slate-400">
            <svg width="21" height="21" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/>
            </svg>
            <span class="text-[10px] font-semibold">Daftar Booth</span>
        </a>

        <a href="{{ route('contingent.visits') }}"
           aria-current="page"
           class="flex flex-col items-center gap-1 rounded-xl px-2 py-2 text-procoma-maroon">
            <svg width="21" height="21" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 7v5l3 2"/>
            </svg>
            <span class="text-[10px] font-extrabold">Riwayat</span>
        </a>
    </div>
</nav>

<div class="fixed bottom-5 right-5 z-30 hidden md:block">
    <div class="flex items-center gap-1 rounded-2xl border border-slate-200 bg-white p-2 shadow-lg">
        <a href="{{ route('dashboard') }}" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-500 hover:bg-slate-50">Beranda</a>
        <a href="{{ route('contingent.booths') }}" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-500 hover:bg-slate-50">Daftar Booth</a>
        <a href="{{ route('contingent.visits') }}" class="rounded-xl bg-procoma-maroon px-4 py-2 text-sm font-bold text-white">Riwayat</a>
    </div>
</div>

</body>
</html>