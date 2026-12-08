<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PROCOMA 2026 - Login</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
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
<body class="bg-maroon-deep min-h-screen flex justify-center items-center font-sans antialiased overflow-x-hidden">

    <!-- 1. WELCOME / SPLASH SCREEN ANIMASI -->
    <div id="splash-screen" class="fixed inset-0 z-50 bg-gradient-to-br from-maroon-deep via-maroon-dark to-maroon flex flex-col justify-center items-center text-white px-6 transition-opacity duration-700 ease-out">
        <div class="text-center space-y-6 max-w-xs flex flex-col items-center">
            
            <!-- LOGO GAMBAR TAMPIL LANGSUNG TANPA BUNGKUSAN & LEBIH BESAR -->
            <div class="relative w-44 h-44 flex items-center justify-center">
                <div class="absolute inset-2 bg-gold/15 rounded-full filter blur-xl animate-pulse-glow"></div>
                <img src="{{ asset('images/logo.png') }}" alt="Logo PROCOMA 2026" class="w-full h-full object-contain filter drop-shadow-2xl animate-pulse-glow relative z-10">
            </div>

            <!-- TEKS SAMBUTAN -->
            <div class="space-y-2 pt-2">
                <h1 class="text-3xl font-black tracking-wide text-white">
                    Selamat Datang
                </h1>
                <p class="text-xs text-gray-300 italic tracking-wider">
                    “Pride in Uniform, Power in Unity”
                </p>
            </div>

            <!-- BOUNCING DOTS LOADING -->
            <div class="pt-4 flex justify-center items-center space-x-2">
                <div class="w-2.5 h-2.5 bg-gold rounded-full animate-bounce" style="animation-delay: 0s"></div>
                <div class="w-2.5 h-2.5 bg-gold rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                <div class="w-2.5 h-2.5 bg-gold rounded-full animate-bounce" style="animation-delay: 0.4s"></div>
            </div>
        </div>
    </div>

    <!-- 2. CONTAINER UTAMA LOGIN -->
    <div class="w-full max-w-md min-h-screen sm:min-h-0 sm:rounded-[2.5rem] bg-gradient-to-b from-maroon-dark via-maroon to-maroon-deep shadow-2xl overflow-hidden flex flex-col justify-between border-0 sm:border sm:border-gold/30">
        
        <!-- HEADER DENGAN LOGO BESAR TANPA BUNGKUS -->
        <div class="px-6 pt-8 pb-6 text-white text-center">
            <div class="flex justify-end items-center mb-2">
                <a href="{{ route('register') }}" class="text-xs font-medium text-gray-200 hover:text-gold bg-white/10 hover:bg-white/20 px-3 py-1.5 rounded-full transition duration-200 border border-white/10">
                    Daftar Akun
                </a>
            </div>

            <div class="flex flex-col items-center justify-center">
                <!-- Logo tanpa pembungkus & lebih besar -->
                <img src="{{ asset('images/logo.png') }}" alt="PROCOMA 2026" class="h-24 w-auto mb-1 object-contain filter drop-shadow-lg">
                <p class="text-[10px] text-gray-300 tracking-widest uppercase font-light">
                    Pride in Uniform, Power in Unity
                </p>
            </div>
        </div>

        <!-- FORM CARD (PUTIH) -->
        <div class="bg-white rounded-t-[2.5rem] px-6 pt-6 pb-8 shadow-2xl flex-1 flex flex-col justify-between text-gray-800">
            <div>
                <div class="mb-5">
                    <h2 class="text-xl font-bold text-maroon-dark tracking-tight">
                        Masuk Akun
                    </h2>
                    <p class="text-xs text-gray-500 mt-1">
                        Masukkan email dan kata sandi Anda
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

                @if (session('success'))
                    <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-600 px-3 py-2.5 rounded-xl text-xs">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- FORM LOGIN -->
                <form action="{{ route('login.process') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="block text-xs font-medium text-gray-500 mb-1">
                            Alamat Email
                        </label>
                        <input id="email" name="email" type="email" autocomplete="email" required 
                            value="{{ old('email') }}"
                            class="w-full px-3.5 py-3 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-maroon focus:bg-white transition duration-200" 
                            placeholder="nama@kpm-delegasi.com">
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-medium text-gray-500 mb-1">
                            Kata Sandi
                        </label>
                        <input id="password" name="password" type="password" autocomplete="current-password" required 
                            class="w-full px-3.5 py-3 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-maroon focus:bg-white transition duration-200" 
                            placeholder="••••••••">
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full py-3 px-4 bg-gradient-to-r from-maroon-dark to-maroon hover:from-maroon-deep hover:to-maroon-dark text-white text-xs font-semibold rounded-xl shadow-md focus:outline-none focus:ring-2 focus:ring-maroon transition duration-200 active:scale-[0.99]">
                            Masuk Ke Dashboard
                        </button>
                    </div>
                </form>
            </div>

            <!-- FOOTER -->
            <div class="mt-6 text-center pt-3 border-t border-gray-100">
                <p class="text-xs text-gray-500">
                    Belum punya akun ketua delegasi? 
                    <a href="{{ route('register') }}" class="font-bold text-maroon hover:text-gold transition duration-150">
                        Daftar Sekarang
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