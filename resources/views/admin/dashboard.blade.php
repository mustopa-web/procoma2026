<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin | PROCOMA 2026</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gray-100 text-gray-800">

    {{-- HEADER --}}
    <header class="bg-[#650D1B] px-6 py-6 text-white shadow-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold">
                    PROCOMA 2026
                </h1>

                <p class="mt-1 text-sm text-amber-200">
                    Dashboard Admin
                </p>
            </div>

            <div class="hidden text-right sm:block">
                <p class="text-sm text-amber-200">Login sebagai</p>
                <p class="font-semibold">{{ auth()->user()->name }}</p>
            </div>
        </div>
    </header>

    {{-- KONTEN UTAMA --}}
    <main class="mx-auto max-w-6xl px-6 py-8">

        {{-- SAPAAN --}}
        <section class="mb-8">
            <p class="mb-2 text-sm font-semibold uppercase tracking-wider text-[#850D27]">
                Admin Panel
            </p>

            <h2 class="text-2xl font-bold">
                Selamat datang, {{ auth()->user()->name }}!
            </h2>

            <p class="mt-2 text-gray-600">
                Kelola verifikasi pendaftaran peserta, data KPM, booth, kontingen, QR Code, dan kunjungan kontingen PROCOMA 2026.
            </p>
        </section>

        {{-- NOTIFIKASI SUKSES --}}
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-green-700 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        {{-- NOTIFIKASI ERROR --}}
        @if (session('error'))
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700 text-sm font-semibold">
                {{ session('error') }}
            </div>
        @endif

        {{-- JUDUL MENU --}}
        <section class="mb-5">
            <h3 class="text-lg font-bold">Menu Pengelolaan</h3>

            <p class="mt-1 text-sm text-gray-500">
                Pilih menu yang ingin kamu kelola.
            </p>
        </section>

        {{-- KARTU MENU --}}
        <section class="grid grid-cols-1 gap-5 md:grid-cols-2">

            {{-- 1. VERIFIKASI PENDAFTARAN & PEMBAYARAN (BARU) --}}
            <a href="{{ route('admin.verifications.index') }}"
               class="group block rounded-2xl border-2 border-amber-400 bg-gradient-to-br from-amber-50/60 to-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">

                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-3xl">
                        💳
                    </div>

                    <div>
                        <div class="flex items-center gap-2">
                            <h4 class="text-lg font-bold transition group-hover:text-[#650D1B]">
                                Verifikasi Pendaftaran
                            </h4>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-200 text-amber-900 uppercase">
                                Penting
                            </span>
                        </div>

                        <p class="mt-1 text-sm leading-6 text-gray-600">
                            Periksa bukti transfer peserta, setujui atau tolak pembayaran untuk membuka akses dashboard.
                        </p>
                    </div>
                </div>

                <div class="mt-5 flex items-center justify-between border-t border-amber-100 pt-4">
                    <span class="font-semibold text-[#650D1B]">
                        Buka Verifikasi Pembayaran
                    </span>

                    <span class="text-xl text-[#650D1B] transition group-hover:translate-x-1">
                        →
                    </span>
                </div>
            </a>

            {{-- 2. DATA KPM --}}
            <a href="{{ route('admin.kpms.index') }}"
               class="group block rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#D8B45A] hover:shadow-lg">

                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-red-50 text-3xl">
                        🏛️
                    </div>

                    <div>
                        <h4 class="text-lg font-bold transition group-hover:text-[#650D1B]">
                            Data KPM
                        </h4>

                        <p class="mt-1 text-sm leading-6 text-gray-500">
                            Pendaftaran dan pengelolaan Korps Protokoler Mahasiswa.
                        </p>
                    </div>
                </div>

                <div class="mt-5 flex items-center justify-between border-t border-gray-100 pt-4">
                    <span class="font-semibold text-[#650D1B]">
                        Buka Data KPM
                    </span>

                    <span class="text-xl text-[#650D1B] transition group-hover:translate-x-1">
                        →
                    </span>
                </div>
            </a>

            {{-- 3. DATA BOOTH --}}
            <a href="{{ route('admin.booths.index') }}"
               class="group block rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#D8B45A] hover:shadow-lg">

                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-3xl">
                        🏢
                    </div>

                    <div>
                        <h4 class="text-lg font-bold transition group-hover:text-[#650D1B]">
                            Data Booth
                        </h4>

                        <p class="mt-1 text-sm leading-6 text-gray-500">
                            Kelola nama booth, pemilik KPM, lokasi, status, dan token QR.
                        </p>
                    </div>
                </div>

                <div class="mt-5 flex items-center justify-between border-t border-gray-100 pt-4">
                    <span class="font-semibold text-[#650D1B]">
                        Buka Data Booth
                    </span>

                    <span class="text-xl text-[#650D1B] transition group-hover:translate-x-1">
                        →
                    </span>
                </div>
            </a>

            {{-- 4. DATA KONTINGEN --}}
            <a href="{{ route('admin.contingents.index') }}"
               class="group block rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#D8B45A] hover:shadow-lg">

                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-purple-50 text-3xl">
                        👥
                    </div>

                    <div>
                        <h4 class="text-lg font-bold transition group-hover:text-[#650D1B]">
                            Data Kontingen
                        </h4>

                        <p class="mt-1 text-sm leading-6 text-gray-500">
                            Kelola identitas kontingen, akun ketua, data ketua, dan KPM asal peserta.
                        </p>
                    </div>
                </div>

                <div class="mt-5 flex items-center justify-between border-t border-gray-100 pt-4">
                    <span class="font-semibold text-[#650D1B]">
                        Kelola Kontingen
                    </span>

                    <span class="text-xl text-[#650D1B] transition group-hover:translate-x-1">
                        →
                    </span>
                </div>
            </a>

            {{-- 5. KUNJUNGAN BOOTH --}}
            <a href="{{ route('admin.visits.index') }}"
               class="group block rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#D8B45A] hover:shadow-lg">

                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-3xl">
                        📊
                    </div>

                    <div>
                        <h4 class="text-lg font-bold transition group-hover:text-[#650D1B]">
                            Kunjungan Booth
                        </h4>

                        <p class="mt-1 text-sm leading-6 text-gray-500">
                            Lihat rekap kunjungan kontingen, booth yang dikunjungi, dan waktu kunjungan.
                        </p>
                    </div>
                </div>

                <div class="mt-5 flex items-center justify-between border-t border-gray-100 pt-4">
                    <span class="font-semibold text-[#650D1B]">
                        Buka Kunjungan Booth
                    </span>

                    <span class="text-xl text-[#650D1B] transition group-hover:translate-x-1">
                        →
                    </span>
                </div>
            </a>

        </section>

        {{-- INFORMASI --}}
        <section class="mt-8 rounded-2xl border border-amber-200 bg-amber-50 p-5">
            <div class="flex items-start gap-3">
                <span class="text-xl">💡</span>

                <div>
                    <h4 class="font-bold text-amber-900">
                        Informasi Dashboard Admin
                    </h4>

                    <p class="mt-1 text-sm leading-relaxed text-amber-800">
                        Setiap pendaftar baru wajib diverifikasi melalui menu <strong>Verifikasi Pendaftaran</strong> agar akun peserta dapat mengakses dashboard kontingen dan melakukan scan QR booth.
                    </p>
                </div>
            </div>
        </section>

        {{-- TOMBOL LOGOUT --}}
        <section class="mt-8 flex flex-col justify-between gap-4 border-t border-gray-200 pt-6 sm:flex-row sm:items-center">
            <div>
                <p class="font-semibold">Selesai menggunakan dashboard?</p>

                <p class="mt-1 text-sm text-gray-500">
                    Keluar dari akun admin dengan aman.
                </p>
            </div>

            <form action="{{ route('logout') }}"
                  method="POST"
                  onsubmit="return confirm('Apakah kamu yakin ingin keluar dari akun?')">
                @csrf

                <button type="submit"
                        class="rounded-lg bg-[#850D27] px-6 py-3 font-semibold text-white transition hover:bg-[#650D1B] focus:outline-none focus:ring-2 focus:ring-red-300">
                    Keluar dari Akun
                </button>
            </form>
        </section>

        {{-- FOOTER --}}
        <footer class="mt-10 border-t border-gray-200 py-5 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} PROCOMA 2026. All rights reserved.
        </footer>

    </main>

</body>
</html>