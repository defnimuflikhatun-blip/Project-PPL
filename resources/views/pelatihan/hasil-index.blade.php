@extends('layouts.app')

@section('title', 'Hasil Pelatihan & Sertifikat')
@section('page_title', 'Hasil Evaluasi & Sertifikat Pelatihan')

@section('content')
<div class="row align-items-center mb-4 g-3">
    <div class="col-md-7">
        <h3 class="fw-bold text-dark mb-1">Hasil Evaluasi &amp; Sertifikat</h3>
        <p class="text-muted mb-0" style="font-size: 0.9rem;">
            Rekapitulasi penilaian kelulusan, nilai evaluasi materi, dan sertifikat resmi PT SUCOFINDO.
        </p>
    </div>
    <div class="col-md-5 text-md-end">
        @if(auth()->user()->isHC())
        <button type="button" class="btn btn-scf-gold" data-bs-toggle="modal" data-bs-target="#modalInputHasil">
            <i class="bi bi-award me-1"></i> Input Nilai &amp; Terbitkan Sertifikat
        </button>
        @endif
    </div>
</div>

<!-- PENCARIAN HASIL & SERTIFIKAT -->
<div class="scf-card p-3 mb-4">
    <div class="input-group w-100">
        <span class="input-group-text bg-white text-muted border-end-0">
            <i class="bi bi-search"></i>
        </span>
        <input type="text"
               id="hasil-search-input"
               class="form-control border-start-0 ps-1"
               placeholder="Cari nama peserta, program pelatihan, nomor sertifikat, atau status kelulusan..."
               value="{{ request('q') }}"
               autocomplete="off">
    </div>
</div>

<div id="hasil-table-container">
    @include('pelatihan.partials.hasil-table')
</div>

