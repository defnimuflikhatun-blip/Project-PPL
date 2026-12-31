@extends('layouts.app')

@section('title', 'Kompetensi Karyawan')
@section('page_title', 'Kompetensi Karyawan')

@section('content')
<div class="row align-items-center mb-4 g-3">
    <div class="col-md-7">
        <h3 class="fw-bold text-dark mb-1">Kompetensi Karyawan</h3>
        <p class="text-muted mb-0" style="font-size: 0.9rem;">
            Pemetaan tingkat kecakapan keahlian saat ini dibandingkan dengan standar yang dibutuhkan penugasan proyek.
        </p>
    </div>
    <div class="col-md-5 text-md-end">
        @if(auth()->user()->isHC())
        <button type="button" class="btn btn-scf-gold" data-bs-toggle="modal" data-bs-target="#modalTambahKompetensi">
            <i class="bi bi-plus-circle me-1"></i> Penilaian &amp; Pemetaan Kompetensi
        </button>
        @endif
    </div>
</div>

<!-- PENCARIAN KOMPETENSI -->
<div class="scf-card p-3 mb-4">
    <div class="input-group w-100">
        <span class="input-group-text bg-white text-muted border-end-0">
            <i class="bi bi-search"></i>
        </span>
        <input type="text"
               id="kompetensi-search-input"
               class="form-control border-start-0 ps-1"
               placeholder="Cari nama karyawan atau bidang kompetensi..."
               value="{{ request('q') }}"
               autocomplete="off">
    </div>
</div>

<div id="kompetensi-table-container">
    @include('sdm.partials.kompetensi-table')
</div>

