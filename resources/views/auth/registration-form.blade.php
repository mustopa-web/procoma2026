<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PROCOMA 2026 - Formulir Registrasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        maroon: { DEFAULT: '#7A0C22', dark: '#4A0311', deep: '#2D0009', light: '#9E1231' },
                        gold: { DEFAULT: '#D4AF37', light: '#F3E5AB', dark: '#AA823F' }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-maroon-deep min-h-screen flex justify-center items-center font-sans antialiased overflow-x-hidden p-0 sm:py-6">

    <div class="w-full max-w-md min-h-screen sm:min-h-0 sm:rounded-[2.5rem] bg-gradient-to-b from-maroon-dark via-maroon to-maroon-deep shadow-2xl overflow-hidden flex flex-col justify-between border-0 sm:border sm:border-gold/30">
        
        <!-- HEADER -->
        <div class="px-6 pt-8 pb-6 text-white text-center">
            <div class="flex justify-between items-center mb-4">
                <span class="text-[10px] font-semibold uppercase tracking-widest text-gold bg-gold/10 px-3 py-1 rounded-full border border-gold/20">
                    PROCOMA 2026
                </span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs font-semibold text-white bg-white/10 hover:bg-red-600/80 px-3 py-1.5 rounded-full border border-white/20">
                        Keluar
                    </button>
                </form>
            </div>
            <h1 class="text-xl font-black tracking-wider text-white">
                Formulir <span class="text-gold">Registrasi</span>
            </h1>
            <p class="text-[10px] text-gray-300 tracking-wide mt-0.5 uppercase font-light">
                Kontingen: {{ $contingent->nama_kontingen }}
            </p>
        </div>

        <!-- FORM CARD (PUTIH) -->
        <div class="bg-white rounded-t-[2.5rem] px-6 pt-6 pb-8 shadow-2xl flex-1 flex flex-col justify-between text-gray-800">
            <div>
                <div class="mb-4">
                    <h2 class="text-lg font-bold text-maroon-dark tracking-tight">
                        Atur Jumlah Delegasi
                    </h2>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Ketentuan peserta: Minimal 10 orang, Maksimal 20 orang. Biaya Rp100.000 / orang.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-600 px-3 py-2.5 rounded-xl text-xs">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('registration.store') }}" method="POST" class="space-y-4" x-data="{ count: 10 }">
                    @csrf
                    <div>
                        <label for="delegation_count" class="block text-xs font-medium text-gray-500 mb-1">
                            Jumlah Anggota Delegasi (10 - 20 Orang)
                        </label>
                        <input id="delegation_count" name="delegation_count" type="number" min="10" max="20" required 
                            value="{{ old('delegation_count', 10) }}"
                            x-model.number="count"
                            class="w-full px-3.5 py-3 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-800 focus:outline-none focus:ring-2 focus:ring-maroon focus:bg-white transition duration-200" 
                            placeholder="Masukkan jumlah delegasi">
                    </div>

                    <!-- Ringkasan Otomatis Biaya -->
                    <div class="bg-maroon/5 border border-maroon/15 p-4 rounded-2xl space-y-2">
                        <div class="flex justify-between text-xs text-gray-600">
                            <span>Biaya per orang:</span>
                            <span class="font-semibold text-gray-900">Rp 100.000</span>
                        </div>
                        <div class="flex justify-between text-xs text-gray-600">
                            <span>Jumlah Delegasi:</span>
                            <span class="font-semibold text-gray-900" x-text="count + ' Orang'"></span>
                        </div>
                        <div class="pt-2 border-t border-maroon/10 flex justify-between text-sm font-bold text-maroon-dark">
                            <span>Total Tagihan:</span>
                            <span x-text="'Rp ' + (count * 100000).toLocaleString('id-ID')"></span>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full py-3 px-4 bg-gradient-to-r from-maroon-dark to-maroon text-white text-xs font-semibold rounded-xl shadow-md hover:from-maroon-deep hover:to-maroon-dark transition duration-200">
                            Simpan & Lanjutkan ke Pembayaran
                        </button>
                    </div>
                </form>
            </div>

            <div class="mt-6 text-center pt-3 border-t border-gray-100">
                <p class="text-[10px] text-gray-400">
                    PROCOMA 2026 &bull; Pride in Uniform, Power in Unity
                </p>
            </div>
        </div>

    </div>
</body>
</html>