@extends('layouts.app')

@section('title', 'Data PPT Proyek & Karyawan')
@section('page_title', 'Direktori PPT Proyek & Karyawan')

@section('content')
<div class="row align-items-center mb-4 g-3">
    <div class="col-md-7">
        <h3 class="fw-bold text-dark mb-1">Direktori PPT Proyek &amp; Karyawan</h3>
        <p class="text-muted mb-0" style="font-size: 0.9rem;">
            Daftar personil PPT Proyek, inspektur lapangan, analis laboratorium, dan profil karyawan PT SUCOFINDO.
        </p>
    </div>
    <div class="col-md-5 text-md-end">
        <a href="{{ route('sdm.kompetensi.index') }}" class="btn btn-outline-primary me-2">
            <i class="bi bi-award me-1"></i> Matriks Kompetensi
        </a>
        <a href="{{ route('sdm.rencana.index') }}" class="btn btn-scf-gold">
            <i class="bi bi-journal-bookmark me-1"></i> Rencana Pengembangan
        </a>
    </div>
</div>

<!-- PENCARIAN REAL-TIME FULL WIDTH -->
<div class="scf-card p-3 mb-4">
    <div class="input-group">
        <span class="input-group-text bg-white text-muted border-end-0"><i class="bi bi-search text-primary"></i></span>
        <input type="text" id="ppt-search-input" name="q" class="form-control border-start-0 ps-0" placeholder="Cari nama, NIK, unit kerja, atau jabatan personil..." value="{{ request('q') }}" autocomplete="off">
    </div>
</div>

<div id="ppt-table-container">
    @include('sdm.partials.ppt-table')
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('ppt-search-input');
    const container = document.getElementById('ppt-table-container');
    let debounceTimer = null;

    function fetchPersonnel(query = '', pageUrl = null) {
        let url;
        if (pageUrl) {
            url = pageUrl;
        } else {
            const params = new URLSearchParams();
            if (query.trim() !== '') {
                params.set('q', query.trim());
            }
            url = '{{ route("sdm.ppt.index") }}' + (params.toString() ? '?' + params.toString() : '');
        }

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html, application/xhtml+xml'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Gagal memuat data direktori');
            }
            return response.text();
        })
        .then(html => {
            if (container) {
                container.innerHTML = html;
            }
            if (!pageUrl) {
                window.history.replaceState({}, '', url);
            }
        })
        .catch(error => {
            console.error('Error live search personil:', error);
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const val = this.value;
            clearTimeout(debounceTimer);

            if (val.trim() === '') {
                fetchPersonnel('');
            } else {
                debounceTimer = setTimeout(() => {
                    fetchPersonnel(val);
                }, 250);
            }
        });

        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                clearTimeout(debounceTimer);
                fetchPersonnel(this.value);
            }
        });
    }

    if (container) {
        container.addEventListener('click', function (e) {
            const link = e.target.closest('.pagination a');
            if (link && link.href) {
                e.preventDefault();
                fetchPersonnel(searchInput ? searchInput.value : '', link.href);
            }
        });
    }
});
</script>
@endsection