<!-- MODAL TAMBAH KOMPETENSI -->
@if(auth()->user()->isHC())
<div class="modal fade" id="modalTambahKompetensi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-dark fs-6"><i class="bi bi-award me-2 text-warning"></i>Pemetaan Kompetensi Karyawan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('sdm.kompetensi.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <!-- NAMA KARYAWAN AUTOCOMPLETE -->
                    <div class="mb-3 position-relative">
                        <label for="kompetensi_karyawan_search" class="form-label fw-semibold text-dark">Nama Karyawan <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-muted border-end-0"><i class="bi bi-person-search text-warning"></i></span>
                            <input type="text" id="kompetensi_karyawan_search" class="form-control border-start-0 ps-0" placeholder="Ketik nama karyawan atau NIK..." autocomplete="off">
                        </div>
                        <input type="hidden" name="karyawan_id" id="kompetensi_karyawan_id" required>

                        <!-- Dropdown Saran Autocomplete -->
                        <div id="kompetensi_karyawan_suggestions" class="list-group position-absolute w-100 shadow-sm border rounded-3 mt-1" style="display: none; max-height: 200px; overflow-y: auto; z-index: 1060; background: #ffffff;"></div>

                        <!-- Notifikasi Tidak Ditemukan -->
                        <div id="kompetensi_karyawan_not_found" class="text-danger small mt-1 fw-medium" style="display: none;">
                            <i class="bi bi-exclamation-circle me-1"></i>Karyawan tidak ditemukan
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="kompetensi_id" class="form-label fw-semibold text-dark">Standar Kompetensi <span class="text-danger">*</span></label>
                        <select name="kompetensi_id" id="kompetensi_id" class="form-select" required>
                            <option value="">Pilih Kompetensi</option>
                            @foreach($allKompetensis as $k)
                                <option value="{{ $k->id }}">[{{ $k->kode }}] {{ $k->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-sm-6">
                            <label for="tingkat_saat_ini" class="form-label fw-semibold text-dark">Tingkat Saat Ini (1-5)</label>
                            <select name="tingkat_saat_ini" id="tingkat_saat_ini" class="form-select" required>
                                <option value="">Pilih Tingkat</option>
                                <option value="1">Level 1 - Pemula / Novice</option>
                                <option value="2">Level 2 - Dasar / Basic</option>
                                <option value="3">Level 3 - Mampu / Competent</option>
                                <option value="4">Level 4 - Mahir / Proficient</option>
                                <option value="5">Level 5 - Ahli / Expert</option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label for="tingkat_dibutuhkan" class="form-label fw-semibold text-dark">Target Jabatan (1-5)</label>
                            <select name="tingkat_dibutuhkan" id="tingkat_dibutuhkan" class="form-select" required>
                                <option value="">Target Jabatan</option>
                                <option value="1">Level 1 - Pemula</option>
                                <option value="2">Level 2 - Dasar</option>
                                <option value="3">Level 3 - Mampu</option>
                                <option value="4">Level 4 - Mahir</option>
                                <option value="5">Level 5 - Ahli</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-scf-gold px-3">Simpan Penilaian</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('kompetensi-search-input');
    const container = document.getElementById('kompetensi-table-container');
    let debounceTimer = null;

    function fetchKompetensis(query = '', pageUrl = null) {
        let url;
        if (pageUrl) {
            url = pageUrl;
        } else {
            const params = new URLSearchParams();
            if (query.trim() !== '') {
                params.set('q', query.trim());
            }
            url = '{{ route("sdm.kompetensi.index") }}' + (params.toString() ? '?' + params.toString() : '');
        }

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html, application/xhtml+xml'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Gagal memuat kompetensi karyawan');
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
            console.error('Error live search kompetensi:', error);
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const val = this.value;
            clearTimeout(debounceTimer);

            if (val.trim() === '') {
                fetchKompetensis('');
            } else {
                debounceTimer = setTimeout(() => {
                    fetchKompetensis(val);
                }, 300);
            }
        });

        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                clearTimeout(debounceTimer);
                fetchKompetensis(this.value);
            }
        });
    }

    if (container) {
        container.addEventListener('click', function (e) {
            const link = e.target.closest('.pagination a');
            if (link && link.href) {
                e.preventDefault();
                fetchKompetensis(searchInput ? searchInput.value : '', link.href);
            }
        });
    }

    // AUTOCOMPLETE PEMETAAN KOMPETENSI
    @if(auth()->user()->isHC())
    const karyawanData = @json($karyawanListJson);
    const kSearchInput = document.getElementById('kompetensi_karyawan_search');
    const kHiddenInput = document.getElementById('kompetensi_karyawan_id');
    const kSuggestionsList = document.getElementById('kompetensi_karyawan_suggestions');
    const kNotFoundEl = document.getElementById('kompetensi_karyawan_not_found');
    const kModalEl = document.getElementById('modalTambahKompetensi');
    const kFormEl = kModalEl ? kModalEl.querySelector('form') : null;

    if (kSearchInput && kHiddenInput && kSuggestionsList) {
        function renderSuggestions(filtered) {
            kSuggestionsList.innerHTML = '';
            if (filtered.length === 0) {
                kSuggestionsList.style.display = 'none';
                if (kNotFoundEl) kNotFoundEl.style.display = 'block';
                return;
            }

            if (kNotFoundEl) kNotFoundEl.style.display = 'none';

            filtered.forEach(emp => {
                const item = document.createElement('a');
                item.href = 'javascript:void(0);';
                item.className = 'list-group-item list-group-item-action d-flex justify-content-between align-items-center py-2 px-3';
                item.innerHTML = `
                    <div>
                        <div class="fw-bold text-dark mb-0">${emp.nama}</div>
                        <small class="text-muted">${emp.jabatan} &bull; ${emp.unit_kerja}</small>
                    </div>
                    <span class="badge bg-light text-primary border">${emp.nomor_induk}</span>
                `;

                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    chooseEmployee(emp);
                });

                kSuggestionsList.appendChild(item);
            });

            kSuggestionsList.style.display = 'block';
        }

        function chooseEmployee(emp) {
            kHiddenInput.value = emp.id;
            kSearchInput.value = `${emp.nama} (${emp.nomor_induk})`;
            kSuggestionsList.style.display = 'none';
            if (kNotFoundEl) kNotFoundEl.style.display = 'none';
            kSearchInput.classList.remove('is-invalid');
        }

        function clearSelection() {
            kHiddenInput.value = '';
        }

        kSearchInput.addEventListener('input', function() {
            const query = this.value.trim().toLowerCase();
            clearSelection();

            if (query.length === 0) {
                kSuggestionsList.style.display = 'none';
                if (kNotFoundEl) kNotFoundEl.style.display = 'none';
                return;
            }

            const filtered = karyawanData.filter(emp => {
                const nama = (emp.nama || '').toLowerCase();
                const nik = (emp.nomor_induk || '').toLowerCase();
                const unit = (emp.unit_kerja || '').toLowerCase();
                const jabatan = (emp.jabatan || '').toLowerCase();
                return nama.includes(query) || nik.includes(query) || unit.includes(query) || jabatan.includes(query);
            });

            renderSuggestions(filtered);
        });

        document.addEventListener('click', function(e) {
            if (!kSearchInput.contains(e.target) && !kSuggestionsList.contains(e.target)) {
                kSuggestionsList.style.display = 'none';
            }
        });

        if (kModalEl) {
            kModalEl.addEventListener('hidden.bs.modal', function () {
                kSearchInput.value = '';
                clearSelection();
                kSuggestionsList.style.display = 'none';
                if (kNotFoundEl) kNotFoundEl.style.display = 'none';
                kSearchInput.classList.remove('is-invalid');
            });
        }

        if (kFormEl) {
            kFormEl.addEventListener('submit', function(e) {
                if (!kHiddenInput.value) {
                    e.preventDefault();
                    if (kNotFoundEl) {
                        kNotFoundEl.textContent = 'Karyawan tidak ditemukan atau belum dipilih.';
                        kNotFoundEl.style.display = 'block';
                    }
                    kSearchInput.classList.add('is-invalid');
                    kSearchInput.focus();
                    return false;
                }
            });
        }
    }
    @endif
});
</script>
@endsection
