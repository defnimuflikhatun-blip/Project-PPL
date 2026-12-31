@extends('layouts.app')

@section('title', 'Laporan & Rekapitulasi')
@section('page_title', 'Laporan & Rekapitulasi Diklat SDM')

@section('content')
<div class="row align-items-center mb-4 g-3 no-print">
    <div class="col-md-7">
        <h3 class="fw-bold text-dark mb-1">Laporan &amp; Rekapitulasi Pelatihan SDM</h3>
        <p class="text-muted mb-0" style="font-size: 0.9rem;">
            Rekapitulasi pelaksanaan program diklat, tingkat kelulusan sertifikasi, dan evaluasi hasil belajar.
        </p>
    </div>
    <div class="col-md-5 text-md-end">
        <a href="{{ route('admin.laporan.export', ['tahun' => $tahun]) }}" class="btn btn-success d-inline-flex align-items-center gap-2 shadow-sm">
            <i class="bi bi-file-earmark-excel-fill"></i>
            <span>Export ke Excel</span>
        </a>
    </div>
</div>

<div class="scf-card p-4 mb-4">
    <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
        <div>
            <h5 class="fw-bold text-dark mb-1">REKAPITULASI PELAKSANAAN PELATIHAN TAHUN {{ $tahun }}</h5>
            <small class="text-muted">PT SUCOFINDO (PERSERO) &bull; DIVISI HUMAN CAPITAL</small>
        </div>
        <div class="text-muted small">
            Periode: Tahun {{ $tahun }} &bull; Tanggal Laporan: {{ date('d F Y') }}
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light text-center">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Kode</th>
                    <th>Nama Program Pelatihan</th>
                    <th>Kategori</th>
                    <th>Jenis Pelatihan</th>
                    <th>Total Batch</th>
                    <th>Peserta Terdaftar</th>
                    <th>Peserta Lulus</th>
                    <th>Tingkat Kelulusan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporanPelatihan as $index => $item)
                @php
                    $pesertaCount = 0;
                    $lulusCount = 0;
                    foreach($item->jadwalPelatihan as $j) {
                        foreach($j->pengajuanPelatihan as $pengajuan) {
                            if($pengajuan->peserta) {
                                $pesertaCount++;
                                if($pengajuan->peserta->hasil && $pengajuan->peserta->hasil->status_kelulusan === 'lulus') {
                                    $lulusCount++;
                                }
                            }
                        }
                    }
                    $persenLulus = $pesertaCount > 0 ? round(($lulusCount / $pesertaCount) * 100, 1) : 0;
                @endphp
                <tr>
                    <td class="text-center text-muted small">{{ $index + 1 }}</td>
                    <td class="text-center"><code>{{ $item->kode }}</code></td>
                    <td class="fw-bold text-dark">{{ $item->nama }}</td>
                    <td><span class="badge bg-light text-dark border">{{ $item->kategori?->nama ?? '-' }}</span></td>
                    <td>{{ $item->jenis?->nama ?? '-' }}</td>
                    <td class="text-center">{{ $item->jadwalPelatihan->count() }} Batch</td>
                    <td class="text-center fw-semibold text-primary">{{ $pesertaCount }} Orang</td>
                    <td class="text-center fw-bold text-success">{{ $lulusCount }} Orang</td>
                    <td class="text-center">
                        <span class="badge {{ $persenLulus >= 80 ? 'bg-success-subtle text-success border border-success-subtle' : ($persenLulus > 0 ? 'bg-warning-subtle text-warning border border-warning-subtle' : 'bg-light text-muted border') }}">
                            {{ $persenLulus }}%
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-5 text-muted">
                        <i class="bi bi-journal-x fs-2 d-block mb-2 text-secondary"></i>
                        <span class="fw-semibold text-dark fs-6">Belum ada data laporan pelatihan</span>
                        <div class="small text-muted mt-1">Data rekapitulasi pelatihan belum tersedia untuk periode ini.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="row mt-5 pt-4">
        <div class="col-8"></div>
        <div class="col-4 text-center">
            <div class="small text-muted mb-5">Jakarta, {{ date('d F Y') }}<br>Mengetahui,</div>
            <div class="fw-bold text-dark border-bottom pb-1 mx-auto" style="max-width: 200px;">
                VP Human Capital Center
            </div>
            <div class="small text-muted">PT SUCOFINDO (Persero)</div>
        </div>
    </div>
</div>
@endsection
