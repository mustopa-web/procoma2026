
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kontingen | PROCOMA 2026</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">

<header class="bg-[#650D1B] text-white shadow-lg">
    <div class="mx-auto max-w-5xl px-4 py-5 sm:px-6">
        <h1 class="text-xl font-extrabold sm:text-2xl">
            PROCOMA <span class="text-[#D8B45A]">2026</span>
        </h1>
        <p class="text-sm text-white/75">Tambah Data Kontingen</p>
    </div>
</header>

<main class="mx-auto max-w-5xl px-4 py-8 sm:px-6">

    <a href="{{ route('admin.contingents.index') }}"
       class="text-sm font-semibold text-[#650D1B] hover:underline">
        ← Kembali ke Data Kontingen
    </a>

    <section class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="bg-gradient-to-r from-[#650D1B] to-[#480913] p-6 text-white sm:p-8">
            <p class="text-sm font-semibold text-[#D8B45A]">MANAJEMEN KONTINGEN</p>
            <h2 class="mt-2 text-2xl font-extrabold sm:text-3xl">
                Tambah Kontingen
            </h2>
            <p class="mt-2 text-sm text-white/80">
                Hubungkan akun ketua dengan data kontingen dan KPM asalnya.
            </p>
        </div>

        <form action="{{ route('admin.contingents.store') }}"
              method="POST"
              class="space-y-6 p-5 sm:p-8">
            @csrf

            @if($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                    <p class="font-bold">Periksa kembali isian berikut:</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                <div class="md:col-span-2">
                    <label for="user_id" class="mb-2 block text-sm font-bold">
                        Akun Ketua Kontingen <span class="text-red-600">*</span>
                    </label>

                    <select id="user_id" name="user_id" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none focus:border-[#650D1B] focus:ring-2 focus:ring-[#650D1B]/20">
                        <option value="">-- Pilih akun ketua --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}"
                                {{ (string) old('user_id') === (string) $user->id ? 'selected' : '' }}>
                                {{ $user->name }} — {{ $user->email }}
                            </option>
                        @endforeach
                    </select>

                    @if($users->isEmpty())
                        <p class="mt-2 text-sm text-amber-700">
                            Tidak ada akun ketua yang tersedia. Pastikan akun sudah terdaftar dengan role ketua_kontingen atau ketua_delegasi dan belum memiliki data kontingen.
                        </p>
                    @endif

                    @error('user_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="kpm_id" class="mb-2 block text-sm font-bold">
                        KPM Asal <span class="text-red-600">*</span>
                    </label>

                    <select id="kpm_id" name="kpm_id" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none focus:border-[#650D1B] focus:ring-2 focus:ring-[#650D1B]/20">
                        <option value="">-- Pilih KPM --</option>
                        @foreach($kpms as $kpm)
                            <option value="{{ $kpm->id }}"
                                {{ (string) old('kpm_id') === (string) $kpm->id ? 'selected' : '' }}>
                                {{ $kpm->nama_kpm }} — {{ $kpm->nama_universitas }}
                            </option>
                        @endforeach
                    </select>

                    @if($kpms->isEmpty())
                        <p class="mt-2 text-sm text-amber-700">
                            Belum ada KPM aktif. Tambahkan atau aktifkan data KPM terlebih dahulu.
                        </p>
                    @endif

                    @error('kpm_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="nama_kontingen" class="mb-2 block text-sm font-bold">
                        Nama Kontingen <span class="text-red-600">*</span>
                    </label>

                    <input type="text" id="nama_kontingen" name="nama_kontingen"
                           value="{{ old('nama_kontingen') }}"
                           required maxlength="255"
                           placeholder="Contoh: Kontingen Universitas Bakti Kencana"
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-[#650D1B] focus:ring-2 focus:ring-[#650D1B]/20">

                    @error('nama_kontingen')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nama_ketua" class="mb-2 block text-sm font-bold">
                        Nama Ketua <span class="text-red-600">*</span>
                    </label>

                    <input type="text" id="nama_ketua" name="nama_ketua"
                           value="{{ old('nama_ketua') }}"
                           required maxlength="255"
                           placeholder="Nama lengkap ketua"
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-[#650D1B] focus:ring-2 focus:ring-[#650D1B]/20">

                    @error('nama_ketua')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nomor_telepon" class="mb-2 block text-sm font-bold">
                        Nomor Telepon
                    </label>

                    <input type="tel" id="nomor_telepon" name="nomor_telepon"
                           value="{{ old('nomor_telepon') }}"
                           maxlength="30"
                           placeholder="Contoh: 08xxxxxxxxxx"
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-[#650D1B] focus:ring-2 focus:ring-[#650D1B]/20">

                    @error('nomor_telepon')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="alamat" class="mb-2 block text-sm font-bold">
                        Alamat
                    </label>

                    <textarea id="alamat" name="alamat" rows="4" maxlength="1000"
                              placeholder="Masukkan alamat atau keterangan kontingen"
                              class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-[#650D1B] focus:ring-2 focus:ring-[#650D1B]/20">{{ old('alamat') }}</textarea>

                    @error('alamat')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
                <a href="{{ route('admin.contingents.index') }}"
                   class="rounded-xl border border-slate-300 px-5 py-3 text-center text-sm font-bold hover:bg-slate-50">
                    Batal
                </a>

                <button type="submit"
                        @disabled($users->isEmpty() || $kpms->isEmpty())
                        class="rounded-xl bg-[#650D1B] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#480913] disabled:cursor-not-allowed disabled:opacity-50">
                    Simpan Kontingen
                </button>
            </div>
        </form>
    </section>

</main>

</body>
</html>