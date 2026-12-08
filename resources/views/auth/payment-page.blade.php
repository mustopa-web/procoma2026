<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PROCOMA 2026 - Halaman Pembayaran</title>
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
<body class="bg-maroon-deep min-h-screen flex justify-center items-center font-sans antialiased overflow-x-hidden p-0 sm:py-6" x-data="{ method: '{{ $payment->payment_method ?? 'DANA' }}' }">

    <div class="w-full max-w-md min-h-screen sm:min-h-0 sm:rounded-[2.5rem] bg-gradient-to-b from-maroon-dark via-maroon to-maroon-deep shadow-2xl overflow-hidden flex flex-col justify-between border-0 sm:border sm:border-gold/30">
        
        <!-- HEADER -->
        <div class="px-6 pt-8 pb-6 text-white text-center">
            <div class="flex justify-between items-center mb-4">
                <span class="text-[10px] font-semibold uppercase tracking-widest text-gold bg-gold/10 px-3 py-1 rounded-full border border-gold/20">
                    {{ $registration->registration_number }}
                </span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs font-semibold text-white bg-white/10 hover:bg-red-600/80 px-3 py-1.5 rounded-full border border-white/20">
                        Keluar
                    </button>
                </form>
            </div>
            <h1 class="text-xl font-black tracking-wider text-white">
                Konfirmasi <span class="text-gold">Pembayaran</span>
            </h1>
            <p class="text-[10px] text-gray-300 tracking-wide mt-0.5 uppercase font-light">
                Kontingen: {{ $registration->contingent->nama_kontingen }}
            </p>
        </div>

        <!-- CARD KONTEN (PUTIH) -->
        <div class="bg-white rounded-t-[2.5rem] px-6 pt-6 pb-8 shadow-2xl flex-1 flex flex-col justify-between text-gray-800 space-y-5">
            <div>
                <!-- Notifikasi Status -->
                @if(session('success'))
                    <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-700 px-3 py-2.5 rounded-xl text-xs">
                        {{ session('success') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-600 px-3 py-2.5 rounded-xl text-xs">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Ringkasan Tagihan -->
                <div class="bg-gray-50 border border-gray-200 p-4 rounded-2xl space-y-2 mb-4">
                    <div class="flex justify-between text-xs text-gray-500">
                        <span>Jumlah Delegasi:</span>
                        <span class="font-bold text-gray-800">{{ $registration->delegation_count }} Orang</span>
                    </div>
                    <div class="flex justify-between text-xs text-gray-500">
                        <span>Status Pembayaran:</span>
                        <span class="font-bold uppercase px-2 py-0.5 rounded text-[10px] 
                            {{ $payment->payment_status == 'paid' ? 'bg-emerald-100 text-emerald-700' : ($payment->payment_status == 'pending_verification' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                            {{ str_replace('_', ' ', $payment->payment_status) }}
                        </span>
                    </div>
                    <div class="pt-2 border-t border-gray-200 flex justify-between text-sm font-bold text-maroon-dark">
                        <span>Total Tagihan:</span>
                        <span>Rp {{ number_format($registration->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>

                @if($payment->rejection_reason)
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-700 p-3 rounded-xl text-xs">
                        <strong>Bukti sebelumnya ditolak:</strong> {{ $payment->rejection_reason }}
                        <p class="mt-1 font-semibold">Silakan unggah ulang bukti transfer yang benar di bawah ini.</p>
                    </div>
                @endif

                <!-- Form Upload & Metode -->
                <form action="{{ route('payment.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1.5">Pilih Metode Pembayaran Resmi</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label @click="method = 'DANA'" :class="method === 'DANA' ? 'border-maroon bg-maroon/5 ring-1 ring-maroon' : 'border-gray-200'" class="border p-3 rounded-xl flex flex-col items-center cursor-pointer transition">
                                <input type="radio" name="payment_method" value="DANA" x-model="method" class="hidden">
                                <span class="text-xs font-bold text-gray-800">DANA</span>
                                <span class="text-[10px] text-gray-400">0812-3456-7890</span>
                            </label>
                            <label @click="method = 'BRI'" :class="method === 'BRI' ? 'border-maroon bg-maroon/5 ring-1 ring-maroon' : 'border-gray-200'" class="border p-3 rounded-xl flex flex-col items-center cursor-pointer transition">
                                <input type="radio" name="payment_method" value="BRI" x-model="method" class="hidden">
                                <span class="text-xs font-bold text-gray-800">Bank BRI</span>
                                <span class="text-[10px] text-gray-400">1234-0100-5678-502</span>
                            </label>
                        </div>
                    </div>

                    <!-- Informasi Rekening Berdasarkan Pilihan -->
                    <div class="bg-maroon/5 border border-maroon/15 p-3.5 rounded-xl text-xs text-gray-700">
                        <template x-if="method === 'DANA'">
                            <div>
                                <p class="font-bold text-maroon-dark">Transfer ke Akun DANA Panitia:</p>
                                <p class="mt-0.5">Nomor: <span class="font-semibold">0812-3456-7890</span> (a.n. PROCOMA 2026)</p>
                            </div>
                        </template>
                        <template x-if="method === 'BRI'">
                            <div>
                                <p class="font-bold text-maroon-dark">Transfer ke Rekening BRI Panitia:</p>
                                <p class="mt-0.5">No. Rek: <span class="font-semibold">1234-0100-5678-502</span> (a.n. PROCOMA 2026)</p>
                            </div>
                        </template>
                    </div>

                    <div>
                        <label for="proof_file" class="block text-xs font-medium text-gray-500 mb-1">Unggah Bukti Transfer (JPG/PNG/PDF, Max 2MB)</label>
                        <input id="proof_file" name="proof_file" type="file" required accept=".jpg,.jpeg,.png,.pdf"
                            class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-maroon file:text-white hover:file:bg-maroon-dark">
                    </div>

                    <div>
                        <button type="submit" class="w-full py-3 px-4 bg-gradient-to-r from-maroon-dark to-maroon text-white text-xs font-semibold rounded-xl shadow-md hover:from-maroon-deep hover:to-maroon-dark transition duration-200">
                            Kirim Bukti Pembayaran
                        </button>
                    </div>
                </form>

                <!-- Tombol Konfirmasi WhatsApp -->
                @php
                    $waMessage = "Halo Panitia PROCOMA 2026,\n\nSaya Ketua Kontingen dari *{$registration->contingent->nama_kontingen}* ingin melakukan konfirmasi pembayaran:\n\n- No Registrasi: {$registration->registration_number}\n- Jumlah Delegasi: {$registration->delegation_count} Orang\n- Total Pembayaran: Rp " . number_format($registration->total_amount, 0, ',', '.') . "\n- Metode: {$payment->payment_method}\n\nBukti transfer telah saya unggah di website. Mohon verifikasinya. Terima kasih.";
                    $waUrl = "https://wa.me/6281234567890?text=" . urlencode($waMessage);
                @endphp
                <div class="pt-2">
                    <a href="{{ $waUrl }}" target="_blank" class="w-full flex justify-center items-center py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-xl shadow-md transition duration-200 gap-2">
                        <span>Konfirmasi via WhatsApp</span>
                    </a>
                </div>
            </div>

            <div class="mt-4 text-center pt-3 border-t border-gray-100">
                <p class="text-[10px] text-gray-400">
                    PROCOMA 2026 &bull; Pride in Uniform, Power in Unity
                </p>
            </div>
        </div>
    </div>

    <!-- Alpine.js untuk interaktif pilihan metode pembayaran -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</body>
</html>