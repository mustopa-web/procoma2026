
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Kunjungan | PROCOMA 2026</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex min-h-screen items-center justify-center bg-gray-100 px-4 py-8 text-gray-800">
    <main class="w-full max-w-lg overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-lg">

        <header class="bg-[#650D1B] px-6 py-6 text-center text-white">
            <div class="text-4xl">📍</div>
            <h1 class="mt-2 text-xl font-extrabold">PROCOMA 2026</h1>
            <p class="mt-1 text-sm text-amber-200">Konfirmasi Kunjungan Booth</p>
        </header>

        <div class="p-6">

            @if (session('success'))
                <div class="mb-5 rounded-lg border border-green-200 bg-green-50 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @if ($message)
                <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 text-amber-900">
                    {{ $message }}
                </div>
            @elseif ($contingent)
                <p class="text-sm text-gray-500">Halo,</p>
                <h2 class="text-xl font-bold">{{ $contingent->nama_ketua }}</h2>
                <p class="mt-1 text-sm text-gray-600">
                    Kontingen: {{ $contingent->nama_kontingen }}
                </p>

                <div class="my-6 rounded-xl border border-gray-200 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                        Booth yang dipindai
                    </p>

                    <h3 class="mt-2 text-xl font-extrabold text-[#650D1B]">
                        {{ $booth->nama_booth }}
                    </h3>

                    <p class="mt-2 text-sm text-gray-600">
                        KPM: {{ $booth->kpm?->nama_kpm ?? 'Tidak tersedia' }}
                    </p>

                    <p class="mt-1 text-sm text-gray-600">
                        Lokasi: {{ $booth->lokasi ?: 'Belum ditentukan' }}
                    </p>
                </div>

                @if ($alreadyVisited)
                    <div class="rounded-lg border border-blue-200 bg-blue-50 p-4 text-blue-800">
                        <p class="font-bold">Kunjungan sudah tercatat</p>
                        <p class="mt-1 text-sm">
                            Kontingen kamu sudah pernah mengunjungi booth ini.
                            Kunjungan kedua tidak akan dihitung.
                        </p>
                    </div>
                @else
                    <p class="mb-4 text-sm leading-6 text-gray-600">
                        Pastikan nama booth sudah benar sebelum mencatat kunjungan.
                        Setiap kontingen hanya dapat tercatat satu kali per booth.
                    </p>

                    <form action="{{ route('booths.scan.store', ['token' => request()->route('token')]) }}"
                          method="POST">
                        @csrf

                        <button type="submit"
                                class="w-full rounded-lg bg-[#650D1B] px-5 py-3 font-bold text-white transition hover:bg-[#480913]">
                            Konfirmasi Kunjungan
                        </button>
                    </form>
                @endif
            @endif

            <a href="{{ route('dashboard') }}"
               class="mt-4 block text-center text-sm font-semibold text-[#650D1B] hover:underline">
                Kembali ke Dashboard
            </a>
        </div>
    </main>
</body>
</html>