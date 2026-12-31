@extends('layouts.app')

@section('title', 'Peserta Pelatihan')
@section('page_title', 'Daftar Peserta Pelatihan Resmi')

@section('content')
<!-- 1. Judul & 2. Deskripsi -->
<div class="mb-4">
    <h3 class="fw-bold text-dark mb-1">Peserta Pelatihan Resmi</h3>
    <p class="text-muted mb-0" style="font-size: 0.9rem;">
        Daftar karyawan yang telah disetujui penuh oleh HC Pusat dan terdaftar sebagai peserta aktif.
    </p>
</div>

<!-- 3. Kolom Pencarian (Lebar Penuh di Bawah Judul & Deskripsi, Tepat di Atas Tabel) -->
<div class="scf-card p-3 mb-4">
    <div class="input-group w-100">
        <span class="input-group-text bg-white text-muted border-end-0">
            <i class="bi bi-search"></i>
        </span>
        <input type="text"
               id="peserta-search-input"
               class="form-control border-start-0 ps-1"
               placeholder="Cari nama peserta, NIK, unit kerja, atau pelatihan..."
               value="{{ request('search', request('q')) }}"
               autocomplete="off">
    </div>
</div>

<!-- 4. Tabel Peserta Pelatihan Resmi -->
<div id="peserta-table-container">
    @include('pelatihan.partials.peserta-table')
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('peserta-search-input');
    const tableContainer = document.getElementById('peserta-table-container');

    if (!searchInput || !tableContainer) return;

    let debounceTimer = null;
    const currentJadwalId = "{{ request('jadwal_id') }}";

    function performSearch(query) {
        const url = new URL("{{ route('pelatihan.peserta.index') }}", window.location.origin);
        if (query.trim() !== '') {
            url.searchParams.set('search', query.trim());
        }
        if (currentJadwalId) {
            url.searchParams.set('jadwal_id', currentJadwalId);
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
            console.error('Error fetching peserta search results:', err);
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
