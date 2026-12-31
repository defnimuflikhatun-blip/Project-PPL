@extends('layouts.app')

@section('title', 'Analisis Kebutuhan Pelatihan')
@section('page_title', 'Analisis Kebutuhan Pelatihan (TNA)')

@section('content')
<div class="row align-items-center mb-4 g-3">
    <div class="col-md-7">
        <h3 class="fw-bold text-dark mb-1">Analisis Kebutuhan Pelatihan (TNA)</h3>
        <p class="text-muted mb-0" style="font-size: 0.9rem;">
            Identifikasi gap kompetensi dan rekomendasi program diklat untuk pemenuhan sertifikasi penugasan proyek.
        </p>
    </div>
    <div class="col-md-5 text-md-end">
        @if(auth()->user()->isHC())
        <button type="button" class="btn btn-scf-gold" data-bs-toggle="modal" data-bs-target="#modalTambahAnalisis">
            <i class="bi bi-plus-circle me-1"></i> Tentukan Kebutuhan &amp; Rekomendasi
        </button>
        @endif
    </div>
</div>

<!-- PENCARIAN TNA (LEBAR PENUH DI ATAS TABEL) -->
<div class="scf-card p-3 mb-4">
    <div class="input-group w-100">
        <span class="input-group-text bg-white text-muted border-end-0">
            <i class="bi bi-search"></i>
        </span>
        <input type="text"
               id="analisis-search-input"
               class="form-control border-start-0 ps-1"
               placeholder="Cari nama karyawan, NIK, kompetensi, prioritas, atau rekomendasi pelatihan..."
               value="{{ request('search', request('q')) }}"
               autocomplete="off">
    </div>
</div>

<div id="analisis-table-container">
    @include('sdm.partials.analisis-table')
</div>

