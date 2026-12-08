<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan QR Booth - PROCOMA 2026</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>
</head>

<body class="min-h-screen bg-gray-100 text-gray-800">

    <header class="bg-[#641c2b] px-5 py-5 text-white shadow-lg">
        <h1 class="text-xl font-bold">PROCOMA 2026</h1>
        <p class="text-sm text-gray-200">Scanner QR Booth</p>
    </header>

    <main class="mx-auto max-w-lg px-4 py-6">

        <div class="mb-5 rounded-2xl bg-white p-5 shadow">
            <h2 class="mb-2 text-lg font-bold">Scan QR Code Booth</h2>

            <p class="mb-4 text-sm text-gray-600">
                Arahkan kamera ke QR Code booth untuk mencatat kunjungan
                kontingen secara otomatis.
            </p>

            <div id="reader"
                class="w-full overflow-hidden rounded-xl">
            </div>

            <p id="scan-status"
                class="mt-4 rounded-lg bg-gray-100 p-3 text-center text-sm">
                Menyiapkan kamera dan scanner...
            </p>

            <button id="restart-button"
                type="button"
                class="mt-3 hidden w-full rounded-lg bg-[#641c2b] px-4 py-3 font-semibold text-white">
                Scan Ulang
            </button>
        </div>

        <a href="{{ route('dashboard') }}"
            class="block rounded-lg border border-gray-300 bg-white p-3 text-center font-medium">
            Kembali ke Dashboard
        </a>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const status = document.getElementById('scan-status');
            const restartButton = document.getElementById('restart-button');

            let scanner = null;
            let isProcessing = false;
            let isRunning = false;

            function setStatus(message) {
                status.textContent = message;
            }

            async function startScanner() {
                restartButton.classList.add('hidden');
                isProcessing = false;

                if (scanner && isRunning) {
                    try {
                        await scanner.stop();
                    } catch (error) {
                        console.log('Scanner sebelumnya sudah berhenti.');
                    }

                    isRunning = false;
                }

                if (!scanner) {
                    scanner = new Html5Qrcode('reader');
                }

                setStatus('Arahkan kamera ke QR Code booth...');

                try {
                    await scanner.start(
                        { facingMode: 'environment' },
                        {
                            fps: 10,
                            qrbox: function (viewWidth, viewHeight) {
                                const size = Math.floor(
                                    Math.min(viewWidth, viewHeight) * 0.75
                                );

                                return {
                                    width: size,
                                    height: size
                                };
                            },
                            aspectRatio: 1
                        },
                        async function (decodedText) {
                            if (isProcessing) return;

                            isProcessing = true;
                            setStatus('QR berhasil terbaca. Memeriksa alamat...');

                            try {
                                const scannedUrl = new URL(decodedText);

                                if (scannedUrl.origin !== window.location.origin) {
                                    isProcessing = false;
                                    setStatus(
                                        'QR terbaca, tetapi alamatnya berbeda dari website ini.'
                                    );
                                    return;
                                }

                                if (!/^\/scan\/[a-zA-Z0-9]+\/?$/.test(
                                    scannedUrl.pathname
                                )) {
                                    isProcessing = false;
                                    setStatus(
                                        'QR terbaca, tetapi bukan QR Booth PROCOMA.'
                                    );
                                    return;
                                }

                                setStatus('Berhasil! Membuka halaman booth...');

                                await scanner.stop();
                                isRunning = false;

                                window.location.href =
                                    scannedUrl.pathname + scannedUrl.search;

                            } catch (error) {
                                console.error(error);
                                isProcessing = false;
                                setStatus(
                                    'QR tidak valid atau alamat tidak dapat dibaca. Coba lagi.'
                                );
                            }
                        },
                        function () {
                            // QR belum terbaca; scanner terus mencoba.
                        }
                    );

                    isRunning = true;
                    setStatus('Kamera aktif. Arahkan QR Code ke dalam kotak.');

                } catch (error) {
                    console.error(error);
                    setStatus(
                        'Scanner gagal dimulai. Periksa izin kamera dan koneksi internet.'
                    );
                    restartButton.classList.remove('hidden');
                }
            }

            restartButton.addEventListener('click', startScanner);

            startScanner();
        });
    </script>

</body>
</html>