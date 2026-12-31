{{-- DASHBOARD HC / HR (OPERASIONAL & PENGELOLA SDM) --}}

<!-- STATISTIK KARTU OPERASIONAL HC -->
<div class="row g-3 mb-4">
    <!-- 1. Pengajuan Perlu Diverifikasi -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon warning">
                <i class="bi bi-shield-exclamation"></i>
            </div>
            <div>
                <div class="text-muted fw-semibold" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Perlu Diverifikasi</div>
                <div class="fs-4 fw-bold text-dark">{{ $menungguVerifikasiHcCount }}</div>
                <small class="text-warning fw-semibold"><i class="bi bi-clock-history me-1"></i> Dari total {{ $totalPengajuan }} pengajuan</small>
            </div>
        </div>
    </div>

    <!-- 2. Peserta Terdaftar -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon info">
                <i class="bi bi-people-fill"></i>
            </div>
            <div>
                <div class="text-muted fw-semibold" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Peserta Terdaftar</div>
                <div class="fs-4 fw-bold text-dark">{{ $totalPeserta }}</div>
                <small class="text-info fw-medium"><i class="bi bi-person-check me-1"></i> Terdaftar di kelas pelatihan</small>
            </div>
        </div>
    </div>

    <!-- 3. Jadwal Pelatihan -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon primary">
                <i class="bi bi-calendar-event-fill"></i>
            </div>
            <div>
                <div class="text-muted fw-semibold" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Jadwal Pelatihan</div>
                <div class="fs-4 fw-bold text-dark">{{ $totalJadwal }}</div>
                <small class="text-primary fw-medium"><i class="bi bi-calendar2-week me-1"></i> {{ $pelatihanTerjadwalCount }} Mendatang / Terjadwal</small>
            </div>
        </div>
    </div>

    <!-- 4. Pelaksanaan Pelatihan -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon success">
                <i class="bi bi-play-circle-fill"></i>
            </div>
            <div>
                <div class="text-muted fw-semibold" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Pelaksanaan Kelas</div>
                <div class="fs-4 fw-bold text-dark">{{ $pelatihanBerjalanCount }}</div>
                <small class="text-success fw-medium"><i class="bi bi-check2-all me-1"></i> {{ $pelatihanSelesaiCount }} Kelas Telah Selesai</small>
            </div>
        </div>
    </div>
</div>