<!-- MODAL TAMBAH TNA -->
@if(auth()->user()->isHC())
<div class="modal fade" id="modalTambahAnalisis" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-dark fs-6"><i class="bi bi-diagram-3 me-2 text-primary"></i>Tambah Analisis Kebutuhan Pelatihan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('sdm.analisis.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <!-- NAMA KARYAWAN AUTOCOMPLETE -->
                    <div class="mb-3 position-relative">
                        <label for="analisis_karyawan_search" class="form-label fw-semibold text-dark">Nama Karyawan <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-muted border-end-0"><i class="bi bi-person-search text-primary"></i></span>
                            <input type="text" id="analisis_karyawan_search" class="form-control border-start-0 ps-0" placeholder="Ketik nama karyawan atau NIK..." autocomplete="off">
                        </div>
                        <input type="hidden" name="karyawan_id" id="analisis_karyawan_id" required>

                        <!-- Dropdown Saran Autocomplete -->
                        <div id="analisis_karyawan_suggestions" class="list-group position-absolute w-100 shadow-sm border rounded-3 mt-1" style="display: none; max-height: 200px; overflow-y: auto; z-index: 1060; background: #ffffff;"></div>

                        <!-- Notifikasi Tidak Ditemukan -->
                        <div id="analisis_karyawan_not_found" class="text-danger small mt-1 fw-medium" style="display: none;">
                            <i class="bi bi-exclamation-circle me-1"></i>Karyawan tidak ditemukan
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="kompetensi_id" class="form-label fw-semibold text-dark">Kompetensi yang Dibutuhkan <span class="text-danger">*</span></label>
                        <select name="kompetensi_id" id="kompetensi_id" class="form-select" required>
                            <option value="">Pilih Kompetensi</option>
                            @foreach($allKompetensis as $k)
                                <option value="{{ $k->id }}">[{{ $k->kode }}] {{ $k->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="prioritas" class="form-label fw-semibold text-dark">Tingkat Prioritas <span class="text-danger">*</span></label>
                        <select name="prioritas" id="prioritas" class="form-select" required>
                            <option value="">Pilih Tingkat Prioritas</option>
                            <option value="rendah">Rendah - Pemenuhan berkala</option>
                            <option value="sedang">Sedang - Kebutuhan tahun berjalan</option>
                            <option value="tinggi">Tinggi - Urgent untuk penugasan proyek</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="pelatihan_id" class="form-label fw-semibold text-dark">Rekomendasi Program Pelatihan</label>
                        <select name="pelatihan_id" id="pelatihan_id" class="form-select">
                            <option value="">Pilih Program Pelatihan</option>
                            @foreach($allPelatihans as $p)
                                <option value="{{ $p->id }}">[{{ $p->kode }}] {{ $p->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="kesenjangan" class="form-label fw-semibold text-dark">Deskripsi Kesenjangan (Gap) <span class="text-danger">*</span></label>
                        <textarea name="kesenjangan" id="kesenjangan" rows="3" class="form-control" placeholder="Contoh: Belum memiliki lisensi sertifikasi inspeksi NDT Phased Array yang diwajibkan klien..." required></textarea>
                    </div>

                    <div class="mb-2">
                        <label for="rekomendasi" class="form-label fw-semibold text-dark">Rekomendasi Tambahan</label>
                        <input type="text" name="rekomendasi" id="rekomendasi" class="form-control" placeholder="Contoh: Ikut serta dalam batch sertifikasi kuartal berikutnya">
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-scf-gold px-3">Simpan TNA</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('analisis-search-input');
    const tableContainer = document.getElementById('analisis-table-container');

    if (searchInput && tableContainer) {
        let debounceTimer = null;
        const currentPrioritas = "{{ request('prioritas') }}";

        function performSearch(query) {
            const url = new URL("{{ route('sdm.analisis.index') }}", window.location.origin);
            if (query.trim() !== '') {
                url.searchParams.set('search', query.trim());
            }
            if (currentPrioritas) {
                url.searchParams.set('prioritas', currentPrioritas);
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
                console.error('Error fetching TNA search results:', err);
            });
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            const query = this.value;
            debounceTimer = setTimeout(() => {
                performSearch(query);
            }, 300);
        });
    }

    // AUTOCOMPLETE TAMBAH ANALISIS KEBUTUHAN PELATIHAN
    @if(auth()->user()->isHC())
    const karyawanData = @json($karyawanListJson);
    const aSearchInput = document.getElementById('analisis_karyawan_search');
    const aHiddenInput = document.getElementById('analisis_karyawan_id');
    const aSuggestionsList = document.getElementById('analisis_karyawan_suggestions');
    const aNotFoundEl = document.getElementById('analisis_karyawan_not_found');
    const aModalEl = document.getElementById('modalTambahAnalisis');
    const aFormEl = aModalEl ? aModalEl.querySelector('form') : null;

    if (aSearchInput && aHiddenInput && aSuggestionsList) {
        function renderSuggestions(filtered) {
            aSuggestionsList.innerHTML = '';
            if (filtered.length === 0) {
                aSuggestionsList.style.display = 'none';
                if (aNotFoundEl) aNotFoundEl.style.display = 'block';
                return;
            }

            if (aNotFoundEl) aNotFoundEl.style.display = 'none';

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

                aSuggestionsList.appendChild(item);
            });

            aSuggestionsList.style.display = 'block';
        }

        function chooseEmployee(emp) {
            aHiddenInput.value = emp.id;
            aSearchInput.value = `${emp.nama} (${emp.nomor_induk})`;
            aSuggestionsList.style.display = 'none';
            if (aNotFoundEl) aNotFoundEl.style.display = 'none';
            aSearchInput.classList.remove('is-invalid');
        }

        function clearSelection() {
            aHiddenInput.value = '';
        }

        aSearchInput.addEventListener('input', function() {
            const query = this.value.trim().toLowerCase();
            clearSelection();

            if (query.length === 0) {
                aSuggestionsList.style.display = 'none';
                if (aNotFoundEl) aNotFoundEl.style.display = 'none';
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
            if (!aSearchInput.contains(e.target) && !aSuggestionsList.contains(e.target)) {
                aSuggestionsList.style.display = 'none';
            }
        });

        if (aModalEl) {
            aModalEl.addEventListener('hidden.bs.modal', function () {
                aSearchInput.value = '';
                clearSelection();
                aSuggestionsList.style.display = 'none';
                if (aNotFoundEl) aNotFoundEl.style.display = 'none';
                aSearchInput.classList.remove('is-invalid');
            });
        }

        if (aFormEl) {
            aFormEl.addEventListener('submit', function(e) {
                if (!aHiddenInput.value) {
                    e.preventDefault();
                    if (aNotFoundEl) {
                        aNotFoundEl.textContent = 'Karyawan tidak ditemukan atau belum dipilih.';
                        aNotFoundEl.style.display = 'block';
                    }
                    aSearchInput.classList.add('is-invalid');
                    aSearchInput.focus();
                    return false;
                }
            });
        }
    }
    @endif
});
</script>
@endpush
