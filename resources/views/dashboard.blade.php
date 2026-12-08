
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#480913">

    <title>Dashboard Kontingen | PROCOMA 2026</title>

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
                    },
                    boxShadow: {
                        soft: '0 8px 30px rgba(25, 20, 30, 0.05)'
                    }
                }
            }
        }
    </script>

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Inter, ui-sans-serif, system-ui, -apple-system,
                BlinkMacSystemFont, "Segoe UI", sans-serif;
            -webkit-tap-highlight-color: transparent;
        }

        .hero-pattern {
            background-image:
                radial-gradient(circle at 90% 10%,
                    rgba(216, 180, 90, .16), transparent 35%),
                radial-gradient(circle at 5% 100%,
                    rgba(255, 255, 255, .07), transparent 40%);
        }

        .bottom-safe {
            padding-bottom: calc(100px + env(safe-area-inset-bottom));
        }

        @media (min-width: 768px) {
            .bottom-safe {
                padding-bottom: 2rem;
            }
        }
    </style>
</head>

<body class="min-h-screen bg-slate-50 text-slate-800">

@php
    $user = auth()->user();

    $namaKontingen = $contingent?->nama_kontingen
        ?? 'Kontingen Belum Terdaftar';

    $namaKpm = $contingent?->kpm?->nama_kpm
        ?? 'KPM Belum Terhubung';

    $namaKetua = $contingent?->nama_ketua
        ?? $user->name;

    $totalBooths = $totalBooths ?? 0;
    $visitedCount = $visitedCount ?? 0;
    $notVisitedCount = $notVisitedCount ?? 0;
    $progress = $progress ?? 0;
@endphp

<!-- HEADER -->
<header class="sticky top-0 z-30 border-b border-white/10 bg-procoma-dark text-white shadow-md">
    <div class="mx-auto flex max-w-5xl items-center justify-between gap-3 px-4 py-3 sm:px-6">

        <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-white/15 bg-white/10 text-procoma-gold">
                <svg width="23" height="23" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="1.7"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 21h18"/>
                    <path d="M5 21V7l8-4v18"/>
                    <path d="M19 21V11l-6-4"/>
                    <path d="M9 9v.01M9 12v.01M9 15v.01"/>
                </svg>
            </div>

            <div class="min-w-0">
                <h1 class="truncate text-base font-extrabold tracking-wide sm:text-lg">
                    PROCOMA <span class="text-procoma-gold">2026</span>
                </h1>
                <p class="text-[11px] text-white/60">Contingent Portal</p>
            </div>
        </a>

        <div class="flex shrink-0 items-center gap-2">
            <div class="hidden text-right sm:block">
                <p class="max-w-40 truncate text-sm font-bold">
                    {{ $user->name }}
                </p>
                <p class="text-xs text-white/60">
                    {{ $user->role === 'ketua_delegasi'
                        ? 'Ketua Delegasi'
                        : 'Ketua Kontingen' }}
                </p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="rounded-lg border border-white/15 bg-white/10 px-3 py-2 text-xs font-bold transition hover:bg-white/20 sm:text-sm">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</header>

