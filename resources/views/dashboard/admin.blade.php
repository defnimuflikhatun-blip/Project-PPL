{{-- DASHBOARD ADMINISTRATOR SISTEM (PENGELOLAAN TEKNIS & AKSES) --}}

<!-- 1. KARTU STATISTIK ADMINISTRASI SISTEM & DATA MASTER -->
<div class="row g-3 mb-4">
    <!-- 1. Akun Pengguna -->
    <div class="col-xl-4 col-md-6">
        <div class="stat-card">
            <div class="stat-icon danger">
                <i class="bi bi-people-fill"></i>
            </div>
            <div>
                <div class="text-muted fw-semibold" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Akun Pengguna</div>
                <div class="fs-4 fw-bold text-dark">{{ $totalUsers }}</div>
                <small class="text-danger fw-medium"><i class="bi bi-shield-check me-1"></i> Terotentikasi di sistem</small>
            </div>
        </div>
    </div>

    <!-- 2. Data Master Sistem -->
    <div class="col-xl-4 col-md-6">
        <div class="stat-card">
            <div class="stat-icon" style="background: #f1f5f9; color: #334155;">
                <i class="bi bi-database-fill-gear"></i>
            </div>
            <div>
                <div class="text-muted fw-semibold" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Total Data Master</div>
                <div class="fs-4 fw-bold text-dark">{{ $totalMasterData }}</div>
                <small class="text-secondary fw-medium"><i class="bi bi-check-circle-fill text-success me-1"></i> 5 Entitas Master Terdata</small>
            </div>
        </div>
    </div>

    <!-- 3. Kategori Pelatihan -->
    <div class="col-xl-4 col-md-6">
        <div class="stat-card">
            <div class="stat-icon info">
                <i class="bi bi-tags-fill"></i>
            </div>
            <div>
                <div class="text-muted fw-semibold" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Kategori Pelatihan</div>
                <div class="fs-4 fw-bold text-dark">{{ $totalKategori }}</div>
                <small class="text-info fw-medium"><i class="bi bi-collection me-1"></i> Klasifikasi program diklat</small>
            </div>
        </div>
    </div>

    <!-- 4. Standar Kompetensi -->
    <div class="col-xl-4 col-md-6">
        <div class="stat-card">
            <div class="stat-icon warning">
                <i class="bi bi-award-fill"></i>
            </div>
            <div>
                <div class="text-muted fw-semibold" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Standar Kompetensi</div>
                <div class="fs-4 fw-bold text-dark">{{ $totalKompetensi }}</div>
                <small class="text-warning fw-semibold"><i class="bi bi-diagram-3 me-1"></i> Kamus kompetensi jabatan</small>
            </div>
        </div>
    </div>

    <!-- 5. Program Pelatihan -->
    <div class="col-xl-4 col-md-6">
        <div class="stat-card">
            <div class="stat-icon primary">
                <i class="bi bi-journal-bookmark-fill"></i>
            </div>
            <div>
                <div class="text-muted fw-semibold" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Program Pelatihan</div>
                <div class="fs-4 fw-bold text-dark">{{ $totalPelatihan }}</div>
                <small class="text-primary fw-medium"><i class="bi bi-layers me-1"></i> {{ $totalPelatihanAktif }} Aktif di Katalog</small>
            </div>
        </div>
    </div>

    <!-- 6. Total Data Personil / Karyawan -->
    <div class="col-xl-4 col-md-6">
        <div class="stat-card">
            <div class="stat-icon success">
                <i class="bi bi-person-badge-fill"></i>
            </div>
            <div>
                <div class="text-muted fw-semibold" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Data Personil / Karyawan</div>
                <div class="fs-4 fw-bold text-dark">{{ $totalKaryawan }}</div>
                <small class="text-success fw-medium"><i class="bi bi-check2 me-1"></i> {{ $totalKaryawanAktif }} Status Aktif</small>
            </div>
        </div>
    </div>
</div>