<!-- GRAFIK & ANALITIK HC -->
<div class="row g-4 mb-4">
    <!-- Grafik 1: Tren Peserta Pelatihan per Bulan -->
    <div class="col-lg-8">
        <div class="scf-card h-100">
            <div class="scf-card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-bar-chart-line-fill text-primary me-2"></i>Tren Peserta Pelatihan per Bulan
                    </h5>
                    <small class="text-muted">Jumlah peserta terdaftar dalam 6 bulan terakhir</small>
                </div>
                <span class="badge bg-light text-dark border">Agregasi Database Real-Time</span>
            </div>
            <div class="p-3">
                <div style="height: 280px; position: relative;">
                    <canvas id="chartPesertaBulanan"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik 2: Perbandingan Status Pelatihan & Pengajuan -->
    <div class="col-lg-4">
        <div class="scf-card h-100">
            <div class="scf-card-header">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-pie-chart-fill text-warning me-2"></i>Status Pelatihan
                    </h5>
                    <small class="text-muted">Perbandingan status kelas pelatihan</small>
                </div>
            </div>
            <div class="p-3 d-flex flex-column align-items-center justify-content-center">
                <div style="height: 220px; width: 100%; position: relative;">
                    <canvas id="chartStatusPelatihan"></canvas>
                </div>
                <div class="mt-3 w-100 d-flex justify-content-around text-center border-top pt-2" style="font-size: 0.8rem;">
                    <div>
                        <span class="text-muted d-block">Berjalan</span>
                        <strong class="text-warning">{{ $pelatihanBerjalanCount }}</strong>
                    </div>
                    <div>
                        <span class="text-muted d-block">Selesai</span>
                        <strong class="text-success">{{ $pelatihanSelesaiCount }}</strong>
                    </div>
                    <div>
                        <span class="text-muted d-block">Mendatang</span>
                        <strong class="text-primary">{{ $chartPelatihanStatusCounts[2] ?? 0 }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- BARIS KEDUA: TABEL VERIFIKASI & KOMPETENSI GAP -->
<div class="row g-4 mb-4">
    <!-- Kolom Kiri: Tabel Pengajuan Terbaru dengan Aksi Cepat HC -->
    <div class="col-lg-7">
        <div class="scf-card h-100">
            <div class="scf-card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-shield-check text-primary me-2"></i>Pengajuan Terbaru &amp; Verifikasi HC
                    </h5>
                    <small class="text-muted">Kelola pengajuan personil yang memerlukan tindak lanjut</small>
                </div>
                <a href="{{ route('pelatihan.persetujuan.index') }}" class="btn btn-sm btn-outline-primary">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table scf-table mb-0">
                    <thead>
                        <tr>
                            <th>Karyawan</th>
                            <th>Pelatihan &amp; Jadwal</th>
                            <th>Status</th>
                            <th class="text-center">Aksi HC</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengajuanTerbaru as $pengajuan)
                            <tr>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $pengajuan->karyawan?->nama ?? '-' }}</div>
                                    <small class="text-muted">{{ $pengajuan->karyawan?->unit_kerja ?? '-' }}</small>
                                </td>
                                <td>
                                    <div class="fw-medium text-dark">{{ $pengajuan->jadwalPelatihan?->pelatihan?->nama ?? '-' }}</div>
                                    <small class="text-muted">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        {{ $pengajuan->jadwalPelatihan?->mulai_pada ? \Carbon\Carbon::parse($pengajuan->jadwalPelatihan->mulai_pada)->translatedFormat('d M Y') : '-' }}
                                    </small>
                                </td>
                                <td>
                                    @if($pengajuan->status === 'diajukan')
                                        <span class="badge bg-warning text-dark"><i class="bi bi-hourglass me-1"></i>Menunggu Verifikasi</span>
                                    @elseif($pengajuan->status === 'diverifikasi_hc')
                                        <span class="badge bg-info text-dark"><i class="bi bi-check me-1"></i>Diverifikasi (Tahap 2)</span>
                                    @elseif($pengajuan->status === 'disetujui_pusat')
                                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Disetujui</span>
                                    @elseif(in_array($pengajuan->status, ['ditolak_hc', 'ditolak_pusat']))
                                        <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Ditolak</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $pengajuan->status }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        @if($pengajuan->status === 'diajukan')
                                            <!-- Tombol Cepat Verifikasi -->
                                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalApproveHc{{ $pengajuan->id }}" title="Verifikasi & Setujui">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalRejectHc{{ $pengajuan->id }}" title="Tolak">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        @else
                                            <a href="{{ route('pelatihan.persetujuan.index') }}" class="btn btn-outline-secondary" title="Detail Pengajuan">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        @endif
                                    </div>

                                    @if($pengajuan->status === 'diajukan')
                                        <!-- Modal Approve HC -->
                                        <div class="modal fade" id="modalApproveHc{{ $pengajuan->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered text-start">
                                                <div class="modal-content">
                                                    <form action="{{ route('pelatihan.persetujuan.proses', $pengajuan->id) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="aksi" value="setuju">
                                                        <div class="modal-header">
                                                            <h6 class="modal-title fw-bold text-success"><i class="bi bi-shield-check me-2"></i>Verifikasi Pengajuan Pelatihan</h6>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p class="mb-2">Verifikasi dan rekomendasikan pengajuan ini ke <strong>HC Pusat</strong>?</p>
                                                            <div class="p-2 rounded bg-light border mb-3" style="font-size: 0.85rem;">
                                                                <div><strong>Peserta:</strong> {{ $pengajuan->karyawan?->nama }}</div>
                                                                <div><strong>Pelatihan:</strong> {{ $pengajuan->jadwalPelatihan?->pelatihan?->nama }}</div>
                                                            </div>
                                                            <div class="mb-2">
                                                                <label class="form-label small fw-semibold">Catatan Verifikasi HC Wilayah:</label>
                                                                <textarea name="catatan" class="form-control form-control-sm" rows="3" placeholder="Contoh: Persyaratan administratif lengkap dan sesuai matriks kompetensi."></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-sm btn-success fw-semibold">Konfirmasi &amp; Verifikasi</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Modal Reject HC -->
                                        <div class="modal fade" id="modalRejectHc{{ $pengajuan->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered text-start">
                                                <div class="modal-content">
                                                    <form action="{{ route('pelatihan.persetujuan.proses', $pengajuan->id) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="aksi" value="tolak">
                                                        <div class="modal-header">
                                                            <h6 class="modal-title fw-bold text-danger"><i class="bi bi-shield-x me-2"></i>Tolak Pengajuan Pelatihan</h6>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p class="mb-2">Apakah Anda yakin ingin menolak pengajuan ini?</p>
                                                            <div class="mb-2">
                                                                <label class="form-label small fw-semibold">Alasan Penolakan (Wajib):</label>
                                                                <textarea name="catatan" class="form-control form-control-sm" rows="3" required placeholder="Sebutkan alasan penolakan..."></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-sm btn-danger fw-semibold">Tolak Pengajuan</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada pengajuan pelatihan terbaru.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Kesenjangan Kompetensi & Statistik Perkembangan -->
    <div class="col-lg-5">
        <!-- 1. Kompetensi yang Perlu Dikembangkan (TNA Gap) -->
        <div class="scf-card mb-4">
            <div class="scf-card-header d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-diagram-3-fill text-danger me-2"></i>Kesenjangan Kompetensi Karyawan
                    </h6>
                    <small class="text-muted">Kebutuhan pelatihan prioritas tinggi &amp; sedang</small>
                </div>
                <a href="{{ route('sdm.analisis.index') }}" class="btn btn-sm btn-link p-0 text-primary text-decoration-none">Analisis &raquo;</a>
            </div>
            <div class="p-3">
                <div class="d-flex flex-column gap-2">
                    @forelse($kompetensiPerluDikembangkan as $tna)
                        <div class="p-2 border rounded-3 bg-light">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-semibold text-dark" style="font-size: 0.82rem;">{{ $tna->karyawan?->nama }}</span>
                                @if($tna->prioritas === 'tinggi')
                                    <span class="badge bg-danger">Prioritas Tinggi</span>
                                @else
                                    <span class="badge bg-warning text-dark">Prioritas Sedang</span>
                                @endif
                            </div>
                            <div class="text-primary mt-1 fw-medium" style="font-size: 0.78rem;">
                                <i class="bi bi-award me-1"></i>{{ $tna->kompetensi?->nama }}
                            </div>
                            <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">
                                {{ Str::limit($tna->kesenjangan, 85) }}
                            </small>
                        </div>
                    @empty
                        <div class="text-center py-2 text-muted" style="font-size: 0.82rem;">Tidak ada kesenjangan kompetensi kritis terdata.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- 2. Statistik Perkembangan Kompetensi Karyawan -->
        <div class="scf-card">
            <div class="scf-card-header">
                <h6 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-graph-up-arrow text-success me-2"></i>Statistik Perkembangan SDM
                </h6>
            </div>
            <div class="p-3">
                <div class="row g-2 text-center mb-3">
                    <div class="col-6">
                        <div class="p-2 border rounded bg-light">
                            <small class="text-muted d-block" style="font-size: 0.72rem;">Rata-rata Progres IDP</small>
                            <span class="fs-5 fw-bold text-primary">{{ $rataRataProgresIdp }}%</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 border rounded bg-light">
                            <small class="text-muted d-block" style="font-size: 0.72rem;">Total IDP Berjalan</small>
                            <span class="fs-5 fw-bold text-warning">{{ $totalIdpAktif }}</span>
                        </div>
                    </div>
                </div>

                <div class="progress mb-2" style="height: 8px;">
                    <div class="progress-bar bg-success" style="width: {{ $rataRataProgresIdp }}%;"></div>
                </div>
                <div class="d-flex justify-content-between text-muted" style="font-size: 0.75rem;">
                    <span>{{ $totalIdpSelesai }} Target Selesai</span>
                    <span>{{ $totalKaryawan }} Total Karyawan Terdaftar</span>
                </div>

                <div class="mt-3">
                    <a href="{{ route('sdm.monitoring.index') }}" class="btn btn-sm btn-outline-primary w-100">
                        <i class="bi bi-speedometer2 me-1"></i> Buka Monitoring Perkembangan SDM
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
