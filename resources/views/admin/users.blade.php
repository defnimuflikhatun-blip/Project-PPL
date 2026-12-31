@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna Sistem')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold text-dark mb-1">Manajemen Pengguna Sistem</h3>
    <p class="text-muted mb-0" style="font-size: 0.9rem;">
        Kelola akun pengguna, penugasan role (Admin, HC/HR, HC Pusat, PPT Proyek), dan profil karyawan.
    </p>
</div>

<!-- KOLOM PENCARIAN PENUH (SEJAJAR DENGAN TABEL) -->
<div class="scf-card p-3 mb-4">
    <div class="input-group w-100">
        <span class="input-group-text bg-white text-muted border-end-0 pe-2">
            <i class="bi bi-search"></i>
        </span>
        <input type="text" id="live-search-input" class="form-control border-start-0 ps-1" placeholder="Cari nama atau email pengguna..." value="{{ request('q') }}" autocomplete="off">
    </div>
</div>

<div id="users-table-container">
    @include('admin.partials.users-table')
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('live-search-input');
    const tableContainer = document.getElementById('users-table-container');

    let debounceTimer = null;

    function fetchUsers(query = '', pageUrl = null) {
        let url;
        if (pageUrl) {
            url = pageUrl;
        } else {
            const params = new URLSearchParams();
            if (query.trim() !== '') {
                params.set('q', query.trim());
            }
            url = '{{ route("admin.users") }}' + (params.toString() ? '?' + params.toString() : '');
        }

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html, application/xhtml+xml'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Gagal mengambil data pengguna');
            }
            return response.text();
        })
        .then(html => {
            tableContainer.innerHTML = html;
        })
        .catch(error => {
            console.error('Error live search:', error);
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const val = this.value;

            clearTimeout(debounceTimer);

            // Jika kosong (misalnya dihapus dengan Backspace), langsung kembalikan daftar lengkap
            if (val.trim() === '') {
                fetchUsers('');
            } else {
                // Debounce 300ms saat mengetik
                debounceTimer = setTimeout(() => {
                    fetchUsers(val);
                }, 300);
            }
        });

        // Mencegah reload penuh saat menekan tombol Enter
        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                clearTimeout(debounceTimer);
                fetchUsers(this.value);
            }
        });
    }

    // Intercept klik pagination agar memuat halaman tanpa reload penuh
    if (tableContainer) {
        tableContainer.addEventListener('click', function (e) {
            const link = e.target.closest('.pagination a');
            if (link && link.href) {
                e.preventDefault();
                fetchUsers('', link.href);
            }
        });
    }
});
</script>
@endsection