<!-- 2. DISTRIBUSI PENGGUNA BERDASARKAN ROLE & SYSTEM HEALTH STATUS -->
<div class="row g-4 mb-4">
    <!-- Distribusi Role Pengguna -->
    <div class="col-lg-6">
        <div class="scf-card h-100">
            <div class="scf-card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-pie-chart-fill text-danger me-2"></i>Distribusi Pengguna Berdasarkan Role
                    </h5>
                    <small class="text-muted">Komposisi hak akses pengguna terdaftar</small>
                </div>
                <a href="{{ route('admin.roles') }}" class="btn btn-sm btn-outline-primary">Kelola Role</a>
            </div>
            <div class="p-3">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <div style="height: 200px; position: relative;">
                            <canvas id="chartRoleDistribusi"></canvas>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="list-group list-group-flush" style="font-size: 0.85rem;">
                            @foreach($roleList as $role)
                                <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                                    <span>
                                        <i class="bi bi-dot fs-4 align-middle text-primary"></i>
                                        <strong>{{ $role->name }}</strong>
                                    </span>
                                    <span class="badge bg-light text-dark border">{{ $role->users_count }} Akun</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Data Utama Sistem (System Health) -->
    <div class="col-lg-6">
        <div class="scf-card h-100">
            <div class="scf-card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-hdd-network-fill text-primary me-2"></i>Status Data Utama Sistem
                    </h5>
                    <small class="text-muted">Kesehatan layanan &amp; ringkasan data master</small>
                </div>
                <span class="badge bg-success-subtle text-success border border-success-subtle">
                    <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i> Optimal
                </span>
            </div>
            <div class="p-3">
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <div class="p-2 border rounded bg-light">
                            <small class="text-muted d-block" style="font-size: 0.72rem;">Basis Data (MySQL)</small>
                            <span class="fw-bold text-success" style="font-size: 0.88rem;"><i class="bi bi-check-circle me-1"></i>Terhubung (3306)</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 border rounded bg-light">
                            <small class="text-muted d-block" style="font-size: 0.72rem;">Environment PHP / Laravel</small>
                            <span class="fw-bold text-dark" style="font-size: 0.88rem;">PHP {{ PHP_VERSION }} &bull; v{{ app()->version() }}</span>
                        </div>
                    </div>
                </div>

                <h6 class="fw-bold text-dark mb-2" style="font-size: 0.85rem;">Data Master Terdaftar:</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-0" style="font-size: 0.82rem;">
                        <thead class="table-light">
                            <tr>
                                <th>Entitas Master</th>
                                <th class="text-center">Total Record</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Kategori Pelatihan</td>
                                <td class="text-center fw-bold">{{ $masterDataCounts['kategori'] }}</td>
                                <td class="text-center"><span class="badge bg-success">Sinkron</span></td>
                            </tr>
                            <tr>
                                <td>Jenis / Metode Pelatihan</td>
                                <td class="text-center fw-bold">{{ $masterDataCounts['jenis'] }}</td>
                                <td class="text-center"><span class="badge bg-success">Sinkron</span></td>
                            </tr>
                            <tr>
                                <td>Instruktur &amp; Lembaga Diklat</td>
                                <td class="text-center fw-bold">{{ $masterDataCounts['instruktur'] }}</td>
                                <td class="text-center"><span class="badge bg-success">Sinkron</span></td>
                            </tr>
                            <tr>
                                <td>Lokasi &amp; Fasilitas Pelatihan</td>
                                <td class="text-center fw-bold">{{ $masterDataCounts['lokasi'] }}</td>
                                <td class="text-center"><span class="badge bg-success">Sinkron</span></td>
                            </tr>
                            <tr>
                                <td>Standar Kompetensi Jabatan</td>
                                <td class="text-center fw-bold">{{ $masterDataCounts['kompetensi'] }}</td>
                                <td class="text-center"><span class="badge bg-success">Sinkron</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 3. LOG AKTIVITAS TERBARU & AKSES CEPAT -->