<main class="bottom-safe mx-auto max-w-5xl px-4 py-5 sm:px-6 sm:py-7">

    <!-- HERO -->
    <section class="hero-pattern relative overflow-hidden rounded-2xl bg-procoma-maroon p-5 text-white shadow-soft sm:rounded-3xl sm:p-8">

        <div class="relative z-10">
            <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3 py-1.5 text-[10px] font-bold tracking-wide text-procoma-gold sm:text-xs">
                <span class="h-2 w-2 rounded-full bg-procoma-gold"></span>
                SISTEM KUNJUNGAN BOOTH
            </div>

            <h2 class="mt-4 break-words text-2xl font-extrabold leading-tight sm:text-3xl">
                Halo, {{ $namaKetua }}!
            </h2>

            <p class="mt-2 max-w-xl text-sm leading-6 text-white/75">
                Selamat datang di portal kontingen PROCOMA 2026.
                Pantau progres kunjungan booth dan aktivitas kontingenmu
                di sini.
            </p>

            <div class="mt-5 flex flex-wrap gap-2">

                <a href="{{ route('contingent.booths') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-procoma-gold px-4 py-3 text-sm font-extrabold text-procoma-dark transition hover:brightness-105">
                    Lihat Daftar Booth
                    <span aria-hidden="true">→</span>
                </a>

                <a href="{{ route('contingent.visits') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-white/20 bg-white/10 px-4 py-3 text-sm font-bold text-white transition hover:bg-white/20">
                    Riwayat Kunjungan
                </a>

                <!-- TOMBOL SCAN QR BARU -->
                <a href="{{ route('contingent.scanner') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-procoma-gold/60 bg-procoma-dark/40 px-4 py-3 text-sm font-extrabold text-procoma-gold transition hover:bg-white/10">
                    <svg width="19" height="19" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="3" y="14" width="7" height="7" rx="1"/>
                        <path d="M14 14h3v3h-3zM20 14v2M14 20h2M20 19v2M18 21h3"/>
                    </svg>
                    Scan QR Booth
                </a>
            </div>
        </div>

        <div class="pointer-events-none absolute -right-16 -top-16 hidden h-56 w-56 rounded-full border border-white/10 sm:block">
            <div class="absolute inset-6 rounded-full border border-white/10"></div>
            <div class="absolute inset-12 rounded-full border border-white/10"></div>
        </div>
    </section>

    <!-- IDENTITAS KONTINGEN -->
    <section class="mt-5 rounded-2xl border border-slate-100 bg-white p-4 shadow-soft sm:mt-6 sm:p-5">
        <div class="flex items-start gap-3">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-procoma-cream text-procoma-maroon">
                <svg width="23" height="23" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="1.7"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="10" cy="7" r="4"/>
                    <path d="M20 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>

            <div class="min-w-0 flex-1">
                <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">
                    Identitas Kontingen
                </p>

                <h3 class="mt-1 break-words text-base font-extrabold sm:text-lg">
                    {{ $namaKontingen }}
                </h3>

                <p class="mt-1 break-words text-sm text-slate-500">
                    {{ $namaKpm }}
                </p>

                <p class="mt-2 break-words text-xs text-slate-500">
                    Ketua:
                    <span class="font-semibold text-slate-700">{{ $namaKetua }}</span>
                </p>
            </div>

            <span class="shrink-0 rounded-full px-2.5 py-1 text-[10px] font-bold {{ $contingent ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                {{ $contingent ? 'Terdaftar' : 'Belum terhubung' }}
            </span>
        </div>

        @unless ($contingent)
            <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs leading-5 text-amber-800">
                Akun ini belum terhubung dengan data kontingen.
                Hubungi admin agar progres kunjungan dapat dicatat.
            </div>
        @endunless
    </section>

    <!-- RINGKASAN -->
    <section class="mt-7">
        <div class="mb-3">
            <h3 class="text-base font-extrabold sm:text-lg">Ringkasan Aktivitas</h3>
            <p class="mt-1 text-xs text-slate-500 sm:text-sm">
                Pantau progres kunjungan kontingenmu.
            </p>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">

            <article class="rounded-2xl border border-slate-100 bg-white p-4 shadow-soft sm:p-5">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-rose-50 text-base font-extrabold text-procoma-maroon">
                    #
                </div>
                <p class="mt-4 text-xs leading-5 text-slate-500">Total Booth Aktif</p>
                <p class="mt-1 text-2xl font-extrabold text-procoma-maroon sm:text-3xl">
                    {{ $totalBooths }}
                </p>
            </article>

            <article class="rounded-2xl border border-slate-100 bg-white p-4 shadow-soft sm:p-5">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-base font-extrabold text-emerald-700">
                    ✓
                </div>
                <p class="mt-4 text-xs leading-5 text-slate-500">Sudah Dikunjungi</p>
                <p class="mt-1 text-2xl font-extrabold text-emerald-600 sm:text-3xl">
                    {{ $visitedCount }}
                </p>
            </article>

            <article class="rounded-2xl border border-slate-100 bg-white p-4 shadow-soft sm:p-5">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-base font-extrabold text-amber-700">
                    …
                </div>
                <p class="mt-4 text-xs leading-5 text-slate-500">Belum Dikunjungi</p>
                <p class="mt-1 text-2xl font-extrabold text-amber-600 sm:text-3xl">
                    {{ $notVisitedCount }}
                </p>
            </article>

            <article class="rounded-2xl border border-slate-100 bg-white p-4 shadow-soft sm:p-5">
                <div class="flex items-center justify-between gap-1">
                    <p class="text-xs leading-5 text-slate-500">Progres</p>
                    <span class="text-sm font-extrabold text-procoma-maroon">
                        {{ $progress }}%
                    </span>
                </div>

                <div class="mt-5 h-2.5 overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full rounded-full bg-procoma-maroon transition-all duration-500"
                         style="width: {{ $progress }}%"></div>
                </div>

                <p class="mt-3 text-[10px] leading-4 text-slate-400 sm:text-xs">
                    {{ $visitedCount }} dari {{ $totalBooths }} booth
                </p>
            </article>
        </div>
    </section>

    <!-- AKSES CEPAT -->
    <section class="mt-7">
        <div class="mb-3">
            <h3 class="text-base font-extrabold sm:text-lg">Akses Cepat</h3>
            <p class="mt-1 text-xs text-slate-500 sm:text-sm">
                Pilih fitur yang ingin kamu buka.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-4">

            <!-- KARTU DAFTAR BOOTH -->
            <a href="{{ route('contingent.booths') }}"
               class="group rounded-2xl border border-slate-100 bg-white p-4 shadow-soft transition hover:border-procoma-maroon/20 hover:shadow-md sm:p-5">

                <div class="flex items-start gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-procoma-maroon text-white">
                        <svg width="22" height="22" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/>
                            <path d="M9 9v.01M9 12v.01M9 15v.01"/>
                        </svg>
                    </div>

                    <div class="min-w-0 flex-1">
                        <h4 class="text-sm font-extrabold">Daftar Booth</h4>
                        <p class="mt-1 text-xs leading-5 text-slate-500">
                            Lihat booth yang sudah dan belum dikunjungi.
                        </p>
                    </div>

                    <span class="text-lg text-slate-300 transition group-hover:text-procoma-maroon">→</span>
                </div>

                <div class="mt-4 flex items-center justify-between rounded-xl bg-slate-50 px-3 py-2.5">
                    <span class="text-xs text-slate-500">Progres kunjungan</span>
                    <span class="text-xs font-extrabold text-procoma-maroon">{{ $progress }}%</span>
                </div>
            </a>

            <!-- KARTU RIWAYAT -->
            <a href="{{ route('contingent.visits') }}"
               class="group rounded-2xl border border-slate-100 bg-white p-4 shadow-soft transition hover:border-procoma-maroon/20 hover:shadow-md sm:p-5">

                <div class="flex items-start gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-procoma-cream text-procoma-maroon">
                        <svg width="22" height="22" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 7v5l3 2"/>
                        </svg>
                    </div>

                    <div class="min-w-0 flex-1">
                        <h4 class="text-sm font-extrabold">Riwayat Kunjungan</h4>
                        <p class="mt-1 text-xs leading-5 text-slate-500">
                            Lihat nama booth, KPM pemilik, dan waktu kunjungan.
                        </p>
                    </div>

                    <span class="text-lg text-slate-300 transition group-hover:text-procoma-maroon">→</span>
                </div>

                <div class="mt-4 flex items-center justify-between rounded-xl bg-slate-50 px-3 py-2.5">
                    <span class="text-xs text-slate-500">Total kunjungan</span>
                    <span class="text-xs font-extrabold text-procoma-maroon">{{ $visitedCount }}</span>
                </div>
            </a>

            <!-- KARTU SCAN QR BARU -->
            <a href="{{ route('contingent.scanner') }}"
               class="group rounded-2xl border border-procoma-gold/40 bg-white p-4 shadow-soft transition hover:border-procoma-maroon/30 hover:shadow-md sm:p-5">

                <div class="flex items-start gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-procoma-maroon text-procoma-gold">
                        <svg width="23" height="23" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="3" width="7" height="7" rx="1"/>
                            <rect x="3" y="14" width="7" height="7" rx="1"/>
                            <path d="M14 14h3v3h-3zM20 14v2M14 20h2M20 19v2M18 21h3"/>
                        </svg>
                    </div>

                    <div class="min-w-0 flex-1">
                        <h4 class="text-sm font-extrabold">Scan QR Booth</h4>
                        <p class="mt-1 text-xs leading-5 text-slate-500">
                            Buka pemindai dan arahkan kamera ke QR booth untuk mencatat kunjungan.
                        </p>
                    </div>

                    <span class="text-lg text-slate-300 transition group-hover:text-procoma-maroon">→</span>
                </div>

                <div class="mt-4 rounded-xl bg-procoma-cream px-3 py-2.5 text-xs font-bold text-procoma-maroon">
                    Buka Kamera <span class="float-right">→</span>
                </div>
            </a>

        </div>
    </section>

    <!-- FOOTER -->
    <footer class="mt-8 text-center">
        <p class="text-xs font-extrabold tracking-wide text-slate-400">
            PROCOMA <span class="text-procoma-maroon">2026</span>
        </p>
        <p class="mt-1 text-[10px] text-slate-400">
            Sistem Informasi Kunjungan Booth Kontingen
        </p>
    </footer>