<!-- MODAL INPUT HASIL -->
@if(auth()->user()->isHC())
<div class="modal fade" id="modalInputHasil" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-dark fs-6"><i class="bi bi-patch-check me-2 text-warning"></i>Input Nilai &amp; Terbitkan Sertifikat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('pelatihan.hasil.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3 position-relative">
                        <label for="input_cari_peserta" class="form-label fw-semibold text-dark">Nama Peserta / NIK <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-muted">
                                <i class="bi bi-person-search"></i>
                            </span>
                            <input type="text"
                                   name="nama_peserta"
                                   id="input_cari_peserta"
                                   class="form-control"
                                   placeholder="Ketik nama peserta atau NIK..."
                                   value="{{ old('nama_peserta') }}"
                                   autocomplete="off"
                                   required>
                        </div>
                        <input type="hidden" name="peserta_pelatihan_id" id="hidden_peserta_id" value="{{ old('peserta_pelatihan_id') }}">

                        <!-- Dropdown Autocomplete Suggestions -->
                        <div id="peserta_autocomplete_list" class="list-group position-absolute w-100 shadow mt-1 border" style="z-index: 1060; max-height: 220px; overflow-y: auto; display: none;"></div>

                        <div id="peserta_not_found_alert" class="alert alert-danger py-2 px-3 small mt-2 d-none">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> Peserta tidak ditemukan di database. Pastikan memilih peserta yang valid.
                        </div>

                        <small class="text-muted d-block mt-1">Ketik nama atau NIK, pilih saran dari daftar, lalu isi nilai.</small>
                    </div>

                    <div class="mb-3">
                        <label for="nilai" class="form-label fw-semibold text-dark">Nilai Ujian / Praktik (0 - 100) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" max="100" name="nilai" id="nilai" class="form-control" placeholder="Contoh: 85.50" required>
                        <small class="text-muted">Nilai &ge; 70 dinyatakan <strong>LULUS</strong> dan otomatis diterbitkan Nomor Sertifikat resmi.</small>
                    </div>

                    <div class="mb-2">
                        <label for="evaluasi" class="form-label fw-semibold text-dark">Catatan Evaluasi / Rekomendasi Instruktur</label>
                        <textarea name="evaluasi" id="evaluasi" rows="3" class="form-control" placeholder="Catatan penguasaan materi, hasil praktek lapangan, atau tindak lanjut..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-scf-gold px-3">Simpan &amp; Terbitkan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('hasil-search-input');
    const container = document.getElementById('hasil-table-container');
    let debounceTimer = null;

    function fetchHasils(query = '', pageUrl = null) {
        let url;
        if (pageUrl) {
            url = pageUrl;
        } else {
            const params = new URLSearchParams();
            if (query.trim() !== '') {
                params.set('q', query.trim());
            }
            url = '{{ route("pelatihan.hasil.index") }}' + (params.toString() ? '?' + params.toString() : '');
        }

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html, application/xhtml+xml'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Gagal memuat hasil pelatihan');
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
            console.error('Error live search hasil:', error);
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const val = this.value;
            clearTimeout(debounceTimer);

            if (val.trim() === '') {
                fetchHasils('');
            } else {
                debounceTimer = setTimeout(() => {
                    fetchHasils(val);
                }, 300);
            }
        });

        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                clearTimeout(debounceTimer);
                fetchHasils(this.value);
            }
        });
    }

    if (container) {
        container.addEventListener('click', function (e) {
            const link = e.target.closest('.pagination a');
            if (link && link.href) {
                e.preventDefault();
                fetchHasils(searchInput ? searchInput.value : '', link.href);
            }
        });
    }

    // Autocomplete Peserta
    const inputCariPeserta = document.getElementById('input_cari_peserta');
    const hiddenPesertaId = document.getElementById('hidden_peserta_id');
    const autocompleteList = document.getElementById('peserta_autocomplete_list');
    const alertNotFound = document.getElementById('peserta_not_found_alert');
    const formInputHasil = document.querySelector('#modalInputHasil form');
    const modalInputHasil = document.getElementById('modalInputHasil');

    @if(isset($pesertaTanpaHasilJson))
    const dataPeserta = @json($pesertaTanpaHasilJson);

    function selectPeserta(p) {
        if (!p) return;
        hiddenPesertaId.value = p.id;
        inputCariPeserta.value = p.nama + (p.nik ? ' (' + p.nik + ')' : '');
        alertNotFound.classList.add('d-none');
        autocompleteList.style.display = 'none';
        autocompleteList.innerHTML = '';
    }

    if (inputCariPeserta && autocompleteList) {
        inputCariPeserta.addEventListener('input', function () {
            const query = this.value.trim().toLowerCase();
            hiddenPesertaId.value = '';
            alertNotFound.classList.add('d-none');

            if (query.length === 0) {
                autocompleteList.style.display = 'none';
                autocompleteList.innerHTML = '';
                return;
            }

            const matches = dataPeserta.filter(p => {
                return (p.nama && p.nama.toLowerCase().includes(query)) ||
                       (p.nik && p.nik.toLowerCase().includes(query));
            });

            if (matches.length === 0) {
                autocompleteList.innerHTML = '<div class="list-group-item text-danger small py-2"><i class="bi bi-x-circle me-1"></i> Tidak ditemukan peserta yang cocok</div>';
                autocompleteList.style.display = 'block';
            } else {
                autocompleteList.innerHTML = '';
                matches.forEach(p => {
                    const item = document.createElement('a');
                    item.href = 'javascript:void(0)';
                    item.className = 'list-group-item list-group-item-action py-2';
                    item.innerHTML = `
                        <div class="d-flex justify-content-between align-items-center">
                            <strong class="text-dark">${p.nama}</strong>
                            <small class="badge bg-light text-muted border">${p.nik}</small>
                        </div>
                        <div class="text-primary small" style="font-size: 0.78rem;">${p.pelatihan}</div>
                    `;
                    item.addEventListener('click', function (e) {
                        e.preventDefault();
                        selectPeserta(p);
                    });
                    autocompleteList.appendChild(item);
                });
                autocompleteList.style.display = 'block';
            }
        });

        // Close autocomplete when clicking outside
        document.addEventListener('click', function (e) {
            if (!inputCariPeserta.contains(e.target) && !autocompleteList.contains(e.target)) {
                autocompleteList.style.display = 'none';
            }
        });

        if (modalInputHasil) {
            modalInputHasil.addEventListener('hidden.bs.modal', function () {
                hiddenPesertaId.value = '';
                inputCariPeserta.value = '';
                autocompleteList.style.display = 'none';
                alertNotFound.classList.add('d-none');
            });
        }

        if (formInputHasil) {
            formInputHasil.addEventListener('submit', function (e) {
                if (!hiddenPesertaId.value) {
                    const typed = inputCariPeserta.value.trim().toLowerCase();
                    const exactMatch = dataPeserta.find(p => p.nama.toLowerCase() === typed || p.nik.toLowerCase() === typed);
                    if (exactMatch) {
                        selectPeserta(exactMatch);
                    } else {
                        e.preventDefault();
                        alertNotFound.classList.remove('d-none');
                        inputCariPeserta.focus();
                    }
                }
            });
        }
    }
    @endif
});
</script>
@endsection
