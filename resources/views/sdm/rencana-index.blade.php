@extends('layouts.app')

@section('title', 'Rencana Pengembangan SDM')
@section('page_title', 'Rencana Pengembangan SDM (IDP)')

@section('content')
<div class="row align-items-center mb-4 g-3">
    <div class="col-md-7">
        <h3 class="fw-bold text-dark mb-1">Rencana Pengembangan SDM (IDP)</h3>
        <p class="text-muted mb-0" style="font-size: 0.9rem;">
            Individual Development Plan (IDP) untuk peningkatan karir dan kualifikasi personil teknis PT SUCOFINDO.
        </p>
    </div>
    <div class="col-md-5 text-md-end">
        <button type="button" class="btn btn-scf-gold" data-bs-toggle="modal" data-bs-target="#modalTambahRencana">
            <i class="bi bi-plus-circle me-1"></i> Buat Target Pengembangan Baru
        </button>
    </div>
</div>

<div class="scf-card overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table scf-table align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Karyawan</th>
                    <th>Target Kompetensi &amp; Sertifikasi</th>
                    <th>Pelatihan Terkait</th>
                    <th>Periode Target</th>
                    <th>Progres &amp; Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rencanas as $index => $item)
                <tr>
                    <td class="text-muted small">{{ $rencanas->firstItem() + $index }}</td>
                    <td>
                        <div class="fw-bold text-dark">{{ $item->karyawan?->nama }}</div>
                        <small class="text-muted">{{ $item->karyawan?->unit_kerja }}</small>
                    </td>
                    <td>
                        <div class="fw-semibold text-dark">{{ $item->target_kompetensi }}</div>
                        <small class="text-muted">{{ $item->kompetensi?->nama }}</small>
                    </td>
                    <td>
                        @if($item->pelatihan)
                            <a href="{{ route('pelatihan.detail', $item->pelatihan->id) }}" class="small fw-semibold text-primary text-decoration-none">
                                {{ $item->pelatihan->nama }}
                            </a>
                        @else
                            <span class="text-muted small">Pelatihan Mandiri / Vendor</span>
                        @endif
                    </td>
                    <td>
                        <div class="small fw-medium text-dark">{{ $item->target_selesai_pada?->format('d M Y') ?? 'Berjalan' }}</div>
                        <small class="text-muted">Mulai: {{ $item->mulai_pada?->format('d M Y') ?? '-' }}</small>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <div class="progress flex-grow-1" style="height: 8px; width: 90px;">
                                <div class="progress-bar {{ $item->progres >= 100 ? 'bg-success' : 'bg-primary' }}" role="progressbar" style="width: {{ $item->progres }}%"></div>
                            </div>
                            <span class="fw-bold text-dark small">{{ $item->progres }}%</span>
                        </div>
                        @if($item->status === 'selesai')
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Selesai</span>
                        @elseif($item->status === 'berjalan')
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill">Berjalan</span>
                        @else
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill">Direncanakan</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalProgress{{ $item->id }}">
                            <i class="bi bi-sliders me-1"></i> Update Progres
                        </button>

                        <!-- MODAL UPDATE PROGRESS -->
                        <div class="modal fade text-start" id="modalProgress{{ $item->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header bg-light">
                                        <h5 class="modal-title fw-bold text-dark fs-6">Update Progres Pengembangan SDM</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('sdm.rencana.progress', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <div class="modal-body p-4">
                                            <div class="bg-light p-3 rounded-3 mb-3 border">
                                                <div class="fw-bold text-dark">{{ $item->target_kompetensi }}</div>
                                                <small class="text-muted">Karyawan: {{ $item->karyawan?->nama }}</small>
                                            </div>

                                            <div class="mb-3">
                                                <label for="progres{{ $item->id }}" class="form-label fw-semibold text-dark">
                                                    Persentase Capaian (%)
                                                </label>
                                                <input type="number" name="progres" id="progres{{ $item->id }}" min="0" max="100" class="form-control" value="{{ $item->progres }}" required>
                                            </div>

                                            <div class="mb-2">
                                                <label for="status{{ $item->id }}" class="form-label fw-semibold text-dark">Status Pelaksanaan</label>
                                                <select name="status" id="status{{ $item->id }}" class="form-select" required>
                                                    <option value="direncanakan" {{ $item->status == 'direncanakan' ? 'selected' : '' }}>Direncanakan</option>
                                                    <option value="berjalan" {{ $item->status == 'berjalan' ? 'selected' : '' }}>Sedang Berjalan</option>
                                                    <option value="selesai" {{ $item->status == 'selesai' ? 'selected' : '' }}>Selesai / Lulus Kompeten</option>
                                                    <option value="ditunda" {{ $item->status == 'ditunda' ? 'selected' : '' }}>Ditunda</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-light">
                                            <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            <button type="submit" class="btn btn-sm btn-scf-primary px-3">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        Belum ada data rencana pengembangan SDM (IDP).
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-center">
    {{ $rencanas->links('pagination::bootstrap-5') }}
</div>

<!-- MODAL TAMBAH RENCANA -->
<div class="modal fade" id="modalTambahRencana" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-dark fs-6"><i class="bi bi-journal-plus me-2 text-primary"></i>Buat Target Rencana Pengembangan SDM</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('sdm.rencana.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <!-- NAMA KARYAWAN AUTOCOMPLETE -->
                    <div class="mb-3 position-relative">
                        <label for="rencana_karyawan_search" class="form-label fw-semibold text-dark">Nama Karyawan <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-muted border-end-0"><i class="bi bi-person-search text-primary"></i></span>
                            <input type="text" id="rencana_karyawan_search" class="form-control border-start-0 ps-0" placeholder="Ketik nama karyawan atau NIK..." autocomplete="off">
                        </div>
                        <input type="hidden" name="karyawan_id" id="new_karyawan_id" required>

                        <!-- Dropdown Saran Autocomplete -->
                        <div id="rencana_karyawan_suggestions" class="list-group position-absolute w-100 shadow-sm border rounded-3 mt-1" style="display: none; max-height: 200px; overflow-y: auto; z-index: 1060; background: #ffffff;"></div>

                        <!-- Notifikasi Tidak Ditemukan -->
                        <div id="rencana_karyawan_not_found" class="text-danger small mt-1 fw-medium" style="display: none;">
                            <i class="bi bi-exclamation-circle me-1"></i>Karyawan tidak ditemukan
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="new_kompetensi_id" class="form-label fw-semibold text-dark">Standar Kompetensi <span class="text-danger">*</span></label>
                        <select name="kompetensi_id" id="new_kompetensi_id" class="form-select" required>
                            <option value="">Pilih Kompetensi</option>
                            @foreach($allKompetensis as $k)
                                <option value="{{ $k->id }}">[{{ $k->kode }}] {{ $k->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="new_target_kompetensi" class="form-label fw-semibold text-dark">Uraian Sasaran / Target Pengembangan <span class="text-danger">*</span></label>
                        <input type="text" name="target_kompetensi" id="new_target_kompetensi" class="form-control" placeholder="Contoh: Memperoleh Lisensi NDT Level II ASNT / Kemnaker RI" required>
                    </div>

                    <div class="mb-3">
                        <label for="new_pelatihan_id" class="form-label fw-semibold text-dark">Program Pelatihan Terkait (Opsional)</label>
                        <select name="pelatihan_id" id="new_pelatihan_id" class="form-select">
                            <option value="">Pilih Program Pelatihan</option>
                            @foreach($allPelatihans as $p)
                                <option value="{{ $p->id }}">[{{ $p->kode }}] {{ $p->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-sm-6">
                            <label for="new_mulai" class="form-label fw-semibold text-dark">Target Mulai</label>
                            <input type="date" name="mulai_pada" id="new_mulai" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-sm-6">
                            <label for="new_selesai" class="form-label fw-semibold text-dark">Target Selesai</label>
                            <input type="date" name="target_selesai_pada" id="new_selesai" class="form-control" value="{{ date('Y-m-d', strtotime('+3 months')) }}">
                        </div>
                    </div>

                    <div class="mb-2">
                        <label for="new_catatan" class="form-label fw-semibold text-dark">Catatan / Rencana Aksi</label>
                        <textarea name="catatan" id="new_catatan" rows="2" class="form-control" placeholder="Tahapan belajar mandiri, mentoring oleh senior engineer, dll..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-scf-gold px-3">Simpan IDP</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const karyawanData = @json($karyawanListJson);
    const searchInput = document.getElementById('rencana_karyawan_search');
    const hiddenInput = document.getElementById('new_karyawan_id');
    const suggestionsList = document.getElementById('rencana_karyawan_suggestions');
    const notFoundEl = document.getElementById('rencana_karyawan_not_found');
    const modalEl = document.getElementById('modalTambahRencana');
    const formEl = modalEl ? modalEl.querySelector('form') : null;
    const mulaiInput = document.getElementById('new_mulai');
    const selesaiInput = document.getElementById('new_selesai');

    if (!searchInput || !hiddenInput || !suggestionsList) return;

    function renderSuggestions(filtered) {
        suggestionsList.innerHTML = '';
        if (filtered.length === 0) {
            suggestionsList.style.display = 'none';
            if (notFoundEl) notFoundEl.style.display = 'block';
            return;
        }

        if (notFoundEl) notFoundEl.style.display = 'none';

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

            suggestionsList.appendChild(item);
        });

        suggestionsList.style.display = 'block';
    }

    function chooseEmployee(emp) {
        hiddenInput.value = emp.id;
        searchInput.value = `${emp.nama} (${emp.nomor_induk})`;
        suggestionsList.style.display = 'none';
        if (notFoundEl) notFoundEl.style.display = 'none';
        searchInput.classList.remove('is-invalid');
    }

    function clearSelection() {
        hiddenInput.value = '';
    }

    searchInput.addEventListener('input', function() {
        const query = this.value.trim().toLowerCase();
        clearSelection();

        if (query.length === 0) {
            suggestionsList.style.display = 'none';
            if (notFoundEl) notFoundEl.style.display = 'none';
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
        if (!searchInput.contains(e.target) && !suggestionsList.contains(e.target)) {
            suggestionsList.style.display = 'none';
        }
    });

    if (modalEl) {
        modalEl.addEventListener('hidden.bs.modal', function () {
            searchInput.value = '';
            clearSelection();
            suggestionsList.style.display = 'none';
            if (notFoundEl) notFoundEl.style.display = 'none';
            searchInput.classList.remove('is-invalid');
        });
    }

    if (formEl) {
        formEl.addEventListener('submit', function(e) {
            if (!hiddenInput.value) {
                e.preventDefault();
                if (notFoundEl) {
                    notFoundEl.textContent = 'Karyawan tidak ditemukan atau belum dipilih.';
                    notFoundEl.style.display = 'block';
                }
                searchInput.classList.add('is-invalid');
                searchInput.focus();
                return false;
            }

            // Validasi tanggal mulai dan selesai
            if (mulaiInput && selesaiInput && mulaiInput.value && selesaiInput.value) {
                if (new Date(selesaiInput.value) < new Date(mulaiInput.value)) {
                    e.preventDefault();
                    alert('Tanggal Target Selesai tidak boleh lebih awal dari Tanggal Target Mulai.');
                    selesaiInput.focus();
                    return false;
                }
            }
        });
    }
});
</script>
@endsection
