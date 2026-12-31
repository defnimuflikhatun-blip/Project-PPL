@extends('layouts.app')

@section('title', 'Role & Hak Akses')
@section('page_title', 'Struktur Role & Matriks Hak Akses')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold text-dark mb-1">Struktur Role &amp; Hak Akses Sistem</h3>
    <p class="text-muted mb-0" style="font-size: 0.9rem;">
        Matriks pembagian wewenang 4 role utama Platform Pelatihan &amp; Pengembangan SDM PT SUCOFINDO.
    </p>
</div>

<div class="row g-4 mb-4">
    @foreach($roles as $role)
    <div class="col-lg-6">
        <div class="scf-card p-4 h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="badge badge-role-{{ $role->slug }} px-3 py-2 rounded-pill fs-6">
                    <i class="bi bi-shield-lock me-1"></i> {{ $role->name }}
                </span>
                <span class="badge bg-light text-dark border">{{ $role->users_count }} Pengguna Aktif</span>
            </div>

            <p class="text-muted small mb-3">
                {{ $role->description }}
            </p>

            <h6 class="fw-bold text-dark mb-2" style="font-size: 0.82rem; text-transform: uppercase; letter-spacing: 0.5px;">
                Cakupan Otorisasi &amp; Wewenang:
            </h6>

            @if($role->slug === 'admin')
                <ul class="list-unstyled small text-secondary mb-0">
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Akses penuh ke seluruh menu (Dashboard, Pelatihan, SDM, Admin).</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Manajemen pengguna dan penugasan role.</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Manajemen data master (Kategori, Jenis, Instruktur, Lokasi, Kompetensi).</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Pemantauan audit log dan laporan eksekutif.</li>
                </ul>
            @elseif($role->slug === 'hc')
                <ul class="list-unstyled small text-secondary mb-0">
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Mengelola profil karyawan &amp; PPT Proyek di wilayah.</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> <strong>Tahap 1 Verifikasi Pengajuan:</strong> Meninjau dan merekomendasikan pengajuan pelatihan.</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Pencatatan presensi kehadiran dan evaluasi nilai ujian.</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Input matriks kompetensi karyawan dan Analisis Kebutuhan Pelatihan (TNA).</li>
                </ul>
            @elseif($role->slug === 'hc_pusat')
                <ul class="list-unstyled small text-secondary mb-0">
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Mengelola program katalog dan alokasi jadwal pelatihan.</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> <strong>Tahap 2 Persetujuan Akhir:</strong> Menyetujui pengajuan anggaran dan kuota resmi.</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Mengesahkan peserta resmi pelatihan dan penerbitan sertifikat digital.</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Monitoring rencana pengembangan talenta SDM secara nasional.</li>
                </ul>
            @elseif($role->slug === 'ppt_proyek')
                <ul class="list-unstyled small text-secondary mb-0">
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Menjelajahi katalog pelatihan teknis dan sertifikasi inspeksi.</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Mengajukan keikutsertaan pelatihan sesuai kebutuhan proyek operasional.</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Memantau proses persetujuan dan riwayat pengajuan pelatihan sendiri.</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Mengakses dan mengunduh sertifikat kelulusan yang telah diterbitkan.</li>
                </ul>
            @endif
        </div>
    </div>
    @endforeach
</div>
@endsection
