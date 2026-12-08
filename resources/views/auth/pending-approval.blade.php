<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PROCOMA 2026 - Menunggu Verifikasi</title>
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
    <style>
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-6px) rotate(5deg); }
        }
        .animate-float {
            animation: floatSlow 3s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-maroon-deep min-h-screen flex justify-center items-center font-sans antialiased overflow-x-hidden p-0 sm:py-6">

    <div class="w-full max-w-md min-h-screen sm:min-h-0 sm:rounded-[2.5rem] bg-gradient-to-b from-maroon-dark via-maroon to-maroon-deep shadow-2xl overflow-hidden flex flex-col justify-between border-0 sm:border sm:border-gold/30">
        
        <!-- HEADER -->
        <div class="px-6 pt-10 pb-6 text-white text-center">
            <span class="text-[10px] font-semibold uppercase tracking-widest text-gold bg-gold/10 px-3.5 py-1.5 rounded-full border border-gold/20">
                {{ optional($registration)->registration_number ?? 'PROC-2026' }}
            </span>
            <h1 class="text-2xl font-black tracking-wider text-white mt-4">
                Menunggu <span class="text-gold">Verifikasi</span>
            </h1>
            <p class="text-xs text-gray-300 tracking-wide mt-1 font-light px-2">
                Pendaftaran & bukti pembayaran berhasil dikirim. Panitia sedang memeriksa data Anda.
            </p>
        </div>

        <!-- CARD KONTEN (PUTIH MELENGKUNG) -->
        <div class="bg-white rounded-t-[2.5rem] px-6 pt-8 pb-8 shadow-2xl flex-1 flex flex-col justify-between text-gray-800 space-y-6">
            
            <div class="space-y-5 text-center">
                <!-- IKON MENUNGGU BERANIMASI HALUS -->
                <div class="relative w-20 h-20 mx-auto flex items-center justify-center">
                    <div class="absolute inset-0 bg-gold/20 rounded-full animate-ping opacity-75"></div>
                    <div class="relative w-20 h-20 bg-gradient-to-tr from-gold/30 to-gold/10 rounded-2xl border border-gold/40 flex items-center justify-center text-3xl shadow-inner animate-float">
                        ⏳
                    </div>
                </div>

                <!-- RINGKASAN STATUS -->
                <div class="bg-amber-50/70 border border-amber-200/80 p-4 rounded-2xl text-left text-xs space-y-2 shadow-sm">
                    <div class="flex justify-between items-center pb-2 border-b border-amber-200/50">
                        <span class="text-gray-500 font-medium">Status Pembayaran:</span>
                        <span class="text-amber-700 font-extrabold uppercase px-2 py-0.5 bg-amber-100 rounded-md text-[10px]">
                            Menunggu Verifikasi
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500 font-medium">Total Tagihan:</span>
                        <span class="text-gray-900 font-bold">Rp {{ number_format(optional($registration)->total_amount ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500 font-medium">Metode Bayar:</span>
                        <span class="text-gray-900 font-bold">{{ optional(optional($registration)->payment)->payment_method ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- TOMBOL AKSI -->
            @php
                $regNum = optional($registration)->registration_number ?? 'PROCOMA';
                $total = number_format(optional($registration)->total_amount ?? 0, 0, ',', '.');
                $waMessage = "Halo Panitia PROCOMA 2026,\n\nSaya telah mendaftar dengan No Registrasi: *{$regNum}* (Total Tagihan: Rp {$total}). Mohon bantuan verifikasi pembayarannya. Terima kasih.";
                $waUrl = "https://wa.me/6281234567890?text=" . urlencode($waMessage);
            @endphp

            <div class="space-y-3 pt-2">
                <a href="{{ $waUrl }}" target="_blank" class="w-full flex items-center justify-center gap-2 py-3.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-lg transition duration-200">
                    <span>Konfirmasi via WhatsApp Panitia</span>
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-2 text-xs text-gray-400 font-semibold hover:text-red-600 transition duration-150">
                        Keluar / Logout Akun
                    </button>
                </form>
            </div>

            <!-- FOOTER -->
            <div class="text-center pt-2 border-t border-gray-100">
                <p class="text-[10px] text-gray-400 tracking-wide uppercase">
                    PROCOMA 2026 &bull; Pride in Uniform, Power in Unity
                </p>
            </div>
        </div>

    </div>

</body>
</html>