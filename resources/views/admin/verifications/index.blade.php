<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PROCOMA 2026 - Verifikasi Pendaftaran & Pembayaran</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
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
<body class="bg-slate-100 font-sans antialiased text-slate-800 min-h-screen">

    <!-- NAVBAR HEADER ADMIN -->
    <header class="bg-maroon-dark text-white sticky top-0 z-30 shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <span class="text-xs font-bold bg-gold/20 text-gold px-2.5 py-1 rounded-lg border border-gold/30">
                    PANEL ADMIN
                </span>
                <h1 class="text-base sm:text-lg font-black tracking-wide text-white">
                    PROCOMA <span class="text-gold">2026</span>
                </h1>
            </div>
            <a href="{{ route('admin.verifications.index') }}" class="text-xs font-semibold bg-white/10 hover:bg-white/20 text-white px-3 py-1.5 rounded-xl border border-white/20 transition">
                Kembali ke Menu Utama
            </a>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">

        <!-- NOTIFIKASI SUKSES -->
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-xs font-bold flex items-center justify-between shadow-sm">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-bold">✕</button>
            </div>
        @endif

        <!-- STATISTIK REAL-TIME -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm">
                <p class="text-[10px] uppercase font-bold text-slate-400">Total Pendaftaran</p>
                <p class="text-2xl font-black text-slate-800 mt-1">{{ $stats['total_registrations'] }}</p>
            </div>

            <div class="bg-amber-50/50 p-4 sm:p-5 rounded-2xl border border-amber-200 shadow-sm">
                <p class="text-[10px] uppercase font-bold text-amber-700">Menunggu Verifikasi</p>
                <p class="text-2xl font-black text-amber-600 mt-1">{{ $stats['pending_payments'] }}</p>
            </div>

            <div class="bg-emerald-50/50 p-4 sm:p-5 rounded-2xl border border-emerald-200 shadow-sm">
                <p class="text-[10px] uppercase font-bold text-emerald-700">Pembayaran Lunas</p>
                <p class="text-2xl font-black text-emerald-600 mt-1">{{ $stats['approved_payments'] }}</p>
            </div>

            <div class="bg-maroon/5 p-4 sm:p-5 rounded-2xl border border-maroon/20 shadow-sm">
                <p class="text-[10px] uppercase font-bold text-maroon-dark">Total Dana Terverifikasi</p>
                <p class="text-lg sm:text-xl font-black text-maroon-dark mt-1">
                    Rp {{ number_format($stats['total_verified_amount'], 0, ',', '.') }}
                </p>
            </div>
        </div>

        <!-- TABEL KONTEN & FILTER -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            
            <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                <div>
                    <h2 class="font-bold text-slate-800 text-sm sm:text-base">Verifikasi Registrasi & Pembayaran</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Periksa bukti transfer dan setujui pendaftaran peserta.</p>
                </div>

                <!-- FILTER STATUS -->
                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <a href="{{ route('admin.verifications.index') }}" class="text-xs px-3 py-1.5 rounded-xl font-medium border {{ !request('status') ? 'bg-maroon text-white border-maroon' : 'bg-slate-50 text-slate-600 border-slate-200' }}">
                        Semua
                    </a>
                    <a href="{{ route('admin.verifications.index', ['status' => 'pending_verification']) }}" class="text-xs px-3 py-1.5 rounded-xl font-medium border {{ request('status') == 'pending_verification' ? 'bg-amber-600 text-white border-amber-600' : 'bg-slate-50 text-slate-600 border-slate-200' }}">
                        Menunggu
                    </a>
                    <a href="{{ route('admin.verifications.index', ['status' => 'paid']) }}" class="text-xs px-3 py-1.5 rounded-xl font-medium border {{ request('status') == 'paid' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-slate-50 text-slate-600 border-slate-200' }}">
                        Lunas
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-bold uppercase tracking-wider">
                            <th class="p-4">No. Registrasi</th>
                            <th class="p-4">Kontingen / Ketua</th>
                            <th class="p-4">Delegasi</th>
                            <th class="p-4">Total Tagihan</th>
                            <th class="p-4">Metode</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-center">Bukti & Aksinya</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($registrations as $reg)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="p-4 font-mono font-bold text-maroon-dark whitespace-nowrap">
                                    {{ $reg->registration_number }}
                                </td>
                                <td class="p-4 min-w-[180px]">
                                    <p class="font-bold text-slate-900">{{ $reg->contingent->nama_kontingen ?? '-' }}</p>
                                    <p class="text-[10px] text-slate-500">Ketua: {{ $reg->user->name ?? '-' }} ({{ $reg->contingent->nomor_telepon ?? '-' }})</p>
                                </td>
                                <td class="p-4 font-semibold text-slate-700 whitespace-nowrap">
                                    {{ $reg->delegation_count }} Orang
                                </td>
                                <td class="p-4 font-bold text-slate-900 whitespace-nowrap">
                                    Rp {{ number_format($reg->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="p-4 font-semibold text-slate-600">
                                    {{ optional($reg->payment)->payment_method ?? 'DANA' }}
                                </td>
                                <td class="p-4 whitespace-nowrap">
                                    @php $status = optional($reg->payment)->payment_status ?? 'unpaid'; @endphp
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase 
                                        {{ $status == 'paid' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : ($status == 'pending_verification' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-red-100 text-red-800 border border-red-200') }}">
                                        {{ str_replace('_', ' ', $status) }}
                                    </span>
                                </td>
                                <td class="p-4 text-center whitespace-nowrap">
                                    @if(optional($reg->payment)->proof_file_path)
                                        <div class="flex items-center justify-center gap-2">
                                            <!-- Tombol Pratinjau Bukti -->
                                            <a href="{{ route('admin.verifications.proof', $reg->payment->id) }}" target="_blank" 
                                               class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg text-[10px] border border-slate-300 transition flex items-center gap-1">
                                                🔍 Lihat Bukti
                                            </a>

                                            @if($reg->payment->payment_status === 'pending_verification')
                                                <!-- Form Setujui -->
                                                <form action="{{ route('admin.verifications.payment.update', $reg->payment->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    <input type="hidden" name="status" value="paid">
                                                    <button type="submit" onclick="return confirm('Setujui pembayaran ini? Akses dashboard peserta akan terbuka otomatis.')"
                                                            class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-[10px] font-bold shadow-sm transition">
                                                        ✓ Setujui
                                                    </button>
                                                </form>

                                                <!-- Form Tolak -->
                                                <form action="{{ route('admin.verifications.payment.update', $reg->payment->id) }}" method="POST" class="inline" onsubmit="
                                                    let reason = prompt('Masukkan alasan penolakan:');
                                                    if(!reason) return false;
                                                    this.querySelector('[name=rejection_reason]').value = reason;
                                                ">
                                                    @csrf
                                                    <input type="hidden" name="status" value="rejected">
                                                    <input type="hidden" name="rejection_reason" value="">
                                                    <button type="submit" class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded-lg text-[10px] font-bold shadow-sm transition">
                                                        ✕ Tolak
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-[10px] text-slate-400 italic">Belum unggah</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-8 text-center text-slate-400">
                                    Belum ada data pendaftaran yang sesuai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- PAGINASI -->
            <div class="p-4 border-t border-slate-100">
                {{ $registrations->links() }}
            </div>
        </div>

    </main>

</body>
</html>