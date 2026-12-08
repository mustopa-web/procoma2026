<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kunjungan Booth | PROCOMA 2026</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gray-100 text-gray-800">

<header class="bg-[#650D1B] px-6 py-5 text-white shadow">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold">PROCOMA 2026</h1>
            <p class="text-sm text-amber-200">Rekap Kunjungan Booth</p>
        </div>

        <a href="{{ route('dashboard') }}"
           class="rounded-lg bg-white/10 px-4 py-2 text-sm hover:bg-white/20">
            Dashboard
        </a>
    </div>
</header>

<main class="mx-auto max-w-7xl space-y-6 p-6">

    @if (session('success'))
        <div class="rounded-lg bg-green-50 p-4 text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <section>
        <h2 class="text-2xl font-bold">Kunjungan Booth</h2>
        <p class="mt-1 text-sm text-gray-500">
            Pantau aktivitas kunjungan kontingen selama PROCOMA 2026.
        </p>
    </section>

    {{-- RINGKASAN --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Kunjungan</p>
            <p class="mt-2 text-3xl font-bold text-[#650D1B]">
                {{ $totalVisits }}
            </p>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Booth</p>
            <p class="mt-2 text-3xl font-bold text-[#650D1B]">
                {{ $totalBooths }}
            </p>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Kontingen yang Berkunjung</p>
            <p class="mt-2 text-3xl font-bold text-[#650D1B]">
                {{ $totalContingents }}
            </p>
        </div>

    </section>

    {{-- FILTER --}}
    <section class="rounded-xl bg-white p-5 shadow-sm">
        <form method="GET"
              action="{{ route('admin.visits.index') }}"
              class="flex flex-col gap-3 sm:flex-row sm:items-end">

            <div class="flex-1">
                <label for="booth_id"
                       class="mb-2 block text-sm font-semibold">
                    Filter Booth
                </label>

                <select name="booth_id" id="booth_id"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3">
                    <option value="">Semua Booth</option>

                    @foreach ($booths as $booth)
                        <option value="{{ $booth->id }}"
                            {{ (string) request('booth_id') === (string) $booth->id ? 'selected' : '' }}>
                            {{ $booth->nama_booth }}
                            — {{ $booth->kpm?->nama_kpm ?? 'Tanpa KPM' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit"
                    class="rounded-lg bg-[#650D1B] px-5 py-3 font-semibold text-white hover:bg-[#4c0914]">
                Terapkan Filter
            </button>

            <a href="{{ route('admin.visits.index') }}"
               class="rounded-lg border border-gray-300 px-5 py-3 text-center font-semibold hover:bg-gray-50">
                Reset
            </a>

        </form>
    </section>

    {{-- TABEL KUNJUNGAN --}}
    <section class="overflow-hidden rounded-xl bg-white shadow-sm">

        <div class="border-b p-5">
            <h3 class="text-lg font-bold">Riwayat Kunjungan</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Nama Kontingen</th>
                        <th class="px-5 py-4">Ketua Kontingen</th>
                        <th class="px-5 py-4">Nama Booth</th>
                        <th class="px-5 py-4">KPM Pemilik</th>
                        <th class="px-5 py-4">Waktu Kunjungan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($visits as $visit)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4">
                                {{ $visits->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4 font-semibold">
                                {{ $visit->contingent?->nama_kontingen ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $visit->contingent?->nama_ketua
                                    ?? $visit->contingent?->user?->name
                                    ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $visit->booth?->nama_booth ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $visit->booth?->kpm?->nama_kpm ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $visit->visited_at?->format('d-m-Y H:i')
                                    ?? $visit->created_at?->format('d-m-Y H:i')
                                    ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"
                                class="px-5 py-12 text-center text-gray-500">
                                Belum ada data kunjungan booth.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t p-4">
            {{ $visits->links() }}
        </div>

    </section>

</main>

</body>
</html>
