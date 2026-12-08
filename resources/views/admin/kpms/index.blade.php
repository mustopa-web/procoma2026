
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data KPM | PROCOMA 2026</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 text-gray-800">

    <nav class="bg-[#650D1B] px-6 py-4 text-white shadow-lg">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold">PROCOMA 2026</h1>
                <p class="text-sm text-amber-200">Pengelolaan Data KPM</p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="rounded-lg bg-white/10 px-4 py-2 text-sm hover:bg-white/20">
                Kembali ke Dashboard
            </a>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl p-6">

        @if (session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 p-4 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">
                <p class="font-semibold">Data belum berhasil diproses:</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-2xl font-bold">Data Korps Protokoler Mahasiswa</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Kelola data KPM peserta PROCOMA 2026.
                </p>
            </div>

            <a href="{{ route('admin.kpms.create') }}"
               class="rounded-lg bg-[#650D1B] px-5 py-3 text-center font-semibold text-white hover:bg-[#4c0914]">
                + Tambah KPM
            </a>
        </div>

        <div class="overflow-hidden rounded-xl bg-white shadow">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-5 py-4">No.</th>
                            <th class="px-5 py-4">Nama KPM</th>
                            <th class="px-5 py-4">Universitas</th>
                            <th class="px-5 py-4">Kode KPM</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($kpms as $kpm)
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-4">
                                    {{ $kpms->firstItem() + $loop->index }}
                                </td>

                                <td class="px-5 py-4 font-semibold">
                                    {{ $kpm->nama_kpm }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $kpm->nama_universitas }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="rounded bg-gray-100 px-2 py-1">
                                        {{ $kpm->kode_kpm }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    @if ($kpm->is_active)
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="rounded-full bg-gray-200 px-3 py-1 text-xs font-semibold text-gray-600">
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('admin.kpms.edit', $kpm) }}"
                                           class="rounded bg-amber-100 px-3 py-2 font-medium text-amber-800 hover:bg-amber-200">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.kpms.destroy', $kpm) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data KPM ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="rounded bg-red-100 px-3 py-2 font-medium text-red-700 hover:bg-red-200">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-gray-500">
                                    Belum ada data KPM. Silakan klik tombol
                                    <strong>Tambah KPM</strong> untuk memulai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-100 p-4">
                {{ $kpms->links() }}
            </div>
        </div>

    </main>

</body>
</html>

