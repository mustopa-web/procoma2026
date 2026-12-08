```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit KPM | PROCOMA 2026</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 text-gray-800">

    <nav class="bg-[#650D1B] px-6 py-4 text-white shadow-lg">
        <div class="mx-auto flex max-w-5xl items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold">PROCOMA 2026</h1>
                <p class="text-sm text-amber-200">Edit Data KPM</p>
            </div>

            <a href="{{ route('admin.kpms.index') }}"
               class="rounded-lg bg-white/10 px-4 py-2 text-sm hover:bg-white/20">
                Kembali
            </a>
        </div>
    </nav>

    <main class="mx-auto max-w-5xl p-6">
        <div class="mb-6">
            <h2 class="text-2xl font-bold">Edit Data KPM</h2>
            <p class="mt-1 text-sm text-gray-500">
                Perbarui informasi KPM tanpa membuat data baru.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">
                <p class="font-semibold">Periksa kembali data berikut:</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.kpms.update', $kpm) }}" method="POST"
              class="space-y-6 rounded-xl bg-white p-6 shadow">
            @csrf
            @method('PUT')

            <div>
                <label for="nama_kpm" class="mb-2 block text-sm font-semibold">
                    Nama KPM <span class="text-red-600">*</span>
                </label>
                <input type="text" id="nama_kpm" name="nama_kpm"
                       value="{{ old('nama_kpm', $kpm->nama_kpm) }}"
                       required maxlength="255"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-[#650D1B] focus:ring-2 focus:ring-[#650D1B]/20">
                @error('nama_kpm')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="nama_universitas" class="mb-2 block text-sm font-semibold">
                    Nama Universitas <span class="text-red-600">*</span>
                </label>
                <input type="text" id="nama_universitas" name="nama_universitas"
                       value="{{ old('nama_universitas', $kpm->nama_universitas) }}"
                       required maxlength="255"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-[#650D1B] focus:ring-2 focus:ring-[#650D1B]/20">
                @error('nama_universitas')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="kode_kpm" class="mb-2 block text-sm font-semibold">
                    Kode KPM <span class="text-red-600">*</span>
                </label>
                <input type="text" id="kode_kpm" name="kode_kpm"
                       value="{{ old('kode_kpm', $kpm->kode_kpm) }}"
                       required maxlength="255"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-[#650D1B] focus:ring-2 focus:ring-[#650D1B]/20">
                <p class="mt-1 text-xs text-gray-500">
                    Kode harus unik dan hanya boleh berisi huruf, angka, tanda hubung, atau garis bawah.
                </p>
                @error('kode_kpm')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="deskripsi" class="mb-2 block text-sm font-semibold">
                    Deskripsi
                </label>
                <textarea id="deskripsi" name="deskripsi" rows="4"
                          class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-[#650D1B] focus:ring-2 focus:ring-[#650D1B]/20">{{ old('deskripsi', $kpm->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="is_active" class="mb-2 block text-sm font-semibold">
                    Status KPM <span class="text-red-600">*</span>
                </label>
                <select id="is_active" name="is_active" required
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 outline-none focus:border-[#650D1B] focus:ring-2 focus:ring-[#650D1B]/20">
                    <option value="1"
                        {{ (string) old('is_active', (int) $kpm->is_active) === '1' ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="0"
                        {{ (string) old('is_active', (int) $kpm->is_active) === '0' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>
                </select>
                @error('is_active')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse gap-3 border-t pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('admin.kpms.index') }}"
                   class="rounded-lg border border-gray-300 px-5 py-3 text-center font-semibold hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit"
                        class="rounded-lg bg-[#650D1B] px-6 py-3 font-semibold text-white hover:bg-[#4c0914]">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </main>

</body>
</html>
```
