<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Platform Pelatihan dan Pengembangan SDM PT SUCOFINDO</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --scf-navy: #0A2540;
            --scf-navy-dark: #071727;
            --scf-blue: #0284c7;
            --scf-gold: #c69214;
            --scf-gold-light: #fef3c7;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #071727 0%, #0A2540 50%, #0f3964 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            position: relative;
            overflow-x: hidden;
        }

        /* Background glow decor */
        .decor-circle-1 {
            position: absolute;
            width: 450px;
            height: 450px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(14, 165, 233, 0.15) 0%, rgba(14, 165, 233, 0) 70%);
            top: -100px;
            right: -100px;
            pointer-events: none;
        }

        .decor-circle-2 {
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(198, 146, 20, 0.12) 0%, rgba(198, 146, 20, 0) 70%);
            bottom: -150px;
            left: -150px;
            pointer-events: none;
        }

        .login-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
            overflow: hidden;
            max-width: 960px;
            width: 100%;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .brand-col {
            background: linear-gradient(145deg, #0A2540 0%, #0d3459 100%);
            color: #ffffff;
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
        }

        .logo-box {
            background: #ffffff;
            padding: 8px 16px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .logo-box img {
            height: 48px;
            width: auto;
            max-width: 160px;
            object-fit: contain;
            display: block;
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--scf-navy) 0%, #163e69 100%);
            color: #ffffff;
            font-weight: 600;
            border-radius: 10px;
            padding: 0.75rem 1.25rem;
            border: none;
            transition: all 0.2s ease;
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, #071727 0%, var(--scf-navy) 100%);
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(10, 37, 64, 0.3);
            transform: translateY(-1px);
        }
    </style>
</head>
<body>

    <div class="decor-circle-1"></div>
    <div class="decor-circle-2"></div>

    <div class="login-card">
        <div class="row g-0">
            <!-- Brand Column -->
            <div class="col-lg-5 brand-col d-none d-lg-flex">
                <div>
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="logo-box">
                            <img src="{{ asset('images/sucofindo-logo.png') }}" alt="Logo PT SUCOFINDO">
                        </div>
                        <div>
                            <div class="h5 fw-bold text-white mb-0" style="letter-spacing: 0.8px;">PT SUCOFINDO</div>
                            <small class="text-white-50">Persero &bull; Human Capital Center</small>
                        </div>
                    </div>

                    <h3 class="fw-bold text-white mb-3" style="line-height: 1.35;">
                        Platform Pelatihan dan Pengembangan SDM
                    </h3>
                    <p class="text-white-50" style="font-size: 0.9rem; line-height: 1.6;">
                        Sistem manajemen terintegrasi untuk pengajuan pelatihan teknis, sertifikasi inspeksi, presensi, evaluasi kompetensi, dan rencana pengembangan talenta SDM Sucofindo.
                    </p>

                    <div class="mt-4 pt-2">
                        <div class="d-flex align-items-center gap-2 mb-2 text-white-50" style="font-size: 0.85rem;">
                            <i class="bi bi-shield-check text-warning fs-5"></i>
                            <span>Otorisasi Berjenjang (HC Wilayah &amp; Pusat)</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2 text-white-50" style="font-size: 0.85rem;">
                            <i class="bi bi-patch-check text-info fs-5"></i>
                            <span>Penerbitan Sertifikat &amp; Nomor Registrasi</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 text-white-50" style="font-size: 0.85rem;">
                            <i class="bi bi-graph-up-arrow text-success fs-5"></i>
                            <span>Individual Development Plan (IDP) PPT Proyek</span>
                        </div>
                    </div>
                </div>

                <div class="border-top border-white-10 pt-3 text-white-50" style="font-size: 0.78rem;">
                    &copy; {{ date('Y') }} PT SUCOFINDO. Hak Cipta Dilindungi Undang-Undang.
                </div>
            </div>

            <!-- Form Column -->
            <div class="col-lg-7 p-4 p-md-5 bg-white">
                <div class="d-lg-none d-flex align-items-center gap-3 mb-4">
                    <div class="logo-box" style="padding: 6px 12px;">
                        <img src="{{ asset('images/sucofindo-logo.png') }}" alt="Logo PT SUCOFINDO" style="height: 36px; object-fit: contain;">
                    </div>
                    <div>
                        <div class="fw-bold fs-6 text-dark">PT SUCOFINDO</div>
                        <div class="text-muted small">Pelatihan &amp; Pengembangan SDM</div>
                    </div>
                </div>

                <div class="mb-4">
                    <h3 class="fw-bold text-dark mb-1">Masuk ke Akun</h3>
                    <p class="text-muted small">Silakan masukkan kredensial akun Anda untuk mengakses sistem.</p>
                </div>

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 py-2 px-3 small rounded-3" role="alert">
                        <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('info'))
                    <div class="alert alert-info alert-dismissible fade show border-0 py-2 px-3 small rounded-3" role="alert">
                        <i class="bi bi-info-circle me-1"></i> {{ session('info') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Standard Login Form -->
                <form action="{{ route('login.attempt') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold text-secondary small">Alamat Email Perusahaan</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="nama@sucofindo.co.id" required autofocus>
                        </div>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold text-secondary small">Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="••••••••" required>
                        </div>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label text-muted small" for="remember">
                            Ingat saya
                        </label>
                    </div>

                    <button type="submit" class="btn btn-submit w-100 py-2">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                    </button>
                </form>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
