@extends('layouts.app')

@section('title', $pelatihan->nama)
@section('page_title', 'Detail Program Pelatihan')

@section('content')
<div class="mb-3">
    <a href="{{ route('pelatihan.katalog') }}" class="btn btn-sm btn-link text-decoration-none text-muted p-0">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog Pelatihan
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="scf-card p-4 mb-4">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1">
                    {{ $pelatihan->kategori?->nama }}
                </span>
                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-3 py-1">
                    {{ $pelatihan->jenis?->nama }}
                </span>
                <span class="badge bg-light text-secondary border rounded-pill px-3 py-1">
                    Kode: {{ $pelatihan->kode }}
                </span>
            </div>

            <h3 class="fw-bold text-dark mb-3">{{ $pelatihan->nama }}</h3>

            <div class="mb-4">
                <h6 class="fw-bold text-dark"><i class="bi bi-file-text me-2 text-primary"></i>Deskripsi Pelatihan</h6>
                <p class="text-muted" style="line-height: 1.7;">
                    {{ $pelatihan->deskripsi ?: 'Deskripsi lengkap silabus dan materi belum ditambahkan.' }}
                </p>
            </div>

            <div class="mb-4">
                <h6 class="fw-bold text-dark"><i class="bi bi-bullseye me-2 text-success"></i>Tujuan &amp; Manfaat Pembelajaran</h6>
                <p class="text-muted" style="line-height: 1.7;">
                    {{ $pelatihan->tujuan ?: 'Peserta diharapkan memahami regulasi teknis, prosedur operasi standar inspeksi, dan standar kepatuhan PT SUCOFINDO.' }}
                </p>
            </div>

            <div class="row g-3 bg-light p-3 rounded-3 border">
                <div class="col-sm-4">
                    <small class="text-muted d-block">Durasi Pelatihan</small>
                    <span class="fw-bold text-dark"><i class="bi bi-clock me-1 text-primary"></i> {{ $pelatihan->durasi_jam ?? '40' }} Jam Tatap Muka</span>
                </div>
                <div class="col-sm-4">
                    <small class="text-muted d-block">Status Program</small>
                    <span class="badge bg-success-subtle text-success border border-success-subtle">{{ ucfirst($pelatihan->status) }}</span>
                </div>
                <div class="col-sm-4">
                    <small class="text-muted d-block">Penyelenggara</small>
                    <span class="fw-bold text-dark">PT SUCOFINDO Academy</span>
                </div>
            </div>
        </div>

        <!-- JADWAL YANG TERSEDIA -->
        <div class="scf-card p-4">
            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-calendar-event me-2 text-primary"></i>Jadwal Pelatihan yang Tersedia</h5>
            <div class="table-responsive">
                <table class="table scf-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal &amp; Waktu</th>
                            <th>Instruktur</th>
                            <th>Lokasi</th>
                            <th>Kuota</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pelatihan->jadwalPelatihan as $jadwal)
                        <tr>
                            <td>
                                <div class="fw-bold text-dark">{{ $jadwal->mulai_pada->format('d M Y') }} s/d {{ $jadwal->selesai_pada->format('d M Y') }}</div>
                                <small class="text-muted">{{ $jadwal->mulai_pada->format('H:i') }} - {{ $jadwal->selesai_pada->format('H:i') }} WIB</small>
                            </td>
                            <td>
                                <span class="fw-medium text-dark">{{ $jadwal->instruktur?->nama ?? 'Tim Ahli Sucofindo' }}</span>
                            </td>
                            <td>
                                <span class="text-secondary small">{{ $jadwal->lokasi?->nama ?? 'Graha Sucofindo' }}</span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $jadwal->kuota }} Kuota</span>
                            </td>
                            <td class="text-end">
                                @if(!auth()->user()->isAdmin())
                                    <a href="{{ route('pelatihan.pengajuan.create', ['jadwal_id' => $jadwal->id]) }}" class="btn btn-sm btn-scf-gold rounded-pill px-3">
                                        <i class="bi bi-send me-1"></i> Ajukan Ikut
                                    </a>
                                @else
                                    <span class="badge bg-light text-muted border">Mode Administrator</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Saat ini belum ada batch jadwal aktif untuk pelatihan ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- SIDEBAR KANAN -->
    <div class="col-lg-4">
        <div class="scf-card p-4 mb-4">
            <h6 class="fw-bold text-dark mb-3">Alur Pengajuan &amp; Sertifikasi</h6>
            <div class="d-flex flex-column gap-3">
                <div class="d-flex gap-3">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width: 28px; height: 28px; flex-shrink: 0; font-size: 0.8rem;">1</div>
                    <div>
                        <div class="fw-bold text-dark" style="font-size: 0.85rem;">Pengajuan Pelatihan</div>
                        <small class="text-muted">Diajukan oleh PPT Proyek / Karyawan dengan alasan relevansi tugas proyek.</small>
                    </div>
                </div>
                <div class="d-flex gap-3">
                    <div class="rounded-circle bg-info text-dark d-flex align-items-center justify-content-center fw-bold" style="width: 28px; height: 28px; flex-shrink: 0; font-size: 0.8rem;">2</div>
                    <div>
                        <div class="fw-bold text-dark" style="font-size: 0.85rem;">Verifikasi HC / HR Wilayah</div>
                        <small class="text-muted">Pemeriksaan kelengkapan administrasi dan rekomendasi kompetensi.</small>
                    </div>
                </div>
                <div class="d-flex gap-3">
                    <div class="rounded-circle bg-warning text-dark d-flex align-items-center justify-content-center fw-bold" style="width: 28px; height: 28px; flex-shrink: 0; font-size: 0.8rem;">3</div>
                    <div>
                        <div class="fw-bold text-dark" style="font-size: 0.85rem;">Persetujuan Akhir HC Pusat</div>
                        <small class="text-muted">Alokasi kuota anggaran dan pengesahan peserta resmi pelatihan.</small>
                    </div>
                </div>
                <div class="d-flex gap-3">
                    <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center fw-bold" style="width: 28px; height: 28px; flex-shrink: 0; font-size: 0.8rem;">4</div>
                    <div>
                        <div class="fw-bold text-dark" style="font-size: 0.85rem;">Pelaksanaan &amp; Sertifikat</div>
                        <small class="text-muted">Presensi kehadiran, evaluasi nilai ujian, dan penerbitan sertifikat digital.</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="scf-card p-4 text-center bg-light">
            <i class="bi bi-shield-check text-primary fs-1 mb-2"></i>
            <h6 class="fw-bold text-dark">Standar Mutu Sucofindo</h6>
            <p class="text-muted small mb-0">
                Setiap pelatihan teknis telah memenuhi standar akreditasi KAN dan ISO 17020 untuk mendukung profesionalitas jasa inspeksi.
            </p>
        </div>
    </div>
</div>
@endsection
