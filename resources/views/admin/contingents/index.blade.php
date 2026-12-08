
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kontingen | PROCOMA 2026</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">

<header class="bg-[#650D1B] text-white shadow-lg">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-5 sm:px-6">
        <div>
            <h1 class="text-xl font-extrabold sm:text-2xl">
                PROCOMA <span class="text-[#D8B45A]">2026</span>
            </h1>
            <p class="text-sm text-white/75">Manajemen Data Kontingen</p>
        </div>

        <a href="{{ route('admin.contingents.create') }}"
           class="rounded-xl bg-[#D8B45A] px-4 py-2.5 text-sm font-bold text-[#480913] transition hover:bg-yellow-300">
            + Tambah Kontingen
        </a>
    </div>
</header>

<main class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6">

    <div>
        <a href="{{ route('dashboard') }}"
           class="text-sm font-semibold text-[#650D1B] hover:underline">
            ← Kembali ke Dashboard
        </a>

        <h2 class="mt-3 text-2xl font-extrabold sm:text-3xl">
            Data Kontingen
        </h2>
        <p class="mt-1 text-sm text-slate-500">
            Kelola identitas kontingen dan hubungkan dengan akun ketua.
        </p>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <p class="font-bold">Terjadi kesalahan:</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Kontingen</p>
            <p class="mt-2 text-3xl font-extrabold text-[#650D1B]">
                {{ $contingents->total() }}
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Halaman Saat Ini</p>
            <p class="mt-2 text-3xl font-extrabold text-[#650D1B]">
                {{ $contingents->count() }}
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Status Data</p>
            <p class="mt-2 text-lg font-bold text-green-700">Terkelola</p>
        </div>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 p-5">
            <h3 class="font-bold sm:text-lg">Daftar Kontingen</h3>
            <p class="mt-1 text-sm text-slate-500">
                Data ketua dan KPM yang terhubung.
            </p>
        </div>

        @if($contingents->isEmpty())
            <div class="px-5 py-14 text-center">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-50 text-2xl">
                    👥
                </div>
                <h4 class="font-bold">Belum Ada Data Kontingen</h4>
                <p class="mt-2 text-sm text-slate-500">
                    Tambahkan kontingen untuk menghubungkan akun ketua.
                </p>
                <a href="{{ route('admin.contingents.create') }}"
                   class="mt-5 inline-block rounded-xl bg-[#650D1B] px-5 py-3 text-sm font-bold text-white hover:bg-[#480913]">
                    Tambah Kontingen
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-4">No.</th>
                            <th class="px-5 py-4">Nama Kontingen</th>
                            <th class="px-5 py-4">Akun Ketua</th>
                            <th class="px-5 py-4">KPM Asal</th>
                            <th class="px-5 py-4">Nomor Telepon</th>
                            <th class="px-5 py-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach($contingents as $contingent)
                            <tr class="transition hover:bg-slate-50">
                                <td class="px-5 py-4">
                                    {{ $contingents->firstItem() + $loop->index }}
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-bold text-slate-800">
                                        {{ $contingent->nama_kontingen }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-500">
                                        Ketua: {{ $contingent->nama_ketua ?: '-' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <p class="font-semibold">
                                        {{ $contingent->user->name ?? 'Akun tidak ditemukan' }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $contingent->user->email ?? '-' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    {{ $contingent->kpm->nama_kpm ?? 'Belum terhubung' }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $contingent->nomor_telepon ?: '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('admin.contingents.edit', $contingent) }}"
                                           class="rounded-lg bg-amber-100 px-3 py-2 font-semibold text-amber-800 hover:bg-amber-200">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.contingents.destroy', $contingent) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data kontingen ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="rounded-lg bg-red-100 px-3 py-2 font-semibold text-red-700 hover:bg-red-200">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 p-5">
                {{ $contingents->links() }}
            </div>
        @endif
    </section>
</main>

</body>
</html>