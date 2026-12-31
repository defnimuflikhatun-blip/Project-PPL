<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Platform Pelatihan & SDM') - PT SUCOFINDO</title>

    <!-- Google Fonts: Inter & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --scf-navy: #0A2540;
            --scf-navy-dark: #061729;
            --scf-navy-light: #16365c;
            --scf-blue: #0066cc;
            --scf-sky: #0ea5e9;
            --scf-sky-light: #e0f2fe;
            --scf-gold: #c69214;
            --scf-gold-light: #fef3c7;
            --scf-gold-dark: #92400e;
            --scf-bg: #f4f6f9;
            --scf-card-bg: #ffffff;
            --scf-border: #e2e8f0;
            --scf-text: #1e293b;
            --scf-text-muted: #64748b;
        }

        body {
            font-family: 'Inter', 'Plus Jakarta Sans', sans-serif;
            background-color: var(--scf-bg);
            color: var(--scf-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Sidebar Styling */
        #sidebar {
            width: 270px;
            min-height: 100vh;
            background: linear-gradient(180deg, var(--scf-navy) 0%, var(--scf-navy-dark) 100%);
            color: #ffffff;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            transition: all 0.3s ease;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.08);
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 1.4rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(0, 0, 0, 0.15);
        }

        .brand-badge {
            width: 44px;
            height: 44px;
            background: #ffffff;
            color: #0A2540;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            padding: 4px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .sidebar-section-title {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: rgba(255, 255, 255, 0.45);
            font-weight: 700;
            padding: 1rem 1.5rem 0.4rem;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0.5rem 0.8rem;
            margin: 0;
        }

        .sidebar-menu li {
            margin-bottom: 3px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.7rem 1rem;
            color: rgba(255, 255, 255, 0.78);
            text-decoration: none;
            border-radius: 10px;
            font-size: 0.88rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .sidebar-menu a i {
            font-size: 1.15rem;
            width: 22px;
            text-align: center;
            color: var(--scf-sky);
            transition: all 0.2s ease;
        }

        .sidebar-menu a:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.08);
            transform: translateX(3px);
        }

        .sidebar-menu a:hover i {
            color: #ffffff;
        }

        .sidebar-menu a.active {
            color: #ffffff;
            background: linear-gradient(90deg, rgba(14, 165, 233, 0.25) 0%, rgba(14, 165, 233, 0.1) 100%);
            border-left: 4px solid var(--scf-gold);
            font-weight: 600;
        }

        .sidebar-menu a.active i {
            color: var(--scf-gold);
        }

        /* Main Content Layout */
        #content-wrapper {
            margin-left: 270px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }

        /* Top Navbar */
        .top-navbar {
            height: 70px;
            background: #ffffff;
            border-bottom: 1px solid var(--scf-border);
            padding: 0 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
        }

        /* Role Badges */
        .badge-role-admin { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .badge-role-hc { background: #e0f2fe; color: #075985; border: 1px solid #bae6fd; }
        .badge-role-hc_pusat { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .badge-role-ppt_proyek { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }

        /* Card Styling */
        .scf-card {
            background: var(--scf-card-bg);
            border-radius: 14px;
            border: 1px solid var(--scf-border);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .scf-card-header {
            padding: 1.15rem 1.4rem;
            border-bottom: 1px solid var(--scf-border);
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* Stat Cards */
        .stat-card {
            border-radius: 14px;
            padding: 1.3rem 1.4rem;
            background: #ffffff;
            border: 1px solid var(--scf-border);
            display: flex;
            align-items: center;
            gap: 1.1rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            transition: all 0.25s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(10, 37, 64, 0.08);
            border-color: #cbd5e1;
        }

        .stat-icon {
            width: 54px;
            height: 54px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.55rem;
            flex-shrink: 0;
        }

        .stat-icon.primary { background: #e0f2fe; color: #0284c7; }
        .stat-icon.warning { background: #fef3c7; color: #d97706; }
        .stat-icon.success { background: #dcfce7; color: #16a34a; }
        .stat-icon.info { background: #e0e7ff; color: #4f46e5; }
        .stat-icon.danger { background: #fee2e2; color: #dc2626; }
        .stat-icon.gold { background: #fef9c3; color: #ca8a04; }

        /* Tables */
        .scf-table thead th {
            background-color: #f8fafc;
            color: #475569;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.85rem 1rem;
        }

        .scf-table tbody td {
            padding: 0.9rem 1rem;
            vertical-align: middle;
            font-size: 0.88rem;
            border-bottom: 1px solid #f1f5f9;
        }

        /* Buttons */
        .btn-scf-primary {
            background: linear-gradient(135deg, var(--scf-navy) 0%, var(--scf-navy-light) 100%);
            color: #ffffff;
            border: none;
            font-weight: 600;
            padding: 0.55rem 1.2rem;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .btn-scf-primary:hover {
            background: linear-gradient(135deg, var(--scf-navy-dark) 0%, var(--scf-navy) 100%);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(10, 37, 64, 0.25);
        }

        .btn-scf-gold {
            background: linear-gradient(135deg, var(--scf-gold) 0%, #d97706 100%);
            color: #ffffff;
            border: none;
            font-weight: 600;
            padding: 0.55rem 1.2rem;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .btn-scf-gold:hover {
            background: linear-gradient(135deg, #b45309 0%, var(--scf-gold) 100%);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(198, 146, 20, 0.35);
        }

        /* Footer */
        footer {
            margin-top: auto;
            background: #ffffff;
            border-top: 1px solid var(--scf-border);
            padding: 1.1rem 1.75rem;
            font-size: 0.82rem;
            color: var(--scf-text-muted);
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            #sidebar {
                left: -270px;
            }
            #sidebar.show {
                left: 0;
            }
            #content-wrapper {
                margin-left: 0;
            }
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Sidebar -->
    <aside id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-badge bg-white p-1 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.2); background-color: #ffffff;">
                <img src="{{ asset('images/sucofindo-logo.png') }}" alt="SUCOFINDO" style="width: 100%; height: 100%; object-fit: contain;">
            </div>
            <div>
                <div class="fw-bold fs-6 text-white text-uppercase" style="letter-spacing: 0.5px;">SUCOFINDO</div>
                <div class="text-white-50" style="font-size: 0.72rem;">Training &amp; SDM Platform</div>
            </div>
        </div>

        @php
            $currentUser = auth()->user();
            $roleSlug = $currentUser->role?->slug ?? 'user';
        @endphp

        <!-- Main Navigation -->
        <ul class="sidebar-menu mt-2">
            <li>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            {{-- ========================================================================= --}}
            {{-- 1. ROLE: PTT PROYEK                                                      --}}
            {{-- ========================================================================= --}}
            @if($roleSlug === 'ppt_proyek')
                <div class="sidebar-section-title">Menu Pelatihan</div>
                <li>
                    <a href="{{ route('pelatihan.katalog') }}" class="{{ request()->routeIs('pelatihan.katalog') || request()->routeIs('pelatihan.detail') ? 'active' : '' }}">
                        <i class="bi bi-journal-text"></i>
                        <span>Katalog Pelatihan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('pelatihan.pengajuan.create') }}" class="{{ request()->routeIs('pelatihan.pengajuan.create') ? 'active' : '' }}">
                        <i class="bi bi-send-plus"></i>
                        <span>Ajukan Pelatihan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('pelatihan.pengajuan.index') }}" class="{{ request()->routeIs('pelatihan.pengajuan.index') ? 'active' : '' }}">
                        <i class="bi bi-hourglass-split"></i>
                        <span>Status &amp; Jadwal</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('pelatihan.peserta.index') }}" class="{{ request()->routeIs('pelatihan.peserta.*') ? 'active' : '' }}">
                        <i class="bi bi-clock-history"></i>
                        <span>Riwayat Pelatihan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('pelatihan.hasil.index') }}" class="{{ request()->routeIs('pelatihan.hasil.*') || request()->routeIs('pelatihan.sertifikat.*') ? 'active' : '' }}">
                        <i class="bi bi-star-half"></i>
                        <span>Evaluasi &amp; Sertifikat</span>
                    </a>
                </li>

                <div class="sidebar-section-title">Pengembangan SDM</div>
                <li>
                    <a href="{{ route('sdm.kompetensi.index') }}" class="{{ request()->routeIs('sdm.kompetensi.*') ? 'active' : '' }}">
                        <i class="bi bi-person-badge"></i>
                        <span>Kompetensi</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('sdm.analisis.index') }}" class="{{ request()->routeIs('sdm.analisis.*') ? 'active' : '' }}">
                        <i class="bi bi-diagram-3"></i>
                        <span>Kebutuhan &amp; Rekomendasi</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('sdm.rencana.index') }}" class="{{ request()->routeIs('sdm.rencana.*') ? 'active' : '' }}">
                        <i class="bi bi-graph-up-arrow"></i>
                        <span>Progres IDP Saya</span>
                    </a>
                </li>

            {{-- ========================================================================= --}}
            {{-- 2. ROLE: HC / HR (PENGELOLA OPERASIONAL)                                  --}}
            {{-- ========================================================================= --}}
            @elseif($roleSlug === 'hc')
                <div class="sidebar-section-title">Operasional Pelatihan</div>
                <li>
                    <a href="{{ route('pelatihan.katalog') }}" class="{{ request()->routeIs('pelatihan.katalog') || request()->routeIs('pelatihan.detail') ? 'active' : '' }}">
                        <i class="bi bi-journal-bookmark"></i>
                        <span>Kelola Data Pelatihan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('pelatihan.persetujuan.index') }}" class="{{ request()->routeIs('pelatihan.persetujuan.*') ? 'active' : '' }}">
                        <i class="bi bi-shield-check"></i>
                        <span>Verifikasi Pengajuan</span>
                        @php
                            $hcPending = \App\Models\PengajuanPelatihan::where('status', 'diajukan')->count();
                        @endphp
                        @if($hcPending > 0)
                            <span class="badge bg-danger ms-auto rounded-pill" style="font-size: 0.7rem;">{{ $hcPending }}</span>
                        @endif
                    </a>
                </li>
                <li>
                    <a href="{{ route('pelatihan.peserta.index') }}" class="{{ request()->routeIs('pelatihan.peserta.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i>
                        <span>Peserta &amp; Jadwal</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('pelatihan.presensi.index') }}" class="{{ request()->routeIs('pelatihan.presensi.*') ? 'active' : '' }}">
                        <i class="bi bi-qr-code-scan"></i>
                        <span>Presensi Pelatihan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('pelatihan.hasil.index') }}" class="{{ request()->routeIs('pelatihan.hasil.*') || request()->routeIs('pelatihan.sertifikat.*') ? 'active' : '' }}">
                        <i class="bi bi-award"></i>
                        <span>Evaluasi &amp; Sertifikat</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.laporan') }}" class="{{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-bar-graph"></i>
                        <span>Laporan Pelatihan</span>
                    </a>
                </li>

                <div class="sidebar-section-title">Pengembangan SDM</div>
                <li>
                    <a href="{{ route('sdm.ppt.index') }}" class="{{ request()->routeIs('sdm.ppt.*') ? 'active' : '' }}">
                        <i class="bi bi-person-lines-fill"></i>
                        <span>Data Personil &amp; SDM</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('sdm.kompetensi.index') }}" class="{{ request()->routeIs('sdm.kompetensi.*') ? 'active' : '' }}">
                        <i class="bi bi-ui-checks"></i>
                        <span>Kelola &amp; Nilai Kompetensi</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('sdm.analisis.index') }}" class="{{ request()->routeIs('sdm.analisis.*') ? 'active' : '' }}">
                        <i class="bi bi-diagram-3"></i>
                        <span>Kebutuhan &amp; Rekomendasi</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('sdm.rencana.index') }}" class="{{ request()->routeIs('sdm.rencana.*') ? 'active' : '' }}">
                        <i class="bi bi-bullseye"></i>
                        <span>Rencana Pengembangan (IDP)</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('sdm.monitoring.index') }}" class="{{ request()->routeIs('sdm.monitoring.*') ? 'active' : '' }}">
                        <i class="bi bi-speedometer"></i>
                        <span>Monitoring Perkembangan</span>
                    </a>
                </li>

            {{-- ========================================================================= --}}
            {{-- 3. ROLE: HC PUSAT (KEPUTUSAN AKHIR & PEMANTAU NASIONAL)                   --}}
            {{-- ========================================================================= --}}
            @elseif($roleSlug === 'hc_pusat')
                <div class="sidebar-section-title">Persetujuan &amp; Kuota</div>
                <li>
                    <a href="{{ route('pelatihan.persetujuan.index') }}" class="{{ request()->routeIs('pelatihan.persetujuan.*') ? 'active' : '' }}">
                        <i class="bi bi-check2-circle"></i>
                        <span>Persetujuan Akhir</span>
                        @php
                            $pusatPending = \App\Models\PengajuanPelatihan::where('status', 'diverifikasi_hc')->count();
                        @endphp
                        @if($pusatPending > 0)
                            <span class="badge bg-warning text-dark ms-auto rounded-pill" style="font-size: 0.7rem;">{{ $pusatPending }}</span>
                        @endif
                    </a>
                </li>
                <li>
                    <a href="{{ route('pelatihan.jadwal.index') }}" class="{{ request()->routeIs('pelatihan.jadwal.*') ? 'active' : '' }}">
                        <i class="bi bi-calendar-event"></i>
                        <span>Peserta &amp; Jadwal Unit</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('pelatihan.katalog') }}" class="{{ request()->routeIs('pelatihan.katalog') || request()->routeIs('pelatihan.detail') ? 'active' : '' }}">
                        <i class="bi bi-book"></i>
                        <span>Katalog Pelatihan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.laporan') }}" class="{{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-bar-graph"></i>
                        <span>Laporan Pelatihan</span>
                    </a>
                </li>

                <div class="sidebar-section-title">Pengembangan SDM Unit</div>
                <li>
                    <a href="{{ route('sdm.kompetensi.index') }}" class="{{ request()->routeIs('sdm.kompetensi.*') ? 'active' : '' }}">
                        <i class="bi bi-award"></i>
                        <span>Hasil Penilaian Kompetensi</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('sdm.analisis.index') }}" class="{{ request()->routeIs('sdm.analisis.*') ? 'active' : '' }}">
                        <i class="bi bi-diagram-3"></i>
                        <span>Kebutuhan Pengembangan</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('sdm.monitoring.index') }}" class="{{ request()->routeIs('sdm.monitoring.*') ? 'active' : '' }}">
                        <i class="bi bi-graph-up-arrow"></i>
                        <span>Perkembangan SDM Seluruh Unit</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('sdm.ppt.index') }}" class="{{ request()->routeIs('sdm.ppt.*') ? 'active' : '' }}">
                        <i class="bi bi-buildings"></i>
                        <span>Laporan SDM Lintas Unit</span>
                    </a>
                </li>

            {{-- ========================================================================= --}}
            {{-- 4. ROLE: ADMIN (PENGELOLA SISTEM SAJA)                                    --}}
            {{-- ========================================================================= --}}
            @elseif($roleSlug === 'admin')
                <div class="sidebar-section-title">Manajemen Akun &amp; Akses</div>
                <li>
                    <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                        <i class="bi bi-person-gear"></i>
                        <span>Kelola Akun Pengguna</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.roles') }}" class="{{ request()->routeIs('admin.roles*') ? 'active' : '' }}">
                        <i class="bi bi-shield-lock"></i>
                        <span>Role &amp; Hak Akses</span>
                    </a>
                </li>

                <div class="sidebar-section-title">Data Master &amp; Referensi</div>
                <li>
                    <a href="{{ route('admin.master-data') }}" class="{{ request()->routeIs('admin.master-data*') ? 'active' : '' }}">
                        <i class="bi bi-database-gear"></i>
                        <span>Data Master &amp; Kategori</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('sdm.kompetensi.index') }}" class="{{ request()->routeIs('sdm.kompetensi.*') ? 'active' : '' }}">
                        <i class="bi bi-award"></i>
                        <span>Data Standar Kompetensi</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('pelatihan.katalog') }}" class="{{ request()->routeIs('pelatihan.katalog') || request()->routeIs('pelatihan.detail') ? 'active' : '' }}">
                        <i class="bi bi-book"></i>
                        <span>Katalog Pelatihan</span>
                    </a>
                </li>

                <div class="sidebar-section-title">Konfigurasi Sistem</div>
                <li>
                    <a href="{{ route('admin.pengaturan') }}" class="{{ request()->routeIs('admin.pengaturan*') ? 'active' : '' }}">
                        <i class="bi bi-sliders"></i>
                        <span>Konfigurasi Sistem</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.laporan') }}" class="{{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-bar-graph"></i>
                        <span>Laporan Pelatihan</span>
                    </a>
                </li>
            @endif
        </ul>

        <div style="height: 40px;"></div>
    </aside>

    <!-- Main Content Wrapper -->
    <div id="content-wrapper">
        <!-- Top Navbar -->
        <header class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-light d-lg-none" type="button" onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div class="d-flex align-items-center gap-2 text-muted" style="font-size: 0.85rem;">
                    <img src="{{ asset('images/sucofindo-logo.png') }}" alt="Logo SUCOFINDO" style="height: 24px; max-width: 75px; object-fit: contain;">
                    <span class="fw-semibold text-dark d-none d-sm-inline">PT SUCOFINDO</span>
                    <span class="mx-1 d-none d-md-inline">•</span>
                    <span class="text-dark fw-medium d-none d-md-inline">@yield('page_title', 'Dashboard')</span>
                </div>
            </div>

            <!-- User Menu -->
            <div class="d-flex align-items-center gap-3">
                <!-- User Profile -->
                <div class="dropdown">
                    <button class="btn btn-link text-decoration-none text-dark p-0 d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px; font-size: 0.95rem;">
                            {{ strtoupper(substr($currentUser->name, 0, 1)) }}
                        </div>
                        <div class="d-none d-sm-block text-start">
                            <div class="fw-semibold lh-1" style="font-size: 0.88rem;">{{ $currentUser->name }}</div>
                            <span class="badge badge-role-{{ $roleSlug }} rounded-pill px-2 py-0 mt-1" style="font-size: 0.68rem;">
                                {{ $currentUser->role?->name ?? 'User' }}
                            </span>
                        </div>
                        <i class="bi bi-chevron-down text-muted" style="font-size: 0.75rem;"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 py-2" style="font-size: 0.85rem; min-width: 200px;">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-bold">{{ $currentUser->name }}</div>
                            <div class="text-muted" style="font-size: 0.78rem;">{{ $currentUser->email }}</div>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger py-2 mt-1">
                                    <i class="bi bi-box-arrow-right me-2"></i> Keluar (Logout)
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Flash Messages -->
        <div class="container-fluid px-4 pt-3">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm d-flex align-items-center gap-2 rounded-3" role="alert">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm d-flex align-items-center gap-2 rounded-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm d-flex align-items-center gap-2 rounded-3" role="alert">
                    <i class="bi bi-info-circle-fill fs-5"></i>
                    <div>{{ session('info') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>

        <!-- Main Body Content -->
        <main class="container-fluid px-4 py-3">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer>
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                <div>
                    <strong>PT SUCOFINDO (Persero)</strong> &copy; {{ date('Y') }} — Platform Pelatihan & Pengembangan SDM Terpadu.
                </div>
                <div class="text-muted" style="font-size: 0.78rem;">
                    Versi 1.0.0 &bull; Human Capital Division
                </div>
            </div>
        </footer>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
