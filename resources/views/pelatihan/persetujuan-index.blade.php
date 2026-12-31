@extends('layouts.app')

@section('title', 'Persetujuan Pelatihan')
@section('page_title', 'Verifikasi & Persetujuan Pelatihan')

@section('content')
<div class="row align-items-center mb-4 g-3">
    <div class="col-md-8">
        <h3 class="fw-bold text-dark mb-1">Verifikasi &amp; Persetujuan Pelatihan</h3>
        <p class="text-muted mb-0" style="font-size: 0.9rem;">
            Otorisasi berjenjang pengajuan pelatihan (Tahap 1: Verifikasi HC Wilayah &bull; Tahap 2: Persetujuan Akhir HC Pusat).
        </p>
    </div>
    <div class="col-md-4 text-md-end">
        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill">
            <i class="bi bi-shield-check me-1"></i> Peran Anda: <strong>{{ auth()->user()->role?->name }}</strong>
        </span>
    </div>
</div>

<!-- PENCARIAN PERSETUJUAN (LEBAR PENUH DI ATAS TABEL) -->
<div class="scf-card p-3 mb-4">
    <div class="input-group w-100">
        <span class="input-group-text bg-white text-muted border-end-0">
            <i class="bi bi-search"></i>
        </span>
        <input type="text"
               id="persetujuan-search-input"
               class="form-control border-start-0 ps-1"
               placeholder="Cari nama pemohon, NIK, program pelatihan, atau status pengajuan..."
               value="{{ request('search', request('q')) }}"
               autocomplete="off">
    </div>
</div>

<div id="persetujuan-table-container">
    @include('pelatihan.partials.persetujuan-table')
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('persetujuan-search-input');
    const tableContainer = document.getElementById('persetujuan-table-container');

    if (!searchInput || !tableContainer) return;

    let debounceTimer = null;
    const currentFilterStatus = "{{ request('filter_status') }}";

    function performSearch(query) {
        const url = new URL("{{ route('pelatihan.persetujuan.index') }}", window.location.origin);
        if (query.trim() !== '') {
            url.searchParams.set('search', query.trim());
        }
        if (currentFilterStatus) {
            url.searchParams.set('filter_status', currentFilterStatus);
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
            console.error('Error fetching persetujuan search results:', err);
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