<div class="row g-4 mb-4">
    <!-- Log Aktivitas & Audit Trail -->
    <div class="col-lg-7">
        <div class="scf-card h-100">
            <div class="scf-card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-clock-history text-secondary me-2"></i>Ringkasan Aktivitas Sistem Terbaru
                    </h5>
                    <small class="text-muted">Jejak audit persetujuan dan transaksi data di sistem</small>
                </div>
                <a href="{{ route('admin.laporan') }}" class="btn btn-sm btn-outline-secondary">Log Audit</a>
            </div>
            <div class="p-3">
                <div class="list-group list-group-flush">
                    @forelse($persetujuanLogs as $log)
                        <div class="list-group-item px-0 py-2 border-bottom">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle me-1" style="font-size: 0.7rem;">
                                        {{ $log->tahap === 'verifikasi_hc' ? 'Verifikasi HC' : 'Approval Pusat' }}
                                    </span>
                                    <strong class="text-dark" style="font-size: 0.85rem;">{{ $log->user?->name ?? 'Sistem' }}</strong>
                                    <span class="text-muted" style="font-size: 0.82rem;">telah {{ $log->aksi }} pengajuan</span>
                                </div>
                                <small class="text-muted" style="font-size: 0.72rem;">{{ \Carbon\Carbon::parse($log->created_at)->diffForHumans() }}</small>
                            </div>
                            <div class="mt-1 text-muted" style="font-size: 0.78rem;">
                                Peserta: <strong class="text-dark">{{ $log->pengajuanPelatihan?->karyawan?->nama }}</strong> &bull;
                                Pelatihan: {{ $log->pengajuanPelatihan?->jadwalPelatihan?->pelatihan?->nama }}
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-3 text-muted" style="font-size: 0.82rem;">Belum ada aktivitas persetujuan tercatat.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Akses Cepat Pengelolaan Sistem -->
    <div class="col-lg-5">
        <div class="scf-card h-100">
            <div class="scf-card-header">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-lightning-charge-fill text-warning me-2"></i>Akses Cepat Pengelolaan
                    </h5>
                    <small class="text-muted">Pintasan menu administrasi dan master data</small>
                </div>
            </div>
            <div class="p-3">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.users') }}" class="btn btn-outline-primary d-flex align-items-center justify-content-between p-2 text-start">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-person-gear fs-4 text-primary"></i>
                            <div>
                                <div class="fw-bold text-dark" style="font-size: 0.88rem;">Kelola Akun Pengguna</div>
                                <small class="text-muted">Buat user baru, reset password, dan assign role</small>
                            </div>
                        </div>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </a>

                    <a href="{{ route('admin.roles') }}" class="btn btn-outline-danger d-flex align-items-center justify-content-between p-2 text-start">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-shield-lock fs-4 text-danger"></i>
                            <div>
                                <div class="fw-bold text-dark" style="font-size: 0.88rem;">Kelola Role &amp; Hak Akses</div>
                                <small class="text-muted">Pengaturan hak otorisasi dan permission modul</small>
                            </div>
                        </div>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </a>

                    <a href="{{ route('admin.master-data') }}" class="btn btn-outline-success d-flex align-items-center justify-content-between p-2 text-start">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-database-gear fs-4 text-success"></i>
                            <div>
                                <div class="fw-bold text-dark" style="font-size: 0.88rem;">Kelola Data Master</div>
                                <small class="text-muted">Kategori, jenis pelatihan, instruktur, dan lokasi</small>
                            </div>
                        </div>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </a>

                    <a href="{{ route('admin.laporan') }}" class="btn btn-outline-secondary d-flex align-items-center justify-content-between p-2 text-start">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-file-earmark-bar-graph fs-4 text-secondary"></i>
                            <div>
                                <div class="fw-bold text-dark" style="font-size: 0.88rem;">Laporan &amp; Audit Sistem</div>
                                <small class="text-muted">Rekapitulasi log aktivitas dan ekspor data</small>
                            </div>
                        </div>
                        <i class="bi bi-chevron-right text-muted"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
