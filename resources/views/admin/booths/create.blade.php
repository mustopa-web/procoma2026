```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Booth | PROCOMA 2026</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 text-gray-800">

<header class="bg-[#650D1B] px-6 py-5 text-white shadow">
    <div class="mx-auto flex max-w-4xl items-center justify-between">
        <div>
            <h1 class="text-xl font-bold">PROCOMA 2026</h1>
            <p class="text-sm text-amber-200">Tambah Data Booth</p>
        </div>
        <a href="{{ route('admin.booths.index') }}"
           class="rounded-lg bg-white/10 px-4 py-2 text-sm hover:bg-white/20">
            Kembali
        </a>
    </div>
</header>

<main class="mx-auto max-w-4xl p-6">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Tambah Booth Baru</h2>
        <p class="mt-1 text-sm text-gray-500">
            Pilih KPM pemilik booth dan lengkapi informasi lokasinya.
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-lg bg-red-50 p-4 text-red-700">
            <p class="mb-2 font-semibold">Periksa kembali data:</p>
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if ($kpms->isEmpty())
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-5 text-amber-900">
            <p class="font-semibold">Belum ada KPM aktif.</p>
            <p class="mt-1 text-sm">
                Tambahkan atau aktifkan data KPM terlebih dahulu sebelum membuat booth.
            </p>
            <a href="{{ route('admin.kpms.create') }}"
               class="mt-4 inline-block rounded-lg bg-[#650D1B] px-4 py-2 font-semibold text-white">
                Tambah KPM
            </a>
        </div>
    @else
        <form action="{{ route('admin.booths.store') }}" method="POST"
              class="space-y-6 rounded-xl bg-white p-6 shadow-sm">
            @csrf

            <div>
                <label for="kpm_id" class="mb-2 block text-sm font-semibold">
                    Pemilik KPM <span class="text-red-600">*</span>
                </label>
                <select id="kpm_id" name="kpm_id" required
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 focus:border-[#650D1B] focus:outline-none">
                    <option value="">-- Pilih KPM --</option>
                    @foreach ($kpms as $kpm)
                        <option value="{{ $kpm->id }}"
                            {{ (string) old('kpm_id') === (string) $kpm->id ? 'selected' : '' }}>
                            {{ $kpm->nama_kpm }} — {{ $kpm->nama_universitas }}
                        </option>
                    @endforeach
                </select>
                @error('kpm_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="nama_booth" class="mb-2 block text-sm font-semibold">
                    Nama Booth <span class="text-red-600">*</span>
                </label>
                <input type="text" id="nama_booth" name="nama_booth"
                       value="{{ old('nama_booth') }}"
                       maxlength="255" required
                       placeholder="Contoh: Booth KPM Universitas Cipasung"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-[#650D1B] focus:outline-none">
                @error('nama_booth')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="lokasi" class="mb-2 block text-sm font-semibold">
                    Lokasi Booth
                </label>
                <input type="text" id="lokasi" name="lokasi"
                       value="{{ old('lokasi') }}"
                       maxlength="255"
                       placeholder="Contoh: Gedung A, Lantai 1"
                       class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-[#650D1B] focus:outline-none">
                @error('lokasi')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold">Token QR</label>
                <input type="text" value="Dibuat otomatis oleh sistem"
                       readonly
                       class="w-full cursor-not-allowed rounded-lg border border-gray-300 bg-gray-100 px-4 py-3 text-gray-500">
                <p class="mt-1 text-xs text-gray-500">
                    Token unik akan dibuat otomatis saat booth disimpan.
                </p>
            </div>

            <div>
                <label for="is_active" class="mb-2 block text-sm font-semibold">
                    Status Booth <span class="text-red-600">*</span>
                </label>
                <select id="is_active" name="is_active" required
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 focus:border-[#650D1B] focus:outline-none">
                    <option value="1" {{ old('is_active', '1') === '1' ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="0" {{ old('is_active') === '0' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>
                </select>
                @error('is_active')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col-reverse gap-3 border-t pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('admin.booths.index') }}"
                   class="rounded-lg border border-gray-300 px-5 py-3 text-center font-semibold hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit"
                        class="rounded-lg bg-[#650D1B] px-6 py-3 font-semibold text-white hover:bg-[#4c0914]">
                    Simpan Booth
                </button>
            </div>
        </form>
    @endif
</main>

</body>
</html>
```
