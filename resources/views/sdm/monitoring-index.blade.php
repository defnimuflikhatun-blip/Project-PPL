@extends('layouts.app')

@section('title', 'Monitoring & Evaluasi SDM')
@section('page_title', 'Monitoring & Evaluasi Pengembangan SDM')

@section('content')
<div class="row align-items-center mb-4 g-3">
    <div class="col-md-7">
        <h3 class="fw-bold text-dark mb-1">Monitoring &amp; Evaluasi Pengembangan SDM</h3>
        <p class="text-muted mb-0" style="font-size: 0.9rem;">
            Dashboard monitoring pencapaian kompetensi, efektivitas pelatihan, dan kemajuan IDP talenta PT SUCOFINDO.
        </p>
    </div>
    <div class="col-md-5 text-md-end">
        <a href="{{ route('admin.laporan') }}" class="btn btn-outline-primary me-2">
            <i class="bi bi-file-earmark-bar-graph me-1"></i> Rekap Laporan
        </a>
        <a href="{{ route('sdm.rencana.index') }}" class="btn btn-scf-gold">
            <i class="bi bi-journal-bookmark me-1"></i> Data IDP
        </a>
    </div>
</div>

<!-- STATISTIK KARTU MONITORING -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon primary">
                <i class="bi bi-people"></i>
            </div>
            <div>
                <div class="text-muted fw-semibold small text-uppercase">Total Personil</div>
                <div class="fs-4 fw-bold text-dark">{{ $karyawanCount }}</div>
                <small class="text-muted">Karyawan &amp; PPT Proyek</small>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon warning">
                <i class="bi bi-award"></i>
            </div>
            <div>
                <div class="text-muted fw-semibold small text-uppercase">Standar Kompetensi</div>
                <div class="fs-4 fw-bold text-dark">{{ $kompetensiCount }}</div>
                <small class="text-primary">{{ $totalTna }} Kebutuhan Teridentifikasi</small>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon info">
                <i class="bi bi-arrow-repeat"></i>
            </div>
            <div>
                <div class="text-muted fw-semibold small text-uppercase">IDP Sedang Berjalan</div>
                <div class="fs-4 fw-bold text-dark">{{ $rencanaBerjalan }}</div>
                <small class="text-info">Dari {{ $totalRencana }} total sasaran</small>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon success">
                <i class="bi bi-check2-circle"></i>
            </div>
            <div>
                <div class="text-muted fw-semibold small text-uppercase">IDP Selesai Kompeten</div>
                <div class="fs-4 fw-bold text-dark">{{ $rencanaSelesai }}</div>
                <small class="text-success">Capaian 100% Target</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="scf-card overflow-hidden h-100">
            <div class="scf-card-header">
                <div class="fw-bold text-dark d-flex align-items-center gap-2">
                    <i class="bi bi-activity text-primary"></i>
                    <span>Aktivitas Pengembangan SDM Terkini</span>
                </div>
                <span class="badge bg-light text-muted border">Live Monitoring</span>
            </div>
            <div class="table-responsive">
                <table class="table scf-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Karyawan</th>
                            <th>Sasaran Target</th>
                            <th>Program Pelatihan</th>
                            <th>Progres</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentDevelopment as $item)
                        <tr>
                            <td>
                                <div class="fw-bold text-dark">{{ $item->karyawan?->nama }}</div>
                                <small class="text-muted">{{ $item->karyawan?->unit_kerja }}</small>
                            </td>
                            <td>
                                <span class="fw-medium text-dark small">{{ $item->target_kompetensi }}</span>
                            </td>
                            <td>
                                <span class="text-muted small">{{ $item->pelatihan?->nama ?? 'Sertifikasi Mandiri' }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height: 6px; width: 60px;">
                                        <div class="progress-bar {{ $item->progres >= 100 ? 'bg-success' : 'bg-primary' }}" style="width: {{ $item->progres }}%"></div>
                                    </div>
                                    <span class="fw-bold text-dark small">{{ $item->progres }}%</span>
                                </div>
                            </td>
                            <td>
                                @if($item->status === 'selesai')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Selesai</span>
                                @elseif($item->status === 'berjalan')
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill">Berjalan</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill">Rencana</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Belum ada aktivitas pengembangan SDM.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="scf-card p-4 mb-4">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-shield-check text-primary me-2"></i>Sasaran Mutu SDM Sucofindo</h6>
            <div class="mb-3">
                <div class="d-flex justify-content-between text-muted small mb-1">
                    <span>Sertifikasi NDT &amp; Inspeksi Teknis</span>
                    <span class="fw-bold text-dark">85%</span>
                </div>
                <div class="progress" style="height: 8px;">
                    <div class="progress-bar bg-primary" style="width: 85%"></div>
                </div>
            </div>
            <div class="mb-3">
                <div class="d-flex justify-content-between text-muted small mb-1">
                    <span>Sertifikasi K3 &amp; Keselamatan Kerja</span>
                    <span class="fw-bold text-dark">92%</span>
                </div>
                <div class="progress" style="height: 8px;">
                    <div class="progress-bar bg-success" style="width: 92%"></div>
                </div>
            </div>
            <div class="mb-3">
                <div class="d-flex justify-content-between text-muted small mb-1">
                    <span>Lead Auditor ISO &amp; SNI</span>
                    <span class="fw-bold text-dark">78%</span>
                </div>
                <div class="progress" style="height: 8px;">
                    <div class="progress-bar bg-warning" style="width: 78%"></div>
                </div>
            </div>
            <div class="mb-0">
                <div class="d-flex justify-content-between text-muted small mb-1">
                    <span>Project Management &amp; Leadership</span>
                    <span class="fw-bold text-dark">65%</span>
                </div>
                <div class="progress" style="height: 8px;">
                    <div class="progress-bar bg-info" style="width: 65%"></div>
                </div>
            </div>
        </div>

        <div class="scf-card p-4 bg-light border text-center">
            <i class="bi bi-file-earmark-pdf fs-1 text-danger mb-2 d-block"></i>
            <h6 class="fw-bold text-dark mb-1">Laporan Eksekutif HC</h6>
            <p class="text-muted small mb-3">Unduh ringkasan hasil pelatihan dan matriks kompetensi SDM triwulan ini.</p>
            <a href="{{ route('admin.laporan') }}" class="btn btn-sm btn-scf-primary rounded-pill px-3">
                <i class="bi bi-printer me-1"></i> Buka Cetak Laporan
            </a>
        </div>
    </div>
</div>
@endsection
