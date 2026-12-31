@extends('layouts.app')

@section('title', 'Daftar Pengajuan Pelatihan')
@section('page_title', 'Pengajuan Pelatihan')

@section('content')
<div class="row align-items-center mb-4 g-3">
    <div class="col-md-7">
        <h3 class="fw-bold text-dark mb-1">Daftar Pengajuan Pelatihan</h3>
        <p class="text-muted mb-0" style="font-size: 0.9rem;">
            Pantau status verifikasi dan persetujuan pelatihan berjenjang.
        </p>
    </div>
    <div class="col-md-5 text-md-end">
        <a href="{{ route('pelatihan.pengajuan.create') }}" class="btn btn-scf-gold">
            <i class="bi bi-plus-circle me-1"></i> Buat Pengajuan Baru
        </a>
    </div>
</div>

<!-- FILTER STATUS & PENCARIAN -->
<div class="scf-card p-3 mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('pelatihan.pengajuan.index') }}" class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-3">
                Semua Status
            </a>
            <a href="{{ route('pelatihan.pengajuan.index', ['status' => 'diajukan']) }}" class="btn btn-sm {{ request('status') == 'diajukan' ? 'btn-warning text-dark' : 'btn-outline-secondary' }} rounded-pill px-3">
                Diajukan (Menunggu HC)
            </a>
            <a href="{{ route('pelatihan.pengajuan.index', ['status' => 'diverifikasi_hc']) }}" class="btn btn-sm {{ request('status') == 'diverifikasi_hc' ? 'btn-info text-dark' : 'btn-outline-secondary' }} rounded-pill px-3">
                Diverifikasi HC (Menunggu Pusat)
            </a>
            <a href="{{ route('pelatihan.pengajuan.index', ['status' => 'disetujui_pusat']) }}" class="btn btn-sm {{ request('status') == 'disetujui_pusat' ? 'btn-success' : 'btn-outline-secondary' }} rounded-pill px-3">
                Disetujui Pusat
            </a>
            <a href="{{ route('pelatihan.pengajuan.index', ['status' => 'ditolak_pusat']) }}" class="btn btn-sm {{ request('status') == 'ditolak_pusat' ? 'btn-danger' : 'btn-outline-secondary' }} rounded-pill px-3">
                Ditolak
            </a>
        </div>
        <div style="min-width: 280px; max-width: 360px;" class="ms-auto flex-grow-1 flex-md-grow-0">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white border-end-0">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text"
                       id="pengajuan-search-input"
                       class="form-control border-start-0"
                       placeholder="Cari pemohon, pelatihan, alasan, status..."
                       value="{{ request('search') }}"
                       autocomplete="off">
            </div>
        </div>
    </div>
</div>

<!-- TABEL PENGAJUAN -->
<div id="pengajuan-table-container">
    @include('pelatihan.partials.pengajuan-table')
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('pengajuan-search-input');
    const tableContainer = document.getElementById('pengajuan-table-container');

    if (!searchInput || !tableContainer) return;

    let debounceTimer = null;
    const currentStatus = "{{ request('status') }}";

    function performSearch(query) {
        const url = new URL("{{ route('pelatihan.pengajuan.index') }}", window.location.origin);
        if (query.trim() !== '') {
            url.searchParams.set('search', query.trim());
        }
        if (currentStatus) {
            url.searchParams.set('status', currentStatus);
        }

        fetch(url.toString(), {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.text())
        .then(html => {
            tableContainer.innerHTML = html;
        })
        .catch(err => {
            console.error('Error fetching pengajuan search results:', err);
        });
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        const query = this.value;
        debounceTimer = setTimeout(() => {
            performSearch(query);
        }, 300);
    });
});
</script>
@endpush
