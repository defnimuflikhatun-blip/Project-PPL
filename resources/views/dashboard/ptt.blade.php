{{-- DASHBOARD PTT PROYEK --}}
<div class="row g-3 mb-4">
    <!-- 1. Katalog Pelatihan Tersedia -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon primary">
                <i class="bi bi-journal-check"></i>
            </div>
            <div>
                <div class="text-muted fw-semibold" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Katalog Pelatihan</div>
                <div class="fs-4 fw-bold text-dark">{{ $pelatihanTersediaCount }}</div>
                <small class="text-primary fw-medium"><i class="bi bi-calendar-check me-1"></i> Tersedia untuk didaftarkan</small>
            </div>
        </div>
    </div>

    <!-- 2. Pengajuan Pelatihan Saya -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon info">
                <i class="bi bi-send-fill"></i>
            </div>
            <div>
                <div class="text-muted fw-semibold" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Pengajuan Saya</div>
                <div class="fs-4 fw-bold text-dark">{{ $pengajuanSayaCount }}</div>
                <small class="text-info fw-medium"><i class="bi bi-hourglass-split me-1"></i> {{ $menungguPersetujuanCount }} Menunggu Persetujuan</small>
            </div>
        </div>
    </div>

    <!-- 3. Jadwal Relevan / Sedang Diikuti -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon success">
                <i class="bi bi-calendar-range-fill"></i>
            </div>
            <div>
                <div class="text-muted fw-semibold" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Jadwal Relevan</div>
                <div class="fs-4 fw-bold text-dark">{{ $sedangDiikutiCount }}</div>
                <small class="text-success fw-medium"><i class="bi bi-play-circle me-1"></i> Pelatihan sedang diikuti</small>
            </div>
        </div>
    </div>

    <!-- 4. Sertifikat Milik Saya -->
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon warning">
                <i class="bi bi-patch-check-fill"></i>
            </div>
            <div>
                <div class="text-muted fw-semibold" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Sertifikat Saya</div>
                <div class="fs-4 fw-bold text-dark">{{ $totalSertifikatSaya }}</div>
                <small class="text-warning fw-semibold"><i class="bi bi-award me-1"></i> Sertifikat resmi terbit</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Kolom Kiri: Tabel Aktivitas Terbaru & Riwayat -->
    <div class="col-lg-8">
        <!-- 1. Tabel Aktivitas Terbaru Pengajuan Saya -->
        <div class="scf-card mb-4">
            <div class="scf-card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-activity text-primary me-2"></i>Aktivitas Pengajuan Pelatihan Saya
                    </h5>
                    <small class="text-muted">Status terkini pengajuan program pelatihan Anda</small>
                </div>
                <a href="{{ route('pelatihan.pengajuan.create') }}" class="btn btn-sm btn-scf-primary">
                    <i class="bi bi-plus-lg me-1"></i> Ajukan Pelatihan
                </a>
            </div>
            <div class="table-responsive">
                <table class="table scf-table mb-0">
                    <thead>
                        <tr>
                            <th>Nama Pelatihan</th>
                            <th>Tanggal Pelatihan</th>
                            <th>Status Pengajuan</th>
                            <th>Keikutsertaan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($aktivitasTerbaru as $item)
                            @php
                                $jadwal = $item->jadwalPelatihan;
                                $pelatihan = $jadwal?->pelatihan;
                                $peserta = $item->peserta;
                            @endphp
                            <tr>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $pelatihan?->nama ?? '-' }}</div>
                                    <small class="text-muted">Kode: {{ $pelatihan?->kode ?? '-' }} &bull; {{ $pelatihan?->durasi_jam ?? '-' }} Jam</small>
                                </td>
                                <td>
                                    @if($jadwal)
                                        <div class="text-dark fw-medium">{{ \Carbon\Carbon::parse($jadwal->mulai_pada)->translatedFormat('d M Y') }}</div>
                                        <small class="text-muted">{{ \Carbon\Carbon::parse($jadwal->mulai_pada)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->selesai_pada)->format('H:i') }} WIB</small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->status === 'diajukan')
                                        <span class="badge bg-warning text-dark"><i class="bi bi-clock me-1"></i>Menunggu Verifikasi HC</span>
                                    @elseif($item->status === 'diverifikasi_hc')
                                        <span class="badge bg-info text-dark"><i class="bi bi-shield-check me-1"></i>Menunggu HC Pusat</span>
                                    @elseif($item->status === 'disetujui_pusat')
                                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Disetujui</span>
                                    @elseif(in_array($item->status, ['ditolak_hc', 'ditolak_pusat']))
                                        <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Ditolak</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $item->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($peserta)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                            <i class="bi bi-person-check-fill me-1"></i>Terdaftar Resmi
                                        </span>
                                    @elseif($item->status === 'disetujui_pusat')
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                            Siap Terdaftar
                                        </span>
                                    @else
                                        <span class="badge bg-light text-muted border">Belum Terdaftar</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($pelatihan)
                                        <a href="{{ route('pelatihan.detail', $pelatihan->id) }}" class="btn btn-sm btn-outline-primary" title="Lihat Detail Program">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-3 d-block mb-2 text-secondary"></i>
                                    Anda belum memiliki riwayat pengajuan pelatihan.
                                    <div class="mt-2">
                                        <a href="{{ route('pelatihan.katalog') }}" class="btn btn-sm btn-primary">Buka Katalog Pelatihan</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3 bg-light text-end border-top">
                <a href="{{ route('pelatihan.pengajuan.index') }}" class="text-decoration-none fw-semibold text-primary" style="font-size: 0.85rem;">
                    Lihat Semua Riwayat Pengajuan <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- 2. Riwayat Pelatihan yang Pernah Diikuti -->
        <div class="scf-card">
            <div class="scf-card-header">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-clock-history text-success me-2"></i>Riwayat Keikutsertaan Pelatihan
                    </h5>
                    <small class="text-muted">Daftar kelas pelatihan yang telah Anda selesaikan atau ikuti</small>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table scf-table mb-0">
                    <thead>
                        <tr>
                            <th>Program Pelatihan</th>
                            <th>Tanggal Pelaksanaan</th>
                            <th>Status Kelulusan</th>
                            <th>Sertifikat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayatPelatihan as $pesertaItem)
                            @php
                                $jadwal = $pesertaItem->pengajuanPelatihan?->jadwalPelatihan;
                                $pelatihan = $jadwal?->pelatihan;
                                $hasil = $pesertaItem->hasil;
                            @endphp
                            <tr>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $pelatihan?->nama ?? '-' }}</div>
                                    <small class="text-muted">{{ $pelatihan?->kategori?->nama ?? 'Umum' }}</small>
                                </td>
                                <td>
                                    @if($jadwal)
                                        <div class="text-dark">{{ \Carbon\Carbon::parse($jadwal->mulai_pada)->translatedFormat('d M Y') }}</div>
                                        <small class="text-muted">{{ $jadwal->lokasi?->nama ?? 'Online / Tatap Muka' }}</small>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($hasil)
                                        @if($hasil->status_kelulusan === 'lulus')
                                            <span class="badge bg-success"><i class="bi bi-patch-check me-1"></i>Lulus (Nilai: {{ $hasil->nilai }})</span>
                                        @elseif($hasil->status_kelulusan === 'tidak_lulus')
                                            <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Tidak Lulus</span>
                                        @else
                                            <span class="badge bg-secondary">Menunggu Evaluasi</span>
                                        @endif
                                    @else
                                        <span class="badge bg-info-subtle text-info border border-info-subtle">
                                            <i class="bi bi-hourglass-split me-1"></i>Sedang Berjalan / Evaluasi
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($hasil && $hasil->nomor_sertifikat)
                                        <a href="{{ route('pelatihan.sertifikat.show', $hasil->id) }}" class="btn btn-sm btn-outline-success">
                                            <i class="bi bi-award me-1"></i> Lihat Sertifikat
                                        </a>
                                    @else
                                        <span class="text-muted" style="font-size: 0.8rem;">Belum Terbit</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    Belum ada data riwayat keikutsertaan pelatihan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Progress Kompetensi Pribadi & Sertifikat -->
    <div class="col-lg-4">
        <!-- 1. Progress Pengembangan Kompetensi Pribadi (IDP) -->
        <div class="scf-card mb-4">
            <div class="scf-card-header">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-graph-up-arrow text-primary me-2"></i>Progress IDP Pribadi
                    </h6>
                    <small class="text-muted">Rencana Pengembangan Individu</small>
                </div>
                <span class="badge bg-primary rounded-pill">{{ $rataRataProgresIdp }}% Selesai</span>
            </div>
            <div class="p-3">
                <div class="progress mb-3" style="height: 10px; border-radius: 6px;">
                    <div class="progress-bar bg-primary progress-bar-striped progress-bar-animated" role="progressbar" style="width: {{ $rataRataProgresIdp }}%;" aria-valuenow="{{ $rataRataProgresIdp }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>

                <div class="list-group list-group-flush mb-3">
                    @forelse($rencanaPengembangan as $idp)
                        <div class="list-group-item px-0 py-2 border-bottom">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-semibold text-dark" style="font-size: 0.85rem;">{{ $idp->target_kompetensi }}</span>
                                <span class="badge bg-light text-dark border">{{ $idp->progres }}%</span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-success" style="width: {{ $idp->progres }}%;"></div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-1 text-muted" style="font-size: 0.72rem;">
                                <span><i class="bi bi-award me-1"></i>{{ $idp->kompetensi?->nama ?? '-' }}</span>
                                <span>Target: {{ $idp->target_selesai_pada ? \Carbon\Carbon::parse($idp->target_selesai_pada)->translatedFormat('d M Y') : '-' }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-muted text-center py-2" style="font-size: 0.82rem;">Belum ada target IDP yang dicatat.</div>
                    @endforelse
                </div>

                <div class="text-center">
                    <a href="{{ route('sdm.rencana.index') }}" class="btn btn-sm btn-outline-primary w-100">
                        <i class="bi bi-bullseye me-1"></i> Kelola Rencana IDP Saya
                    </a>
                </div>
            </div>
        </div>

        <!-- 2. Jadwal Pelatihan Terdekat -->
        <div class="scf-card mb-4">
            <div class="scf-card-header d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-calendar-event text-warning me-2"></i>Jadwal Terdekat
                    </h6>
                    <small class="text-muted">Pelatihan siap diikuti</small>
                </div>
                <a href="{{ route('pelatihan.katalog') }}" class="text-decoration-none text-primary" style="font-size: 0.78rem;">Katalog &raquo;</a>
            </div>
            <div class="p-3">
                <div class="d-flex flex-column gap-3">
                    @forelse($jadwalTerdekat as $j)
                        <div class="p-2 border rounded-3 bg-light">
                            <div class="d-flex justify-content-between align-items-start">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle mb-1" style="font-size: 0.7rem;">
                                    {{ $j->pelatihan?->kategori?->nama ?? 'Teknis' }}
                                </span>
                                <small class="text-muted"><i class="bi bi-people me-1"></i>Kuota: {{ $j->kuota }}</small>
                            </div>
                            <div class="fw-semibold text-dark" style="font-size: 0.85rem;">{{ $j->pelatihan?->nama }}</div>
                            <div class="text-muted mt-1" style="font-size: 0.75rem;">
                                <i class="bi bi-calendar3 me-1 text-primary"></i>{{ \Carbon\Carbon::parse($j->mulai_pada)->translatedFormat('d F Y') }}
                            </div>
                            <div class="text-muted" style="font-size: 0.75rem;">
                                <i class="bi bi-geo-alt me-1 text-danger"></i>{{ $j->lokasi?->nama ?? 'Graha Sucofindo' }}
                            </div>
                            <div class="mt-2 text-end">
                                <a href="{{ route('pelatihan.pengajuan.create', ['jadwal_id' => $j->id]) }}" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.75rem;">
                                    Daftar <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-2" style="font-size: 0.82rem;">Tidak ada jadwal pelatihan mendatang.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- 3. Daftar Sertifikat yang Sudah Diperoleh -->
        <div class="scf-card">
            <div class="scf-card-header">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-patch-check-fill text-warning me-2"></i>Sertifikat Saya
                    </h6>
                    <small class="text-muted">Dokumen sertifikasi resmi terbit</small>
                </div>
            </div>
            <div class="p-3">
                <div class="d-flex flex-column gap-2">
                    @forelse($sertifikatList as $cert)
                        <div class="p-2 border rounded-3 d-flex align-items-center justify-content-between">
                            <div>
                                <div class="fw-semibold text-dark" style="font-size: 0.82rem;">
                                    {{ $cert->pesertaPelatihan?->pengajuanPelatihan?->jadwalPelatihan?->pelatihan?->nama }}
                                </div>
                                <div class="text-muted" style="font-size: 0.7rem;">
                                    No: <span class="font-monospace text-primary">{{ $cert->nomor_sertifikat }}</span>
                                </div>
                            </div>
                            <a href="{{ route('pelatihan.sertifikat.show', $cert->id) }}" class="btn btn-sm btn-light border text-primary" title="Unduh Sertifikat">
                                <i class="bi bi-download"></i>
                            </a>
                        </div>
                    @empty
                        <div class="text-center py-3 text-muted" style="font-size: 0.82rem;">
                            <i class="bi bi-award fs-4 d-block mb-1 text-secondary"></i>
                            Belum ada sertifikat yang diterbitkan.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