</main>

<!-- NAVIGASI BAWAH HP: 4 MENU -->
<nav class="fixed inset-x-0 bottom-0 z-40 border-t border-slate-200 bg-white/95 pb-[env(safe-area-inset-bottom)] shadow-[0_-5px_20px_rgba(15,23,42,0.06)] backdrop-blur md:hidden">
    <div class="mx-auto grid max-w-lg grid-cols-4 px-1 pt-2">

        <!-- BERANDA -->
        <a href="{{ route('dashboard') }}"
           aria-current="page"
           class="flex flex-col items-center gap-1 rounded-xl px-1 py-2 text-procoma-maroon">
            <svg width="21" height="21" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                <rect x="14" y="14" width="7" height="7" rx="1.5"/>
            </svg>
            <span class="text-[10px] font-extrabold">Beranda</span>
        </a>

        <!-- DAFTAR BOOTH -->
        <a href="{{ route('contingent.booths') }}"
           class="flex flex-col items-center gap-1 rounded-xl px-1 py-2 text-slate-400">
            <svg width="21" height="21" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="1.8">
                <path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/>
                <path d="M9 9v.01M9 12v.01M9 15v.01"/>
            </svg>
            <span class="text-[10px] font-semibold">Booth</span>
        </a>

        <!-- SCAN QR BARU -->
        <a href="{{ route('contingent.scanner') }}"
           class="flex flex-col items-center gap-1 rounded-xl px-1 py-2 text-procoma-maroon">
            <span class="flex h-[21px] w-[21px] items-center justify-center">
                <svg width="21" height="21" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1"/>
                    <rect x="14" y="3" width="7" height="7" rx="1"/>
                    <rect x="3" y="14" width="7" height="7" rx="1"/>
                    <path d="M14 14h3v3h-3zM20 14v2M14 20h2M20 19v2"/>
                </svg>
            </span>
            <span class="text-[10px] font-extrabold">Scan QR</span>
        </a>

        <!-- RIWAYAT -->
        <a href="{{ route('contingent.visits') }}"
           class="flex flex-col items-center gap-1 rounded-xl px-1 py-2 text-slate-400">
            <svg width="21" height="21" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="1.8">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 7v5l3 2"/>
            </svg>
            <span class="text-[10px] font-semibold">Riwayat</span>
        </a>

    </div>
</nav>

</body>
</html>