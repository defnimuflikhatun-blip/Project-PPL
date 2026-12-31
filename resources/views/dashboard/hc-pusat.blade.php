{{-- DASHBOARD HC PUSAT (PEMASTIAN NASIONAL & PERSETUJUAN AKHIR) --}}

<!-- 1. FORM FILTER DASHBOARD EKSEKUTIF HC PUSAT -->
<div class="scf-card mb-4">
    <div class="scf-card-header bg-light py-2 px-3">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-funnel-fill text-primary"></i>
            <span class="fw-bold text-dark" style="font-size: 0.88rem;">Filter Monitoring &amp; Evaluasi Pelatihan Nasional</span>
        </div>
        @if($unitKerja || $kategoriId || $periode)
            <a href="{{ route('dashboard') }}" class="btn btn-sm btn-link text-danger p-0 text-decoration-none" style="font-size: 0.8rem;">
                <i class="bi bi-x-circle me-1"></i> Reset Filter
            </a>
        @endif
    </div>
    <div class="p-3">
        <form method="GET" action="{{ route('dashboard') }}" class="row g-2 align-items-end">
            <!-- Filter Unit Kerja -->
            <div class="col-md-4 col-sm-6">
                <label class="form-label small fw-semibold text-muted mb-1">Unit Kerja / Divisi:</label>
                <select name="unit_kerja" class="form-select form-select-sm">
                    <option value="">Pilih Unit Kerja / Divisi</option>
                    @foreach($listUnitKerja as $unit)
                        <option value="{{ $unit }}" {{ $unitKerja === $unit ? 'selected' : '' }}>{{ $unit }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Kategori Pelatihan -->
            <div class="col-md-3 col-sm-6">
                <label class="form-label small fw-semibold text-muted mb-1">Kategori Pelatihan:</label>
                <select name="kategori_id" class="form-select form-select-sm">
                    <option value="">Pilih Kategori Pelatihan</option>
                    @foreach($listKategori as $kat)
                        <option value="{{ $kat->id }}" {{ (string) $kategoriId === (string) $kat->id ? 'selected' : '' }}>{{ $kat->nama }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Periode Tahun -->
            <div class="col-md-3 col-sm-6">
                <label class="form-label small fw-semibold text-muted mb-1">Periode Tahun:</label>
                <select name="periode" class="form-select form-select-sm">
                    <option value="">Pilih Tahun</option>
                    @foreach($listTahun ?? ['2026', '2025'] as $thn)
                        <option value="{{ $thn }}" {{ (string) $periode === (string) $thn ? 'selected' : '' }}>{{ $thn }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Tombol Aksi -->
            <div class="col-md-2 col-sm-6 text-end">
                <button type="submit" class="btn btn-sm btn-scf-primary w-100">
                    <i class="bi bi-search me-1"></i> Terapkan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 2. KARTU STATISTIK NASIONAL HC PUSAT -->
<div class="row g-3 mb-4">
    <!-- 1. Pengajuan Menunggu Persetujuan Akhir Pusat -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon warning">
                <i class="bi bi-shield-check"></i>
            </div>
            <div>
                <div class="text-muted fw-semibold" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Menunggu Persetujuan Akhir</div>
                <div class="fs-4 fw-bold text-dark">{{ $menungguPersetujuanPusatCount }}</div>
                <small class="text-warning fw-semibold"><i class="bi bi-hourglass-split me-1"></i> Antrean approval HC Pusat</small>
            </div>
        </div>
    </div>

    <!-- 2. Total Peserta Seluruh Unit -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon info">
                <i class="bi bi-people-fill"></i>
            </div>
            <div>
                <div class="text-muted fw-semibold" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Jumlah Peserta</div>
                <div class="fs-4 fw-bold text-dark">{{ $totalPeserta }}</div>
                <small class="text-info fw-medium"><i class="bi bi-buildings me-1"></i> {{ $unitKerja ?: 'Seluruh Unit Kerja' }}</small>
            </div>
        </div>
    </div>

    <!-- 3. Total Program Pelatihan -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon primary">
                <i class="bi bi-journal-album"></i>
            </div>
            <div>
                <div class="text-muted fw-semibold" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Program Pelatihan</div>
                <div class="fs-4 fw-bold text-dark">{{ $totalProgramPelatihan }}</div>
                <small class="text-primary fw-medium"><i class="bi bi-layers me-1"></i> {{ $totalPelatihanAktif }} Aktif di Katalog</small>
            </div>
        </div>
    </div>

    <!-- 4. Laporan Sebaran Lintas Unit -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon success">
                <i class="bi bi-building-check"></i>
            </div>
            <div>
                <div class="text-muted fw-semibold" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Laporan Lintas Unit</div>
                <div class="fs-4 fw-bold text-dark">{{ $totalUnitKerja }} <span class="text-muted fs-6 fw-normal">Unit</span></div>
                <small class="text-success fw-medium"><i class="bi bi-play-circle me-1"></i> {{ $pelatihanBerjalanCount }} Kelas Sedang Berjalan</small>
            </div>
        </div>
    </div>
</div>

<!-- 3. GRAFIK TREN NASIONAL & STATISTIK KELULUSAN -->
<div class="row g-4 mb-4">
    <!-- Grafik 1: Peserta per Unit Kerja -->
    <div class="col-lg-7">
        <div class="scf-card h-100">
            <div class="scf-card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-bar-chart-fill text-primary me-2"></i>Distribusi Peserta per Unit Kerja
                    </h5>
                    <small class="text-muted">Jumlah peserta pelatihan berdasarkan divisi operasional</small>
                </div>
                <span class="badge bg-light text-dark border">Data Riil Database</span>
            </div>
            <div class="p-3">
                <div style="height: 280px; position: relative;">
                    <canvas id="chartPesertaUnit"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik 2: Statistik Kelulusan & Modul Anggaran -->
    <div class="col-lg-5">
        <div class="scf-card mb-4">
            <div class="scf-card-header">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-award-fill text-success me-2"></i>Statistik Kelulusan Peserta
                    </h5>
                    <small class="text-muted">Tingkat evaluasi &amp; penerbitan sertifikat</small>
                </div>
            </div>
            <div class="p-3">
                <div style="height: 180px; position: relative;">
                    <canvas id="chartKelulusanPeserta"></canvas>
                </div>
                <div class="d-flex justify-content-between text-center mt-3 pt-2 border-top" style="font-size: 0.8rem;">
                    <div>
                        <span class="text-muted d-block">Lulus Sertifikasi</span>
                        <strong class="text-success">{{ $totalLulus }}</strong>
                    </div>
                    <div>
                        <span class="text-muted d-block">Belum Dievaluasi</span>
                        <strong class="text-warning">{{ $totalBelumDievaluasi }}</strong>
                    </div>
                    <div>
                        <span class="text-muted d-block">Tidak Lulus</span>
                        <strong class="text-danger">{{ $totalTidakLulus }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- 8. KARTU INFORMASI MODUL ANGGARAN (Transparan & Sesuai Database) -->
        <div class="scf-card">
            <div class="p-3 border-start border-4 border-secondary rounded-3 bg-light">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-cash-stack text-secondary fs-5"></i>
                    <h6 class="fw-bold mb-0 text-dark">Anggaran Pelatihan &amp; Realisasi</h6>
                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle ms-auto" style="font-size: 0.68rem;">Modul Finansial</span>
                </div>
                <p class="text-muted mb-0" style="font-size: 0.8rem; line-height: 1.4;">
                    {{ $anggaranKeterangan }}
                </p>
            </div>
        </div>
    </div>
</div>

<!-- 4. ANTREAN PERSETUJUAN PUSAT & REKAP KEBUTUHAN SDM -->
<div class="row g-4 mb-4">
    <!-- Kolom Kiri: Tabel Pengajuan Menunggu Persetujuan Akhir HC Pusat -->
    <div class="col-lg-8">
        <div class="scf-card h-100">
            <div class="scf-card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-shield-check text-warning me-2"></i>Antrean Persetujuan Akhir HC Pusat
                    </h5>
                    <small class="text-muted">Pengajuan yang telah lolos verifikasi HC Wilayah</small>
                </div>
                <a href="{{ route('pelatihan.persetujuan.index') }}" class="btn btn-sm btn-outline-primary">
                    Lihat Seluruh Antrean <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table scf-table mb-0">
                    <thead>
                        <tr>
                            <th>Karyawan &amp; Unit</th>
                            <th>Program Pelatihan</th>
                            <th>Tanggal Mulai</th>
                            <th class="text-center">Aksi Persetujuan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($antreanPersetujuanPusat as $item)
                            <tr>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $item->karyawan?->nama }}</div>
                                    <small class="text-muted">{{ $item->karyawan?->unit_kerja }}</small>
                                </td>
                                <td>
                                    <div class="fw-medium text-dark">{{ $item->jadwalPelatihan?->pelatihan?->nama }}</div>
                                    <small class="text-primary">{{ $item->jadwalPelatihan?->pelatihan?->kategori?->nama }}</small>
                                </td>
                                <td>
                                    <div class="text-dark">{{ $item->jadwalPelatihan?->mulai_pada ? \Carbon\Carbon::parse($item->jadwalPelatihan->mulai_pada)->translatedFormat('d M Y') : '-' }}</div>
                                    <small class="text-muted">{{ $item->jadwalPelatihan?->lokasi?->nama ?? 'Sucofindo' }}</small>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <!-- Tombol Setujui Pusat -->
                                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalApprovePusat{{ $item->id }}" title="Setujui Pelatihan">
                                            <i class="bi bi-check-lg me-1"></i> Setuju
                                        </button>
                                        <!-- Tombol Tolak Pusat -->
                                        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalRejectPusat{{ $item->id }}" title="Tolak Pengajuan">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>

                                    <!-- Modal Approve Pusat -->
                                    <div class="modal fade" id="modalApprovePusat{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered text-start">
                                            <div class="modal-content">
                                                <form action="{{ route('pelatihan.persetujuan.proses', $item->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="aksi" value="setuju">
                                                    <div class="modal-header">
                                                        <h6 class="modal-title fw-bold text-success"><i class="bi bi-check2-circle me-2"></i>Persetujuan Akhir HC Pusat</h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p class="mb-2">Setujui keikutsertaan pelatihan resmi untuk peserta ini?</p>
                                                        <div class="p-2 rounded bg-light border mb-3" style="font-size: 0.85rem;">
                                                            <div><strong>Nama:</strong> {{ $item->karyawan?->nama }}</div>
                                                            <div><strong>Unit Kerja:</strong> {{ $item->karyawan?->unit_kerja }}</div>
                                                            <div><strong>Pelatihan:</strong> {{ $item->jadwalPelatihan?->pelatihan?->nama }}</div>
                                                        </div>
                                                        <div class="mb-2">
                                                            <label class="form-label small fw-semibold">Catatan Keputusan HC Pusat:</label>
                                                            <textarea name="catatan" class="form-control form-control-sm" rows="3" placeholder="Contoh: Disetujui. Alokasi kuota dan anggaran terkonfirmasi."></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-sm btn-success fw-semibold">Setujui &amp; Daftarkan Peserta</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal Reject Pusat -->
                                    <div class="modal fade" id="modalRejectPusat{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered text-start">
                                            <div class="modal-content">
                                                <form action="{{ route('pelatihan.persetujuan.proses', $item->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="aksi" value="tolak">
                                                    <div class="modal-header">
                                                        <h6 class="modal-title fw-bold text-danger"><i class="bi bi-x-circle me-2"></i>Tolak Pengajuan (HC Pusat)</h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p class="mb-2">Tolak pengajuan keikutsertaan pelatihan ini?</p>
                                                        <div class="mb-2">
                                                            <label class="form-label small fw-semibold">Alasan Penolakan (Wajib):</label>
                                                            <textarea name="catatan" class="form-control form-control-sm" rows="3" required placeholder="Sebutkan pertimbangan penolakan..."></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-sm btn-danger fw-semibold">Konfirmasi Penolakan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    <i class="bi bi-check-all fs-3 text-success d-block mb-1"></i>
                                    Tidak ada pengajuan yang menunggu persetujuan akhir HC Pusat saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Rekap Kesenjangan & Laporan Pengembangan SDM -->
    <div class="col-lg-4">
        <!-- Rekap Kebutuhan & Kesenjangan Kompetensi -->
        <div class="scf-card mb-4">
            <div class="scf-card-header d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-pie-chart text-danger me-2"></i>Kesenjangan Kompetensi
                    </h6>
                    <small class="text-muted">Kebutuhan SDM Nasional</small>
                </div>
                <a href="{{ route('sdm.analisis.index') }}" class="btn btn-sm btn-link p-0 text-primary text-decoration-none">Detail &raquo;</a>
            </div>
            <div class="p-3">
                <div class="d-flex justify-content-between align-items-center p-2 rounded bg-danger-subtle text-danger mb-2">
                    <span class="fw-semibold" style="font-size: 0.82rem;">Prioritas Tinggi (Kritis)</span>
                    <span class="badge bg-danger rounded-pill">{{ $kesenjanganTinggi }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center p-2 rounded bg-warning-subtle text-warning-emphasis mb-2">
                    <span class="fw-semibold" style="font-size: 0.82rem;">Prioritas Sedang</span>
                    <span class="badge bg-warning text-dark rounded-pill">{{ $kesenjanganSedang }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center p-2 rounded bg-info-subtle text-info mb-3">
                    <span class="fw-semibold" style="font-size: 0.82rem;">Prioritas Rendah</span>
                    <span class="badge bg-info text-dark rounded-pill">{{ $kesenjanganRendah }}</span>
                </div>

                <div class="border-top pt-2">
                    <small class="text-muted fw-bold d-block mb-2">Daftar Gap Teridentifikasi Terbaru:</small>
                    @forelse($rekapKesenjangan as $gap)
                        <div class="mb-2 pb-2 border-bottom" style="font-size: 0.78rem;">
                            <div class="fw-semibold text-dark">{{ $gap->karyawan?->nama }}</div>
                            <div class="text-muted">{{ $gap->kompetensi?->nama }}</div>
                        </div>
                    @empty
                        <div class="text-muted text-center" style="font-size: 0.8rem;">Data kesenjangan belum terdata.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Akses Laporan Pengembangan SDM -->
        <div class="scf-card">
            <div class="p-3 text-center">
                <i class="bi bi-file-earmark-bar-graph text-primary fs-2 d-block mb-2"></i>
                <h6 class="fw-bold text-dark mb-1">Laporan Pengembangan SDM</h6>
                <p class="text-muted mb-3" style="font-size: 0.8rem;">Unduh dan cetak rekapitulasi realisasi pelatihan, kelulusan, dan peta kompetensi tahunan.</p>
                <a href="{{ route('admin.laporan') }}" class="btn btn-sm btn-outline-primary w-100">
                    <i class="bi bi-printer me-1"></i> Buka Modul Laporan Eksekutif
                </a>
            </div>
        </div>
    </div>
</div>
