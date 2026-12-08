<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Kunjungan Booth - PROCOMA 2026</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gray-100 text-gray-800">

    <header class="bg-[#641c2b] px-5 py-5 text-white shadow">
        <h1 class="text-xl font-bold">PROCOMA 2026</h1>
        <p class="text-sm text-gray-200">Konfirmasi Kunjungan Booth</p>
    </header>

    <main class="mx-auto max-w-lg px-4 py-8">

        <div class="rounded-2xl bg-white p-6 shadow">
            <div class="mb-5 text-center">
                <div class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-full bg-amber-100 text-3xl">
                    🏢
                </div>

                <h2 class="text-xl font-bold">Detail Booth</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Periksa informasi sebelum mencatat kunjungan.
                </p>
            </div>

            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-100 p-3 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 rounded-lg bg-red-100 p-3 text-sm text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            <div class="space-y-4">
                <div class="rounded-lg bg-gray-50 p-4">
                    <p class="text-sm text-gray-500">Nama Booth</p>
                    <p class="font-bold">
                        {{ $booth->nama_booth }}
                    </p>
                </div>

                <div class="rounded-lg bg-gray-50 p-4">
                    <p class="text-sm text-gray-500">KPM Penyelenggara</p>
                    <p class="font-semibold">
                        {{ $booth->kpm?->nama_kpm ?? 'Tidak tersedia' }}
                    </p>
                </div>

                <div class="rounded-lg bg-gray-50 p-4">
                    <p class="text-sm text-gray-500">Lokasi Booth</p>
                    <p class="font-semibold">
                        {{ $booth->lokasi ?? 'Belum ditentukan' }}
                    </p>
                </div>

                <div class="rounded-lg bg-gray-50 p-4">
                    <p class="text-sm text-gray-500">Nama Kontingen</p>
                    <p class="font-semibold">
                        {{ $contingent->nama_kontingen ?? 'Kontingen belum terdaftar' }}
                    </p>
                </div>
            </div>

            @if (isset($alreadyVisited) && $alreadyVisited)
                <div class="mt-5 rounded-lg bg-amber-100 p-4 text-sm text-amber-800">
                    Booth ini sudah tercatat pernah dikunjungi oleh kontingen kamu.
                </div>
            @else
                <form action="{{ route('booths.scan.store', ['token' => $booth->qr_token]) }}"
                      method="POST"
                      class="mt-6">
                    @csrf

                    <button type="submit"
                        class="w-full rounded-xl bg-[#641c2b] px-5 py-3 font-bold text-white transition hover:bg-[#4d1420]">
                        Konfirmasi Kunjungan
                    </button>
                </form>
            @endif

            <a href="{{ route('contingent.booths') }}"
                class="mt-3 block w-full rounded-xl border border-gray-300 px-5 py-3 text-center font-semibold">
                Kembali ke Daftar Booth
            </a>
        </div>

    </main>

</body>
</html>
