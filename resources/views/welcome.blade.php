<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Platform Pelatihan dan Pengembangan SDM - PT SUCOFINDO (Persero)</title>

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        /* ============================================================
           SUCOFINDO COLOR PALETTE & DESIGN SYSTEM
           ============================================================ */
        :root {
            --scf-navy-dark: #061B2E;        /* Navy gelap dasar */
            --scf-navy: #0B2945;             /* Navy utama */
            --scf-navy-card: #0F375C;        /* Navy kartu fitur */
            --scf-navy-card-hover: #144470;  /* Navy kartu saat hover */
            --scf-navy-footer: #041320;      /* Navy footer paling bawah */
            --scf-blue: #0879C9;             /* Biru SUCOFINDO */
            --scf-blue-hover: #0099e6;       /* Biru hover */
            --scf-blue-light: #42B4F5;       /* Biru muda penekanan judul */
            --scf-white: #FFFFFF;            /* Putih */
            --scf-text-muted: #B8C7D9;       /* Abu-abu teks resmi */
            --scf-cyan: #00C4E8;             /* Aksen cyan fitur 1 */
            --scf-yellow: #F5B400;           /* Aksen kuning fitur 2 */
            --scf-green: #10B981;            /* Aksen hijau fitur 3 */
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            height: 100%;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--scf-navy-dark);
            background-image: 
                radial-gradient(circle at 12% 18%, rgba(8, 121, 201, 0.22) 0%, transparent 40%),
                radial-gradient(circle at 88% 82%, rgba(0, 196, 232, 0.14) 0%, transparent 45%),
                linear-gradient(135deg, #061B2E 0%, #0B2945 52%, #061B2E 100%);
            background-attachment: fixed;
            color: var(--scf-white);
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            position: relative;
        }

        /* Fixed Background Ambient Glow Container (Never causes overflow / scrollbar) */
        .bg-ambient-layer {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            overflow: hidden;
            pointer-events: none;
            z-index: 0;
        }

        .bg-ambient-layer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: radial-gradient(rgba(66, 180, 245, 0.08) 1px, transparent 1px);
            background-size: 36px 36px;
        }

        .ambient-glow-1 {
            position: absolute;
            width: 460px;
            height: 460px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(8, 121, 201, 0.18) 0%, transparent 70%);
            top: -100px;
            right: -80px;
        }

        .ambient-glow-2 {
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 196, 232, 0.12) 0%, transparent 70%);
            bottom: -120px;
            left: -100px;
        }

        /* ============================================================
           1. HEADER / NAVBAR
           ============================================================ */
        .welcome-navbar {
            flex-shrink: 0;
            padding: 0.9rem 0;
            background: rgba(6, 27, 46, 0.72);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(8, 121, 201, 0.25);
            position: relative;
            z-index: 20;
        }

        .logo-box {
            background: var(--scf-white);
            padding: 6px 15px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.8);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .logo-box:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.38);
        }

        .logo-box img {
            height: 36px;
            width: auto;
            max-width: 150px;
            object-fit: contain;
            display: block;
        }

        .brand-text-wrapper {
            margin-left: 14px;
            line-height: 1.25;
        }

        .brand-text-name {
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--scf-white);
            letter-spacing: 0.5px;
        }

        .brand-text-sub {
            font-size: 0.73rem;
            color: var(--scf-text-muted);
            font-weight: 400;
        }

        .btn-cta-secondary {
            background: rgba(8, 121, 201, 0.18);
            color: var(--scf-white);
            border: 1px solid rgba(66, 180, 245, 0.45);
            padding: 0.75rem 1.8rem;
            border-radius: 50px;
            font-weight: 500;
            font-size: 0.95rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: all 0.25s ease;
            backdrop-filter: blur(8px);
        }

        .btn-cta-secondary:hover {
            background: var(--scf-blue);
            color: var(--scf-white);
            border-color: var(--scf-blue-light);
            box-shadow: 0 4px 16px rgba(8, 121, 201, 0.45);
            transform: translateY(-1px);
        }

        /* ============================================================
           2. MAIN HERO SECTION (Takes all available space, centered)
           ============================================================ */
        .hero-section {
            flex: 1 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.75rem 0;
            position: relative;
            z-index: 10;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(8, 121, 201, 0.16);
            border: 1px solid rgba(66, 180, 245, 0.35);
            color: var(--scf-blue-light);
            padding: 5px 14px;
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            margin-bottom: 0.85rem;
            animation: fadeInUp 0.5s ease forwards;
        }

        .hero-company {
            color: var(--scf-text-muted);
            font-size: 1rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 0.35rem;
            animation: fadeInUp 0.6s ease forwards;
        }

        .hero-title {
            font-size: clamp(1.9rem, 3.2vw, 2.75rem);
            font-weight: 800;
            line-height: 1.22;
            color: var(--scf-white);
            margin-bottom: 0.85rem;
            letter-spacing: -0.4px;
            animation: fadeInUp 0.7s ease forwards;
        }

        .text-blue-light {
            color: var(--scf-blue-light);
            text-shadow: 0 0 25px rgba(66, 180, 245, 0.28);
        }

        .hero-desc {
            font-size: 0.95rem;
            line-height: 1.65;
            color: var(--scf-text-muted);
            font-weight: 400;
            margin-bottom: 1.5rem;
            max-width: 550px;
            animation: fadeInUp 0.8s ease forwards;
        }

        /* Tombol Utama Masuk / Login */
        .btn-cta-main {
            background: linear-gradient(135deg, var(--scf-blue) 0%, var(--scf-blue-hover) 100%);
            color: var(--scf-white);
            font-weight: 600;
            font-size: 1rem;
            padding: 0.8rem 2.1rem;
            border-radius: 50px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 8px 24px rgba(8, 121, 201, 0.45);
            border: 1px solid rgba(255, 255, 255, 0.25);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.9s ease forwards;
        }

        .btn-cta-main::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.22), transparent);
            transition: left 0.6s ease;
        }

        .btn-cta-main:hover {
            color: var(--scf-white);
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 12px 30px rgba(8, 121, 201, 0.6);
            border-color: rgba(255, 255, 255, 0.45);
        }

        .btn-cta-main:hover::before {
            left: 100%;
        }

        .btn-cta-main .arrow-move {
            transition: transform 0.25s ease;
        }

        .btn-cta-main:hover .arrow-move {
            transform: translateX(4px);
        }

        /* ============================================================
           3. PANEL FITUR SISTEM (KOLOM KANAN)
           ============================================================ */
        .feature-panel {
            animation: fadeInUp 0.7s ease forwards;
        }

        .feature-card {
            background: var(--scf-navy-card);
            border: 1px solid rgba(66, 180, 245, 0.18);
            border-radius: 14px;
            padding: 1rem 1.2rem;
            margin-bottom: 0.85rem;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2);
            transition: all 0.28s ease;
            position: relative;
            overflow: hidden;
        }

        .feature-card:last-child {
            margin-bottom: 0;
        }

        .feature-card:hover {
            background: var(--scf-navy-card-hover);
            border-color: rgba(66, 180, 245, 0.48);
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.3);
        }

        .feature-icon-box {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
            transition: transform 0.25s ease;
        }

        .feature-card:hover .feature-icon-box {
            transform: scale(1.08);
        }

        /* 3 Aksen Warna Ikon Khusus */
        .icon-cyan {
            background: rgba(0, 196, 232, 0.12);
            color: var(--scf-cyan);
            border: 1px solid rgba(0, 196, 232, 0.32);
        }

        .icon-yellow {
            background: rgba(245, 180, 0, 0.12);
            color: var(--scf-yellow);
            border: 1px solid rgba(245, 180, 0, 0.32);
        }

        .icon-green {
            background: rgba(16, 185, 129, 0.12);
            color: var(--scf-green);
            border: 1px solid rgba(16, 185, 129, 0.32);
        }

        .feature-body {
            flex: 1;
        }

        .feature-title {
            font-size: 0.94rem;
            font-weight: 600;
            color: var(--scf-white);
            margin-bottom: 3px;
        }

        .feature-desc {
            font-size: 0.81rem;
            color: var(--scf-text-muted);
            line-height: 1.45;
            margin: 0;
        }

        /* ============================================================
           4. FOOTER (Paling Bawah Halaman Tanpa Area Kosong di Bawahnya)
           ============================================================ */
        .welcome-footer {
            flex-shrink: 0;
            width: 100%;
            background: var(--scf-navy-footer);
            border-top: 1px solid rgba(8, 121, 201, 0.32);
            padding: 0.85rem 0;
            position: relative;
            z-index: 20;
        }

        .footer-text {
            color: var(--scf-text-muted);
            font-size: 0.84rem;
            margin: 0;
            text-align: center;
            letter-spacing: 0.2px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ============================================================
           5. ANIMASI FADE-IN & SLIDE-UP
           ============================================================ */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(14px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ============================================================
           6. RESPONSIVITAS
           ============================================================ */
        @media (max-width: 991.98px) {
            .hero-section {
                padding: 1.75rem 0 2rem;
                text-align: center;
            }

            .hero-company {
                justify-content: center;
            }

            .hero-desc {
                margin-left: auto;
                margin-right: auto;
            }

            .feature-panel {
                margin-top: 1.75rem;
                max-width: 550px;
                margin-left: auto;
                margin-right: auto;
                text-align: left;
            }
        }
    </style>
</head>
<body>
    <!-- Fixed Background Ambient Glow (Does not add scroll height) -->
    <div class="bg-ambient-layer">
        <div class="ambient-glow-1"></div>
        <div class="ambient-glow-2"></div>
    </div>

    <!-- 1. HEADER / NAVBAR -->
    <header class="welcome-navbar">
        <div class="container">
            <div class="d-flex align-items-center">
                <!-- Logo Resmi PT SUCOFINDO & Identitas di Kiri Atas -->
                <div class="logo-box">
                    <img src="{{ asset('images/sucofindo-logo.png') }}" alt="Logo Resmi PT SUCOFINDO">
                </div>
                <div class="brand-text-wrapper">
                    <div class="brand-text-name">PT SUCOFINDO (Persero)</div>
                    <div class="brand-text-sub">Human Capital Center</div>
                </div>
            </div>
        </div>
    </header>

    <!-- 2. MAIN HERO SECTION -->
    <main class="hero-section">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <!-- Kolom Kiri: Judul, Deskripsi & Tombol Aksi Utama -->
                <div class="col-lg-6 col-xl-7">
                    <!-- Label Kategori -->
                    <div class="hero-badge">
                        <i class="bi bi-shield-check"></i>
                        <span>Human Capital Center &bull; BUMN Terpercaya</span>
                    </div>

                    <!-- Nama Perusahaan -->
                    <div class="hero-company">
                        PT SUCOFINDO (Persero)
                    </div>

                    <!-- Judul Utama Sistem -->
                    <h1 class="hero-title">
                        Platform Pelatihan dan <br>
                        <span class="text-blue-light">Pengembangan SDM</span>
                    </h1>

                    <!-- Deskripsi Singkat Resmi -->
                    <p class="hero-desc">
                        Platform terintegrasi untuk mendukung pengelolaan pelatihan, pengembangan kompetensi, evaluasi, sertifikasi, serta perencanaan pengembangan sumber daya manusia PT SUCOFINDO.
                    </p>

                    <!-- Tombol Utama Masuk / Login -->
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <a href="{{ route('login') }}" class="btn-cta-main" id="btn-login-welcome">
                            <i class="bi bi-box-arrow-in-right fs-5"></i>
                            <span>Masuk / Login</span>
                            <i class="bi bi-arrow-right fs-5 arrow-move"></i>
                        </a>
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-cta-secondary">
                                <i class="bi bi-speedometer2 me-1"></i>
                                <span>Buka Dashboard</span>
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- Kolom Kanan: Panel Informasi Fitur Sistem (3 Kartu Konsisten) -->
                <div class="col-lg-6 col-xl-5">
                    <div class="feature-panel">
                        <!-- Kartu 1: Pelatihan & Sertifikasi (Aksen Cyan) -->
                        <div class="feature-card">
                            <div class="feature-icon-box icon-cyan">
                                <i class="bi bi-mortarboard-fill"></i>
                            </div>
                            <div class="feature-body">
                                <h6 class="feature-title">Pelatihan &amp; Sertifikasi</h6>
                                <p class="feature-desc">Katalog program pelatihan teknis, jadwal batch, presensi digital, serta sertifikasi resmi berstandar industri.</p>
                            </div>
                        </div>

                        <!-- Kartu 2: Pemetaan Kompetensi (Aksen Kuning) -->
                        <div class="feature-card">
                            <div class="feature-icon-box icon-yellow">
                                <i class="bi bi-award-fill"></i>
                            </div>
                            <div class="feature-body">
                                <h6 class="feature-title">Pemetaan Kompetensi</h6>
                                <p class="feature-desc">Analisis kesenjangan (gap) kompetensi, uji kelulusan, dan pemutakhiran standar kualifikasi karyawan.</p>
                            </div>
                        </div>

                        <!-- Kartu 3: Perencanaan Talenta SDM (Aksen Hijau) -->
                        <div class="feature-card">
                            <div class="feature-icon-box icon-green">
                                <i class="bi bi-graph-up-arrow"></i>
                            </div>
                            <div class="feature-body">
                                <h6 class="feature-title">Perencanaan Talenta SDM</h6>
                                <p class="feature-desc">Rencana pengembangan individu (IDP) untuk talenta PPT Proyek dan seluruh unit kerja nasional.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- 3. FOOTER (Tepat di Bagian Paling Bawah Layar) -->
    <footer class="welcome-footer">
        <div class="container">
            <p class="footer-text">
                &copy; 2026 PT SUCOFINDO (Persero). Hak Cipta Dilindungi Undang-Undang.
            </p>
        </div>
    </footer>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
