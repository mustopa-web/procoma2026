<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PROCOMA 2026 - Registrasi Ketua Delegasi & Kontingen</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js untuk Kalkulator Biaya & Interaksi Metode Bayar -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        maroon: {
                            DEFAULT: '#7A0C22',
                            dark: '#4A0311',
                            deep: '#2D0009',
                            light: '#9E1231'
                        },
                        gold: {
                            DEFAULT: '#D4AF37',
                            light: '#F3E5AB',
                            dark: '#AA823F'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes pulseGlow {
            0%, 100% { transform: scale(1); opacity: 0.95; }
            50% { transform: scale(1.08); opacity: 1; }
        }
        .animate-pulse-glow {
            animation: pulseGlow 2.2s infinite ease-in-out;
        }
    </style>
</head>
<body class="bg-maroon-deep min-h-screen flex justify-center items-center font-sans antialiased overflow-x-hidden" x-data="{ count: 10, method: 'DANA' }">

    <!-- 1. WELCOME / SPLASH SCREEN ANIMASI -->
    <div id="splash-screen" class="fixed inset-0 z-50 bg-gradient-to-br from-maroon-deep via-maroon-dark to-maroon flex flex-col justify-center items-center text-white px-6 transition-opacity duration-700 ease-out">
        <div class="text-center space-y-6 max-w-xs flex flex-col items-center">
            
            <div class="relative w-44 h-44 flex items-center justify-center">
                <div class="absolute inset-2 bg-gold/15 rounded-full filter blur-xl animate-pulse-glow"></div>
                <img src="{{ asset('images/logo.png') }}" alt="Logo PROCOMA 2026" class="w-full h-full object-contain filter drop-shadow-2xl animate-pulse-glow relative z-10">
            </div>

            <div class="space-y-2 pt-2">
                <h1 class="text-3xl font-black tracking-wide text-white">
                    Pendaftaran Akun
                </h1>
                <p class="text-xs text-gray-300 italic tracking-wider">
                    “Pride in Uniform, Power in Unity”
                </p>
            </div>

            <div class="pt-4 flex justify-center items-center space-x-2">
                <div class="w-2.5 h-2.5 bg-gold rounded-full animate-bounce" style="animation-delay: 0s"></div>
                <div class="w-2.5 h-2.5 bg-gold rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                <div class="w-2.5 h-2.5 bg-gold rounded-full animate-bounce" style="animation-delay: 0.4s"></div>
            </div>
        </div>
    </div>

    <!-- 2. CONTAINER UTAMA REGISTRASI -->
    <div class="w-full max-w-lg min-h-screen sm:min-h-0 sm:rounded-[2.5rem] bg-gradient-to-b from-maroon-dark via-maroon to-maroon-deep shadow-2xl overflow-hidden flex flex-col justify-between border-0 sm:border sm:border-gold/30 my-0 sm:my-6">
        
        <!-- HEADER DENGAN LOGO BESAR -->
        <div class="px-6 pt-8 pb-6 text-white text-center">
            <div class="flex justify-end items-center mb-2">
                <a href="{{ route('login') }}" class="text-xs font-medium text-gray-200 hover:text-gold bg-white/10 hover:bg-white/20 px-3 py-1.5 rounded-full transition duration-200 border border-white/10">
                    Masuk Akun
                </a>
            </div>

            <div class="flex flex-col items-center justify-center">
                <img src="{{ asset('images/logo.png') }}" alt="PROCOMA 2026" class="h-20 w-auto mb-1 object-contain filter drop-shadow-lg">
                <p class="text-[10px] text-gray-300 tracking-widest uppercase font-light">
                    Pride in Uniform, Power in Unity
                </p>
            </div>
        </div>

        <!-- FORM CARD PUTIH MELENGKUNG -->
        <div class="bg-white rounded-t-[2.5rem] px-6 pt-6 pb-8 shadow-2xl flex-1 flex flex-col justify-between text-gray-800">
            <div>
                <div class="mb-5">
                    <h2 class="text-xl font-bold text-maroon-dark tracking-tight">
                        Registrasi Lengkap Kontingen
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">
                        Isi data ketua, instansi, jumlah delegasi, dan unggah bukti transfer.
                    </p>
                </div>

                <!-- PESAN ERROR VALIDASI -->
                @if ($errors->any())
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-600 px-3 py-2.5 rounded-xl text-xs">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- FORM REGISTRASI TERPADU -->
                <form action="{{ route('register.process') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <!-- BAGIAN 1: AKUN KETUA -->
                    <div class="space-y-3 bg-gray-50 p-4 rounded-2xl border border-gray-100">
                        <h3 class="text-xs font-bold text-maroon uppercase tracking-wider">1. Akun Ketua Delegasi</h3>
                        <div>
                            <label for="name" class="block text-xs font-medium text-gray-500 mb-1">Nama Lengkap Ketua</label>
                            <input id="name" name="name" type="text" required value="{{ old('name') }}"
                                class="w-full px-3.5 py-2.5 bg-white border border-gray-200 rounded-xl text-xs text-gray-800 focus:outline-none focus:ring-2 focus:ring-maroon" 
                                placeholder="Nama Lengkap & Gelar">
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-medium text-gray-500 mb-1">Alamat Email Aktif</label>
                            <input id="email" name="email" type="email" required value="{{ old('email') }}"
                                class="w-full px-3.5 py-2.5 bg-white border border-gray-200 rounded-xl text-xs text-gray-800 focus:outline-none focus:ring-2 focus:ring-maroon" 
                                placeholder="ketua@delegasi.com">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="password" class="block text-xs font-medium text-gray-500 mb-1">Kata Sandi</label>
                                <input id="password" name="password" type="password" required 
                                    class="w-full px-3.5 py-2.5 bg-white border border-gray-200 rounded-xl text-xs text-gray-800 focus:outline-none focus:ring-2 focus:ring-maroon" 
                                    placeholder="Min. 8 karakter">
                            </div>
                            <div>
                                <label for="password_confirmation" class="block text-xs font-medium text-gray-500 mb-1">Konfirmasi Sandi</label>
                                <input id="password_confirmation" name="password_confirmation" type="password" required 
                                    class="w-full px-3.5 py-2.5 bg-white border border-gray-200 rounded-xl text-xs text-gray-800 focus:outline-none focus:ring-2 focus:ring-maroon" 
                                    placeholder="Ulangi sandi">
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN 2: DATA KONTINGEN / INSTANSI -->
                    <div class="space-y-3 bg-gray-50 p-4 rounded-2xl border border-gray-100">
                        <h3 class="text-xs font-bold text-maroon uppercase tracking-wider">2. Data Kontingen</h3>
                        <div>
                            <label for="nama_kontingen" class="block text-xs font-medium text-gray-500 mb-1">Asal Instansi</label>
                            <input id="nama_kontingen" name="nama_kontingen" type="text" required value="{{ old('nama_kontingen') }}"
                                class="w-full px-3.5 py-2.5 bg-white border border-gray-200 rounded-xl text-xs text-gray-800 focus:outline-none focus:ring-2 focus:ring-maroon" 
                                placeholder="Contoh: Universitas Siliwangi">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="kpm_id" class="block text-xs font-medium text-gray-500 mb-1">Nama KPM/KPP</label>
                                <select id="kpm_id" name="kpm_id" class="w-full px-3.5 py-2.5 bg-white border border-gray-200 rounded-xl text-xs text-gray-800 focus:outline-none focus:ring-2 focus:ring-maroon">
                                    <option value="">-- Pilih KPM/KPP --</option>
                                    @isset($kpms)
                                        @foreach($kpms as $kpm)
                                            <option value="{{ $kpm->id }}">{{ $kpm->nama_kpm }}</option>
                                        @endforeach
                                    @endisset
                                </select>
                            </div>
                            <div>
                                <label for="nomor_telepon" class="block text-xs font-medium text-gray-500 mb-1">No WhatsApp Ketua</label>
                                <input id="nomor_telepon" name="nomor_telepon" type="text" required value="{{ old('nomor_telepon') }}"
                                    class="w-full px-3.5 py-2.5 bg-white border border-gray-200 rounded-xl text-xs text-gray-800 focus:outline-none focus:ring-2 focus:ring-maroon" 
                                    placeholder="081234567890">
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN 3: DELEGASI & PEMBAYARAN -->
                    <div class="space-y-3 bg-gray-50 p-4 rounded-2xl border border-gray-100">
                        <h3 class="text-xs font-bold text-maroon uppercase tracking-wider">3. Jumlah Delegasi & Pembayaran</h3>
                        
                        <div>
                            <label for="delegation_count" class="block text-xs font-medium text-gray-500 mb-1">Jumlah Anggota Delegasi (10 - 20 Orang)</label>
                            <input id="delegation_count" name="delegation_count" type="number" min="10" max="20" required x-model.number="count" value="{{ old('delegation_count', 10) }}"
                                class="w-full px-3.5 py-2.5 bg-white border border-gray-200 rounded-xl text-xs text-gray-800 focus:outline-none focus:ring-2 focus:ring-maroon">
                        </div>

                        <!-- Ringkasan Tagihan Otomatis -->
                        <div class="bg-maroon/5 border border-maroon/20 p-3 rounded-xl text-xs space-y-1">
                            <div class="flex justify-between text-gray-600">
                                <span>Biaya per orang:</span>
                                <span class="font-bold">Rp 100.000</span>
                            </div>
                            <div class="pt-1 border-t border-maroon/10 flex justify-between text-sm font-bold text-maroon-dark">
                                <span>Total Tagihan:</span>
                                <span x-text="'Rp ' + (count * 100000).toLocaleString('id-ID')"></span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1.5">Pilih Metode Pembayaran</label>
                            <div class="grid grid-cols-2 gap-3">
                                <label @click="method = 'DANA'" :class="method === 'DANA' ? 'border-maroon bg-maroon/5 ring-1 ring-maroon' : 'border-gray-200'" class="border p-2.5 rounded-xl flex flex-col items-center cursor-pointer transition bg-white">
                                    <input type="radio" name="payment_method" value="DANA" x-model="method" class="hidden">
                                    <span class="text-xs font-bold text-gray-800">DANA</span>
                                    <span class="text-[10px] text-gray-400">0812-3456-7890</span>
                                </label>
                                <label @click="method = 'BRI'" :class="method === 'BRI' ? 'border-maroon bg-maroon/5 ring-1 ring-maroon' : 'border-gray-200'" class="border p-2.5 rounded-xl flex flex-col items-center cursor-pointer transition bg-white">
                                    <input type="radio" name="payment_method" value="BRI" x-model="method" class="hidden">
                                    <span class="text-xs font-bold text-gray-800">Bank BRI</span>
                                    <span class="text-[10px] text-gray-400">1234-0100-5678-502</span>
                                </label>
                            </div>
                        </div>

                        <!-- Info Rekening -->
                        <div class="bg-white border border-gray-200 p-3 rounded-xl text-xs text-gray-600">
                            <template x-if="method === 'DANA'">
                                <div>
                                    <p class="font-bold text-maroon-dark">Transfer ke DANA Panitia:</p>
                                    <p class="mt-0.5">No: <span class="font-semibold text-gray-900">0812-3456-7890</span> (a.n. PROCOMA 2026)</p>
                                </div>
                            </template>
                            <template x-if="method === 'BRI'">
                                <div>
                                    <p class="font-bold text-maroon-dark">Transfer ke Rekening BRI Panitia:</p>
                                    <p class="mt-0.5">No. Rek: <span class="font-semibold text-gray-900">1234-0100-5678-502</span> (a.n. PROCOMA 2026)</p>
                                </div>
                            </template>
                        </div>

                        <div>
                            <label for="proof_file" class="block text-xs font-medium text-gray-500 mb-1">Unggah Bukti Transfer (JPG/PNG/PDF, Max 2MB)</label>
                            <input id="proof_file" name="proof_file" type="file" required accept=".jpg,.jpeg,.png,.pdf"
                                class="w-full px-3 py-2 bg-white border border-gray-200 rounded-xl text-xs text-gray-700 file:mr-3 file:py-1 file:px-2 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-maroon file:text-white hover:file:bg-maroon-dark">
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full py-3.5 px-4 bg-gradient-to-r from-maroon-dark to-maroon hover:from-maroon-deep hover:to-maroon-dark text-white text-xs font-semibold rounded-xl shadow-md transition duration-200">
                            Daftar & Kirim Pembayaran
                        </button>
                    </div>
                </form>
            </div>

            <!-- FOOTER -->
            <div class="mt-6 text-center pt-3 border-t border-gray-100">
                <p class="text-xs text-gray-500">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="font-bold text-maroon hover:text-gold transition duration-150">
                        Masuk di sini
                    </a>
                </p>
            </div>
        </div>

    </div>

    <!-- JAVASCRIPT SPLASH SCREEN -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const splash = document.getElementById('splash-screen');
            setTimeout(() => {
                splash.classList.add('opacity-0');
                setTimeout(() => {
                    splash.style.display = 'none';
                }, 700);
            }, 2000);
        });
    </script>
</body>
</html>