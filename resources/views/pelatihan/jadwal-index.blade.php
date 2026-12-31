@extends('layouts.app')

@section('title', 'Jadwal Pelatihan')
@section('page_title', 'Jadwal Pelaksanaan Pelatihan')

@section('content')
<div class="row align-items-center mb-4 g-3">
    <div class="col-md-7">
        <h3 class="fw-bold text-dark mb-1">Jadwal Pelaksanaan Pelatihan</h3>
        <p class="text-muted mb-0" style="font-size: 0.9rem;">
            Daftar waktu pelaksanaan, instruktur, lokasi, dan kuota peserta pelatihan PT SUCOFINDO.
        </p>
    </div>
    <div class="col-md-5 text-md-end">
        <a href="{{ route('pelatihan.katalog') }}" class="btn btn-outline-primary me-2">
            <i class="bi bi-book me-1"></i> Lihat Katalog
        </a>
        <a href="{{ route('pelatihan.pengajuan.create') }}" class="btn btn-scf-gold">
            <i class="bi bi-send-plus me-1"></i> Ajukan Ikut
        </a>
    </div>
</div>

<div class="scf-card overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table scf-table align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Program Pelatihan</th>
                    <th>Jadwal Pelaksanaan</th>
                    <th>Instruktur Pengajar</th>
                    <th>Lokasi &amp; Metode</th>
                    <th>Kuota &amp; Pendaftar</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwals as $index => $jadwal)
                <tr>
                    <td class="text-muted small">{{ $jadwals->firstItem() + $index }}</td>
                    <td>
                        <div class="fw-bold text-dark">{{ $jadwal->pelatihan->nama }}</div>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill" style="font-size: 0.72rem;">
                            {{ $jadwal->pelatihan->kategori?->nama ?? 'Umum' }}
                        </span>
                        <span class="badge bg-light text-secondary border rounded-pill" style="font-size: 0.72rem;">
                            {{ $jadwal->pelatihan->kode }}
                        </span>
                    </td>
                    <td>
                        <div class="fw-semibold text-dark">{{ $jadwal->mulai_pada->format('d M Y') }} s/d {{ $jadwal->selesai_pada->format('d M Y') }}</div>
                        <small class="text-muted">{{ $jadwal->mulai_pada->format('H:i') }} - {{ $jadwal->selesai_pada->format('H:i') }} WIB</small>
                    </td>
                    <td>
                        <div class="fw-medium text-dark">{{ $jadwal->instruktur?->nama ?? 'Tim Instruktur Sucofindo' }}</div>
                        <small class="text-muted">{{ $jadwal->instruktur?->instansi ?? 'Sucofindo Learning Center' }}</small>
                    </td>
                    <td>
                        <div class="text-dark small fw-medium">{{ $jadwal->lokasi?->nama ?? 'Online Zoom Meeting' }}</div>
                        <span class="badge bg-light text-secondary border" style="font-size: 0.72rem;">
                            {{ ucfirst(str_replace('_', ' ', $jadwal->metode)) }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-bold text-dark">{{ $jadwal->pengajuan_pelatihan_count }}</span>
                            <span class="text-muted small">/ {{ $jadwal->kuota }} Kuota</span>
                        </div>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('pelatihan.pengajuan.create', ['jadwal_id' => $jadwal->id]) }}" class="btn btn-sm btn-scf-gold rounded-pill px-3">
                            <i class="bi bi-send me-1"></i> Ajukan
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        Belum ada jadwal pelatihan yang aktif.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-center">
    {{ $jadwals->links('pagination::bootstrap-5') }}
</div>
@endsection
