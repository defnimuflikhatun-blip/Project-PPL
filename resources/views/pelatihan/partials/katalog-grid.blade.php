<!-- GRID DAFTAR PELATIHAN -->
<div class="row g-4 mb-4">
    @forelse($pelatihans as $pelatihan)
    <div class="col-lg-4 col-md-6">
        <div class="scf-card h-100 d-flex flex-column p-4 position-relative">
            <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1" style="font-size: 0.75rem;">
                    {{ $pelatihan->kategori?->nama ?? 'Kategori Umum' }}
                </span>
                <span class="badge bg-secondary-subtle text-secondary rounded-pill" style="font-size: 0.72rem;">
                    {{ $pelatihan->kode }}
                </span>
            </div>

            <h5 class="fw-bold text-dark mb-2" style="line-height: 1.4;">
                <a href="{{ route('pelatihan.detail', $pelatihan->id) }}" class="text-dark text-decoration-none hover-primary">
                    {{ $pelatihan->nama }}
                </a>
            </h5>

            <p class="text-muted small mb-3 flex-grow-1" style="line-height: 1.5;">
                {{ Str::limit($pelatihan->deskripsi, 120, '...') }}
            </p>

            <div class="border-top pt-3 mt-auto">
                <div class="d-flex align-items-center justify-content-between text-muted small mb-3">
                    <div>
                        <i class="bi bi-clock me-1 text-primary"></i>
                        <span>{{ $pelatihan->durasi_jam ?? '40' }} Jam Pelajaran</span>
                    </div>
                    <div>
                        <i class="bi bi-tag me-1 text-warning"></i>
                        <span>{{ $pelatihan->jenis?->nama ?? 'In-House' }}</span>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('pelatihan.detail', $pelatihan->id) }}" class="btn btn-outline-primary btn-sm flex-grow-1 rounded-pill">
                        <i class="bi bi-info-circle me-1"></i> Detail &amp; Jadwal
                    </a>
                    @if(auth()->user()->isAdmin() || auth()->user()->isHC())
                        <button type="button" class="btn btn-sm btn-outline-warning rounded-pill px-2" title="Edit Pelatihan" data-bs-toggle="modal" data-bs-target="#modalEditPelatihan{{ $pelatihan->id }}">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form action="{{ route('pelatihan.destroy', $pelatihan->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pelatihan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2" title="Hapus Pelatihan">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    @endif
                    @if($pelatihan->jadwal_pelatihan_count > 0 && !auth()->user()->isHC() && !auth()->user()->isAdmin())
                        <a href="{{ route('pelatihan.pengajuan.create', ['jadwal_id' => $pelatihan->jadwalPelatihan->first()->id]) }}" class="btn btn-scf-gold btn-sm rounded-pill px-3" title="Ajukan">
                            <i class="bi bi-send"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        @if(auth()->user()->isAdmin() || auth()->user()->isHC())
        <!-- MODAL EDIT PELATIHAN -->
        <div class="modal fade text-start" id="modalEditPelatihan{{ $pelatihan->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title fw-bold text-dark fs-6"><i class="bi bi-pencil-square me-2 text-primary"></i>Edit Program Pelatihan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('pelatihan.update', $pelatihan->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body p-4">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold text-dark">Nama Program Pelatihan <span class="text-danger">*</span></label>
                                    <input type="text" name="nama" class="form-control" value="{{ $pelatihan->nama }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-dark">Kategori Pelatihan <span class="text-danger">*</span></label>
                                    <select name="kategori_pelatihan_id" class="form-select" required>
                                        @foreach($kategoris as $kat)
                                            <option value="{{ $kat->id }}" {{ $pelatihan->kategori_pelatihan_id == $kat->id ? 'selected' : '' }}>{{ $kat->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-dark">Jenis Pelatihan <span class="text-danger">*</span></label>
                                    <select name="jenis_pelatihan_id" class="form-select" required>
                                        @foreach($jeniss as $jen)
                                            <option value="{{ $jen->id }}" {{ $pelatihan->jenis_pelatihan_id == $jen->id ? 'selected' : '' }}>{{ $jen->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-dark">Durasi (Jam Pelajaran) <span class="text-danger">*</span></label>
                                    <input type="number" name="durasi_jam" class="form-control" value="{{ $pelatihan->durasi_jam }}" min="1" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-dark">Status Pelatihan <span class="text-danger">*</span></label>
                                    <select name="status" class="form-select" required>
                                        <option value="aktif" {{ $pelatihan->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                        <option value="nonaktif" {{ $pelatihan->status == 'nonaktif' ? 'selected' : '' }}>Non-Aktif</option>
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold text-dark">Deskripsi Ringkas <span class="text-danger">*</span></label>
                                    <textarea name="deskripsi" rows="3" class="form-control" required>{{ $pelatihan->deskripsi }}</textarea>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold text-dark">Silabus &amp; Pokok Bahasan</label>
                                    <textarea name="silabus" rows="3" class="form-control">{{ $pelatihan->silabus }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-sm btn-scf-primary px-3">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif
    </div>
    @empty
    <div class="col-12">
        <div class="scf-card p-5 text-center text-muted">
            <i class="bi bi-journal-x fs-1 text-secondary mb-2 d-block"></i>
            <h5 class="fw-bold text-dark">Pelatihan tidak ditemukan</h5>
            <p class="small text-muted mb-0">Tidak ada data program pelatihan yang cocok dengan kata kunci pencarian.</p>
        </div>
    </div>
    @endforelse
</div>

<!-- PAGINATION -->
@if($pelatihans->hasPages())
<div class="d-flex justify-content-center mb-4 pagination-container">
    {{ $pelatihans->links('pagination::bootstrap-5') }}
</div>
@endif
