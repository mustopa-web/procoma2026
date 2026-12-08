
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code Booth | PROCOMA 2026</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
</head>

<body class="min-h-screen bg-gray-100 text-gray-800">
    <header class="bg-[#650D1B] px-5 py-5 text-white shadow">
        <div class="mx-auto flex max-w-4xl items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold">PROCOMA 2026</h1>
                <p class="text-sm text-amber-200">QR Code Booth</p>
            </div>

            <a href="{{ route('admin.booths.index') }}"
               class="rounded-lg border border-white/30 px-4 py-2 text-sm font-semibold hover:bg-white/10">
                Kembali
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-4xl px-5 py-8">
        <div class="grid gap-6 md:grid-cols-2">

            <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-wider text-[#850D27]">
                    Informasi Booth
                </p>

                <h2 class="mt-2 text-2xl font-extrabold">
                    {{ $booth->nama_booth }}
                </h2>

                <p class="mt-3 text-sm text-gray-500">
                    KPM Pemilik
                </p>
                <p class="font-semibold">
                    {{ $booth->kpm?->nama_kpm ?? 'KPM tidak tersedia' }}
                </p>

                <p class="mt-4 text-sm text-gray-500">Lokasi</p>
                <p class="font-medium">
                    {{ $booth->lokasi ?: 'Belum ditentukan' }}
                </p>

                <div class="mt-6 rounded-xl bg-amber-50 p-4 text-sm leading-6 text-amber-900">
                    Cetak QR Code ini dan letakkan di booth. Ketua kontingen dapat
                    memindainya menggunakan kamera HP untuk membuka halaman
                    konfirmasi kunjungan.
                </div>
            </section>

            <section class="rounded-2xl border border-gray-200 bg-white p-6 text-center shadow-sm">
                <h3 class="text-lg font-bold">QR Kunjungan Booth</h3>
                <p class="mt-1 text-sm text-gray-500">
                    PROCOMA 2026
                </p>

                <div class="mt-5 flex justify-center">
                    <div id="qrcode" class="inline-block rounded-xl border border-gray-100 bg-white p-3"></div>
                </div>

                <p class="mt-4 break-all text-xs text-gray-500">
                    {{ $scanUrl }}
                </p>

                <button onclick="window.print()"
                        class="mt-5 w-full rounded-lg bg-[#650D1B] px-5 py-3 font-semibold text-white hover:bg-[#480913]">
                    Cetak QR Code
                </button>

                <p class="mt-3 text-xs text-gray-400">
                    Token QR bersifat unik untuk setiap booth.
                </p>
            </section>
        </div>
    </main>

    <script>
        new QRCode(document.getElementById("qrcode"), {
            text: @json($scanUrl),
            width: 240,
            height: 240,
            colorDark: "#650D1B",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });
    </script>

    <style>
        @media print {
            body { background: white !important; }
            header, main > div > section:first-child, button { display: none !important; }
            main { padding: 0 !important; }
            main > div { display: block !important; }
            main > div > section:last-child {
                border: none !important;
                box-shadow: none !important;
                margin: 0 auto;
                max-width: 400px;
            }
        }
    </style>
</body>
</html>