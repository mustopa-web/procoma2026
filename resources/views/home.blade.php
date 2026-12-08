
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PROCOMA 2026 | Protocol Comparison Activity</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --navy: #071426;
            --navy-light: #102440;
            --gold: #d6b36a;
            --white: #f8f7f3;
            --muted: #b9c2d0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--navy);
            color: var(--white);
            line-height: 1.6;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 8%;
            border-bottom: 1px solid #ffffff18;
        }

        .brand {
            color: var(--gold);
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        nav a {
            color: var(--white);
            text-decoration: none;
            font-size: 14px;
        }

        .hero {
            min-height: 78vh;
            display: flex;
            align-items: center;
            padding: 80px 8%;
            background:
                radial-gradient(
                    ellipse at 80% 20%,
                    #203b5c 0%,
                    transparent 50%
                ),
                linear-gradient(135deg, #071426, #0b1b31);
        }

        .hero-content {
            max-width: 760px;
        }

        .eyebrow {
            color: var(--gold);
            text-transform: uppercase;
            letter-spacing: 4px;
            font-size: 12px;
            font-weight: bold;
        }

        h1 {
            font-size: clamp(44px, 8vw, 88px);
            line-height: 1.05;
            margin: 22px 0;
            letter-spacing: -2px;
        }

        h1 span {
            color: var(--gold);
        }

        .description {
            max-width: 600px;
            color: var(--muted);
            font-size: 17px;
        }

        .theme {
            margin-top: 28px;
            font-size: 14px;
            color: var(--gold);
            font-weight: bold;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 32px;
        }

        .button {
            display: inline-block;
            padding: 13px 22px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .button-primary {
            background: var(--gold);
            color: var(--navy);
        }

        .button-outline {
            border: 1px solid #ffffff50;
            color: var(--white);
        }

        .details {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            padding: 35px 8%;
            background: #0b1a2d;
        }

        .detail-card {
            padding: 22px;
            border: 1px solid #ffffff18;
            border-radius: 8px;
        }

        .detail-card small {
            color: var(--gold);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .detail-card p {
            margin-top: 8px;
            font-size: 15px;
        }

        footer {
            padding: 25px 8%;
            color: var(--muted);
            text-align: center;
            font-size: 12px;
        }

        @media (max-width: 650px) {
            nav {
                padding: 18px 6%;
            }

            .hero {
                padding: 65px 6%;
                min-height: 70vh;
            }

            .details {
                grid-template-columns: 1fr;
                padding: 28px 6%;
            }

            h1 {
                letter-spacing: -1px;
            }
        }
    </style>
</head>

<body>
    <nav>
        <div class="brand">PROCOMA<span>26</span></div>
        <a href="#informasi">Informasi Acara</a>
    </nav>

    <main>
        <section class="hero">
            <div class="hero-content">
                <p class="eyebrow">
                    Protocol Comparison Activity 2026
                </p>

                <h1>
                    Pride in Uniform,<br>
                    <span>Power in Unity.</span>
                </h1>

                <p class="description">
                    Ruang pertemuan komunitas Korps Protokoler Mahasiswa
                    untuk merayakan identitas, berbagi pengalaman,
                    dan membangun koneksi baru.
                </p>

                <p class="theme">
                    BRINGING PROTOCOL COMMUNITIES TOGETHER
                </p>

                <div class="actions">
                    <a class="button button-primary" href="#informasi">
                        Jelajahi PROCOMA
                    </a>

                    <a class="button button-outline" href="#">
                        Pendaftaran Segera
                    </a>
                </div>
            </div>
        </section>

        <section class="details" id="informasi">
            <div class="detail-card">
                <small>Tanggal</small>
                <p>Sabtu, 7 November 2026</p>
            </div>

            <div class="detail-card">
                <small>Lokasi</small>
                <p>Aula Rektorat Universitas Cipasung</p>
            </div>

            <div class="detail-card">
                <small>Kegiatan</small>
                <p>Expo, Cross Benchmarking, dan Protocol Fashion Parade</p>
            </div>
        </section>
    </main>

    <footer>
        PROCOMA 2026 · Pride in Uniform, Power in Unity
    </footer>
</body>
</html>