@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Terpadu')

@section('content')
<!-- Header Sambutan Dashboard -->
<div class="row align-items-center mb-4 g-3">
    <div class="col-md-7">
        <h3 class="fw-bold text-dark mb-1">
            Selamat Datang, {{ auth()->user()->name }}! 👋
        </h3>
        <p class="text-muted mb-0" style="font-size: 0.9rem;">
            @if($roleSlug === 'ppt_proyek')
                Portal Pelatihan &amp; Pengembangan Kompetensi Personil Proyek PT SUCOFINDO.
            @elseif($roleSlug === 'hc')
                Dashboard Pengelolaan Operasional Pelatihan &amp; Manajemen Karyawan HC/HR Wilayah.
            @elseif($roleSlug === 'hc_pusat')
                Dashboard Eksekutif Pemantauan Program &amp; Persetujuan Akhir Pelatihan Nasional.
            @elseif($roleSlug === 'admin')
                Panel Pengendalian Sistem, Tata Kelola Akun, dan Integritas Basis Data Master.
            @else
                Ringkasan data real-time Platform Pelatihan &amp; Pengembangan SDM PT SUCOFINDO.
            @endif
        </p>
    </div>
    <div class="col-md-5 text-md-end">
        <span class="badge badge-role-{{ $roleSlug }} px-3 py-2 shadow-sm rounded-pill" style="font-size: 0.82rem;">
            <i class="bi bi-shield-check me-1"></i> {{ auth()->user()->role?->name ?? 'User' }}
        </span>
    </div>
</div>

<!-- KONTEN DINAMIS SESUAI ROLE LOGIN -->
@if($roleSlug === 'ppt_proyek')
    @include('dashboard.ptt')
@elseif($roleSlug === 'hc')
    @include('dashboard.hc')
@elseif($roleSlug === 'hc_pusat')
    @include('dashboard.hc-pusat')
@elseif($roleSlug === 'admin')
    @include('dashboard.admin')
@else
    <div class="alert alert-info">
        Role Anda belum dikonfigurasikan dengan tampilan dashboard khusus. Silakan hubungi Administrator Sistem.
    </div>
@endif

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Styling default Chart.js
    Chart.defaults.font.family = "'Inter', 'Plus Jakarta Sans', sans-serif";
    Chart.defaults.color = '#64748b';

    // 1. Chart Peserta Bulanan (Role: HC / HR)
    const ctxPeserta = document.getElementById('chartPesertaBulanan');
    if (ctxPeserta) {
        new Chart(ctxPeserta, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartPesertaBulanLabels ?? []) !!},
                datasets: [{
                    label: 'Peserta Terdaftar',
                    data: {!! json_encode($chartPesertaBulanCounts ?? []) !!},
                    backgroundColor: 'rgba(0, 102, 204, 0.75)',
                    borderColor: '#0066cc',
                    borderWidth: 1.5,
                    borderRadius: 6,
                    maxBarThickness: 38
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0A2540',
                        padding: 10,
                        cornerRadius: 8
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

    // 2. Chart Status Pelatihan (Role: HC / HR)
    const ctxStatusPelatihan = document.getElementById('chartStatusPelatihan');
    if (ctxStatusPelatihan) {
        new Chart(ctxStatusPelatihan, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($chartPelatihanStatusLabels ?? []) !!},
                datasets: [{
                    data: {!! json_encode($chartPelatihanStatusCounts ?? []) !!},
                    backgroundColor: ['#f59e0b', '#10b981', '#0ea5e9'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 12, font: { size: 11 } }
                    }
                }
            }
        });
    }

    // 3. Chart Peserta per Unit Kerja (Role: HC Pusat)
    const ctxUnit = document.getElementById('chartPesertaUnit');
    if (ctxUnit) {
        new Chart(ctxUnit, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartUnitLabels ?? []) !!},
                datasets: [{
                    label: 'Jumlah Peserta',
                    data: {!! json_encode($chartUnitCounts ?? []) !!},
                    backgroundColor: [
                        'rgba(10, 37, 64, 0.85)',
                        'rgba(0, 102, 204, 0.8)',
                        'rgba(14, 165, 233, 0.8)',
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(245, 158, 11, 0.8)'
                    ],
                    borderRadius: 6,
                    maxBarThickness: 42
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });
    }

    // 4. Chart Kelulusan Peserta (Role: HC Pusat)
    const ctxKelulusan = document.getElementById('chartKelulusanPeserta');
    if (ctxKelulusan) {
        new Chart(ctxKelulusan, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($chartKelulusanLabels ?? []) !!},
                datasets: [{
                    data: {!! json_encode($chartKelulusanCounts ?? []) !!},
                    backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }

    // 5. Chart Distribusi Role (Role: Admin)
    const ctxRole = document.getElementById('chartRoleDistribusi');
    if (ctxRole) {
        new Chart(ctxRole, {
            type: 'pie',
            data: {
                labels: {!! json_encode($chartRoleLabels ?? []) !!},
                datasets: [{
                    data: {!! json_encode($chartRoleCounts ?? []) !!},
                    backgroundColor: ['#ef4444', '#0284c7', '#f59e0b', '#10b981'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }
});
</script>
@endsection
