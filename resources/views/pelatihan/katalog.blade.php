@extends('layouts.app')

@section('title', 'Katalog Pelatihan')
@section('page_title', 'Katalog Program Pelatihan')

@section('content')
<div class="row align-items-center mb-4 g-3">
    <div class="col-md-7">
        <h3 class="fw-bold text-dark mb-1">Katalog Program Pelatihan</h3>
        <p class="text-muted mb-0" style="font-size: 0.9rem;">
            Daftar program pelatihan teknis, sertifikasi profesi inspeksi, dan manajerial PT SUCOFINDO.
        </p>
    </div>
    <div class="col-md-5 text-md-end d-flex justify-content-md-end gap-2">
        @if(auth()->user()->isAdmin() || auth()->user()->isHC())
            <button type="button" class="btn btn-scf-primary" data-bs-toggle="modal" data-bs-target="#modalTambahPelatihan">
                <i class="bi bi-plus-circle me-1"></i> Tambah Program Pelatihan
            </button>
        @endif
        @if(!auth()->user()->isAdmin())
            <a href="{{ route('pelatihan.pengajuan.create') }}" class="btn btn-scf-gold">
                <i class="bi bi-send-plus me-1"></i> Form Pengajuan Pelatihan
            </a>
        @endif
    </div>
</div>

<!-- PENCARIAN KATALOG -->
<div class="scf-card p-3 mb-4">
    <div class="input-group w-100">
        <span class="input-group-text bg-white text-muted border-end-0">
            <i class="bi bi-search"></i>
        </span>
        <input type="text"
               id="katalog-search-input"
               class="form-control border-start-0 ps-1"
               placeholder="Cari nama atau kode pelatihan..."
               value="{{ request('q') }}"
               autocomplete="off">
    </div>
</div>

<!-- CONTAINER DAFTAR KATALOG PELATIHAN -->
<div id="katalog-container">
    @include('pelatihan.partials.katalog-grid')
</div>

@if(auth()->user()->isAdmin() || auth()->user()->isHC())
<!-- MODAL TAMBAH PELATIHAN BARU -->
<div class="modal fade text-start" id="modalTambahPelatihan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-dark fs-6"><i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Program Pelatihan Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('pelatihan.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark">Nama Program Pelatihan <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" placeholder="Contoh: Sertifikasi Inspektur NDT Level II" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Kategori Pelatihan <span class="text-danger">*</span></label>
                            <select name="kategori_pelatihan_id" id="tambah_kategori_pelatihan_id" class="form-select" required>
                                <option value="">Pilih Kategori</option>
                                @foreach($kategoris as $kat)
                                    <option value="{{ $kat->id }}" {{ old('kategori_pelatihan_id') == $kat->id ? 'selected' : '' }}>{{ $kat->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Jenis Pelatihan <span class="text-danger">*</span></label>
                            <select name="jenis_pelatihan_id" id="tambah_jenis_pelatihan_id" class="form-select" required>
                                <option value="">Pilih Jenis</option>
                                @foreach($jeniss as $jen)
                                    <option value="{{ $jen->id }}" {{ old('jenis_pelatihan_id') == $jen->id ? 'selected' : '' }}>{{ $jen->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Durasi (Jam Pelajaran) <span class="text-danger">*</span></label>
                            <input type="number" name="durasi_jam" class="form-control" placeholder="Contoh: 40" min="1" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Perkiraan Biaya (Opsional)</label>
                            <input type="number" name="biaya" class="form-control" placeholder="Rp 0">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark">Deskripsi Ringkas <span class="text-danger">*</span></label>
                            <textarea name="deskripsi" rows="3" class="form-control" placeholder="Deskripsikan tujuan dan target kompetensi pelatihan..." required></textarea>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold text-dark">Silabus &amp; Pokok Bahasan</label>
                            <textarea name="silabus" rows="3" class="form-control" placeholder="Rangkuman modul dan materi pelatihan..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-scf-primary px-3">Simpan Pelatihan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('katalog-search-input');
    const container = document.getElementById('katalog-container');
    let debounceTimer = null;

    function fetchKatalog(query = '', pageUrl = null) {
        let url;
        if (pageUrl) {
            url = pageUrl;
        } else {
            const params = new URLSearchParams();
            if (query.trim() !== '') {
                params.set('q', query.trim());
            }
            url = '{{ route("pelatihan.katalog") }}' + (params.toString() ? '?' + params.toString() : '');
        }

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html, application/xhtml+xml'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Gagal memuat katalog pelatihan');
            }
            return response.text();
        })
        .then(html => {
            if (container) {
                container.innerHTML = html;
            }
            window.history.replaceState({}, '', url);
        })
        .catch(error => {
            console.error('Error live search katalog:', error);
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const val = this.value;
            clearTimeout(debounceTimer);

            // Jika kosong (misalnya dihapus dengan Backspace), langsung kembalikan daftar lengkap
            if (val.trim() === '') {
                fetchKatalog('');
            } else {
                // Debounce 300ms saat mengetik
                debounceTimer = setTimeout(() => {
                    fetchKatalog(val);
                }, 300);
            }
        });

        // Mencegah reload penuh saat menekan tombol Enter
        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                clearTimeout(debounceTimer);
                fetchKatalog(this.value);
            }
        });
    }

    // Intercept klik pagination agar memuat halaman tanpa reload penuh
    if (container) {
        container.addEventListener('click', function (e) {
            const link = e.target.closest('.pagination a');
            if (link && link.href) {
                e.preventDefault();
                fetchKatalog(searchInput ? searchInput.value : '', link.href);
            }
        });
    }
});
</script>
@endsection
