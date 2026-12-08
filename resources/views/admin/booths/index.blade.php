<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Booth | PROCOMA 2026</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gray-100 text-gray-800">

    {{-- HEADER --}}
    <header class="bg-[#650D1B] px-6 py-5 text-white shadow">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold">PROCOMA 2026</h1>
                <p class="text-sm text-amber-200">Pengelolaan Data Booth</p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="rounded-lg bg-white/10 px-4 py-2 text-sm transition hover:bg-white/20">
                Dashboard
            </a>
        </div>
    </header>

    {{-- KONTEN UTAMA --}}
    <main class="mx-auto max-w-7xl p-4 sm:p-6">

        {{-- NOTIFIKASI SUKSES --}}
        @if (session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 p-4 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- NOTIFIKASI ERROR --}}
        @if (session('error'))
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- ERROR VALIDASI --}}
        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">
                <p class="mb-2 font-semibold">Terjadi kesalahan:</p>

                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- JUDUL DAN TOMBOL TAMBAH --}}
        <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wider text-[#850D27]">
                    Administrasi PROCOMA
                </p>

                <h2 class="mt-1 text-2xl font-bold">
                    Data Booth
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Kelola booth, pemilik KPM, lokasi, status, dan QR Code kunjungan.
                </p>
            </div>

            <a href="{{ route('admin.booths.create') }}"
               class="inline-flex items-center justify-center rounded-lg bg-[#650D1B] px-5 py-3 text-center font-semibold text-white shadow-sm transition hover:bg-[#4c0914]">
                <span class="mr-2 text-lg">+</span>
                Tambah Booth
            </a>
        </div>

        {{-- RINGKASAN JUMLAH BOOTH --}}
        <section class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Total Booth</p>

                <p class="mt-2 text-3xl font-extrabold text-[#650D1B]">
                    {{ $booths->total() }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Booth Aktif</p>

                <p class="mt-2 text-3xl font-extrabold text-green-600">
                    {{ (clone $booths)->where('is_active', true)->count() }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Booth Tidak Aktif</p>

                <p class="mt-2 text-3xl font-extrabold text-gray-500">
                    {{ (clone $booths)->where('is_active', false)->count() }}
                </p>
            </div>

        </section>

        {{-- TABEL DATA BOOTH --}}
        <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-100 px-5 py-4">
                <h3 class="font-bold text-gray-800">
                    Daftar Booth Terdaftar
                </h3>

                <p class="mt-1 text-sm text-gray-500">
                    Gunakan tombol Lihat QR Code untuk membuka dan mencetak QR booth.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">

                    <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-600">
                        <tr>
                            <th class="whitespace-nowrap px-5 py-4">No.</th>
                            <th class="whitespace-nowrap px-5 py-4">Nama Booth</th>
                            <th class="whitespace-nowrap px-5 py-4">Pemilik KPM</th>
                            <th class="whitespace-nowrap px-5 py-4">Lokasi</th>
                            <th class="whitespace-nowrap px-5 py-4">Token QR</th>
                            <th class="whitespace-nowrap px-5 py-4">Status</th>
                            <th class="whitespace-nowrap px-5 py-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($booths as $booth)
                            <tr class="transition hover:bg-gray-50">

                                {{-- NOMOR --}}
                                <td class="whitespace-nowrap px-5 py-4 text-gray-500">
                                    {{ $booths->firstItem() + $loop->index }}
                                </td>

                                {{-- NAMA BOOTH --}}
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-gray-800">
                                        {{ $booth->nama_booth }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-400">
                                        ID Booth: {{ $booth->id }}
                                    </p>
                                </td>

                                {{-- PEMILIK KPM --}}
                                <td class="px-5 py-4">
                                    <span class="font-medium text-gray-700">
                                        {{ $booth->kpm?->nama_kpm ?? 'KPM tidak ditemukan' }}
                                    </span>
                                </td>

                                {{-- LOKASI --}}
                                <td class="px-5 py-4 text-gray-600">
                                    {{ $booth->lokasi ?: '-' }}
                                </td>

                                {{-- TOKEN QR --}}
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        <span class="max-w-40 truncate rounded bg-gray-100 px-2 py-1 font-mono text-xs text-gray-600"
                                              title="{{ $booth->qr_token }}">
                                            {{ $booth->qr_token }}
                                        </span>

                                        <button type="button"
                                                onclick="copyToken(@js($booth->qr_token))"
                                                class="shrink-0 rounded border border-gray-200 px-2 py-1 text-xs font-medium text-gray-600 transition hover:bg-gray-100"
                                                title="Salin token QR">
                                            Salin
                                        </button>
                                    </div>
                                </td>

                                {{-- STATUS --}}
                                <td class="whitespace-nowrap px-5 py-4">
                                    @if ($booth->is_active)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-full bg-gray-200 px-3 py-1 text-xs font-semibold text-gray-600">
                                            <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </td>

                                {{-- AKSI --}}
                                <td class="px-5 py-4">
                                    <div class="flex min-w-max flex-wrap items-center gap-2">

                                        {{-- QR CODE --}}
                                        @if ($booth->is_active)
                                            <a href="{{ route('admin.booths.qr', $booth) }}"
                                               class="inline-flex items-center gap-1 rounded-lg bg-[#650D1B] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#480913]">
                                                <span>▦</span>
                                                Lihat QR Code
                                            </a>
                                        @else
                                            <span class="cursor-not-allowed rounded-lg bg-gray-100 px-3 py-2 text-xs font-medium text-gray-400"
                                                  title="Aktifkan booth untuk membuka QR Code">
                                                QR Nonaktif
                                            </span>
                                        @endif

                                        {{-- EDIT --}}
                                        <a href="{{ route('admin.booths.edit', $booth) }}"
                                           class="rounded-lg bg-amber-100 px-3 py-2 text-xs font-semibold text-amber-800 transition hover:bg-amber-200">
                                            Edit
                                        </a>

                                        {{-- HAPUS --}}
                                        <form action="{{ route('admin.booths.destroy', $booth) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus booth ini? Data kunjungan yang terkait juga dapat terhapus. Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="rounded-lg bg-red-100 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-200">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-14 text-center">

                                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-red-50 text-3xl">
                                        🏢
                                    </div>

                                    <h4 class="mt-4 font-bold text-gray-800">
                                        Belum Ada Data Booth
                                    </h4>

                                    <p class="mt-2 text-sm text-gray-500">
                                        Tambahkan booth pertama untuk mulai mengelola QR Code kunjungan.
                                    </p>

                                    <a href="{{ route('admin.booths.create') }}"
                                       class="mt-5 inline-flex items-center rounded-lg bg-[#650D1B] px-5 py-3 font-semibold text-white transition hover:bg-[#480913]">
                                        + Tambah Booth
                                    </a>

                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if ($booths->hasPages())
                <div class="border-t border-gray-100 px-5 py-4">
                    {{ $booths->links() }}
                </div>
            @endif

        </section>

        {{-- INFORMASI QR --}}
        <section class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-5">
            <div class="flex items-start gap-3">
                <span class="text-xl">💡</span>

                <div>
                    <h4 class="font-bold text-amber-900">
                        Informasi QR Code
                    </h4>

                    <p class="mt-1 text-sm leading-6 text-amber-800">
                        Setiap booth memiliki token unik. Aktifkan booth sebelum
                        mencetak QR Code. Ketua kontingen harus login menggunakan
                        akun yang sudah terhubung dengan data kontingen untuk
                        mencatat kunjungan. Setiap kontingen hanya dapat tercatat
                        satu kali pada booth yang sama.
                    </p>
                </div>
            </div>
        </section>

        {{-- FOOTER --}}
        <footer class="mt-8 border-t border-gray-200 py-5 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} PROCOMA 2026. All rights reserved.
        </footer>

    </main>

    {{-- SCRIPT SALIN TOKEN --}}
    <script>
        async function copyToken(token) {
            try {
                await navigator.clipboard.writeText(token);
                alert('Token QR berhasil disalin.');
            } catch (error) {
                window.prompt('Salin token QR berikut:', token);
            }
        }
    </script>

</body>
</html>
