<div class="scf-card overflow-hidden mb-4">
    <div class="scf-card-header bg-light">
        <div class="fw-bold text-dark d-flex align-items-center gap-2">
            <i class="bi bi-check2-square text-primary"></i>
            <span>Antrean Pengajuan Menunggu Tindakan</span>
        </div>
        <span class="badge bg-white text-dark border">{{ $pengajuans->total() }} Data</span>
    </div>
    <div class="table-responsive">
        <table class="table scf-table align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pemohon</th>
                    <th>Program &amp; Tanggal</th>
                    <th>Alasan Pengajuan</th>
                    <th>Status Saat Ini</th>
                    <th class="text-end">Tindakan Otorisasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengajuans as $index => $pengajuan)
                <tr>
                    <td class="text-muted small">{{ $pengajuans->firstItem() + $index }}</td>
                    <td>
                        <div class="fw-bold text-dark">{{ $pengajuan->karyawan?->nama }}</div>
                        <small class="text-muted">{{ $pengajuan->karyawan?->nomor_induk }} &bull; {{ $pengajuan->karyawan?->unit_kerja }}</small>
                    </td>
                    <td>
                        <div class="fw-semibold text-dark">{{ $pengajuan->jadwalPelatihan?->pelatihan?->nama }}</div>
                        <small class="text-muted">
                            {{ $pengajuan->jadwalPelatihan?->mulai_pada?->format('d M Y') }} &bull;
                            {{ $pengajuan->jadwalPelatihan?->lokasi?->nama ?? 'Sucofindo' }}
                        </small>
                    </td>
                    <td>
                        <span class="text-muted small" title="{{ $pengajuan->alasan }}">
                            {{ Str::limit($pengajuan->alasan, 50, '...') }}
                        </span>
                        @if($pengajuan->catatan)
                            <div class="text-secondary small" style="font-size: 0.75rem;">
                                <i class="bi bi-chat-text"></i> {{ $pengajuan->catatan }}
                            </div>
                        @endif
                    </td>
                    <td>
                        @if($pengajuan->status == 'diajukan')
                            <span class="badge bg-warning text-dark border border-warning-subtle rounded-pill">
                                Menunggu Verif HC
                            </span>
                        @elseif($pengajuan->status == 'diverifikasi_hc')
                            <span class="badge bg-info text-dark border border-info-subtle rounded-pill">
                                Menunggu Persetujuan Pusat
                            </span>
                        @elseif($pengajuan->status == 'disetujui_pusat')
                            <span class="badge bg-success rounded-pill">
                                <i class="bi bi-check-circle-fill"></i> Disetujui Penuh
                            </span>
                        @else
                            <span class="badge bg-danger rounded-pill">{{ ucfirst($pengajuan->status) }}</span>
                        @endif
                    </td>
                    <td class="text-end">
                        @php
                            $canApproveHC = ($pengajuan->status == 'diajukan' && auth()->user()->isHC());
                            $canApprovePusat = ($pengajuan->status == 'diverifikasi_hc' && auth()->user()->isHCPusat());
                        @endphp

                        @if($canApproveHC || $canApprovePusat)
                            <button type="button" class="btn btn-sm btn-scf-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalProses{{ $pengajuan->id }}">
                                <i class="bi bi-pencil-square me-1"></i> Proses Otorisasi
                            </button>
                        @elseif(in_array($pengajuan->status, ['disetujui_pusat', 'ditolak_hc', 'ditolak_pusat']))
                            <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill">
                                Selesai
                            </span>
                        @else
                            <span class="badge bg-light text-muted border px-2 py-1 rounded-pill" style="font-size: 0.75rem;">
                                Menunggu Otoritas Terkait
                            </span>
                        @endif

                        <!-- MODAL PROSES PERSETUJUAN -->
                        <div class="modal fade text-start" id="modalProses{{ $pengajuan->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header bg-light">
                                        <h5 class="modal-title fw-bold text-dark fs-6">
                                            @if($pengajuan->status == 'diajukan')
                                                Tahap 1: Verifikasi HC / HR Wilayah
                                            @else
                                                Tahap 2: Persetujuan Akhir HC Pusat
                                            @endif
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('pelatihan.persetujuan.proses', $pengajuan->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-body p-4">
                                            <div class="bg-light p-3 rounded-3 mb-3 border">
                                                <div class="fw-bold text-dark">{{ $pengajuan->karyawan?->nama }}</div>
                                                <small class="text-muted d-block">{{ $pengajuan->karyawan?->unit_kerja }}</small>
                                                <div class="mt-2 small text-primary fw-semibold">{{ $pengajuan->jadwalPelatihan?->pelatihan?->nama }}</div>
                                                <div class="text-muted small mt-1">Alasan: "{{ $pengajuan->alasan }}"</div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-semibold text-dark">Keputusan Otorisasi <span class="text-danger">*</span></label>
                                                <div class="d-flex gap-3">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="aksi" id="setuju{{ $pengajuan->id }}" value="setuju" checked>
                                                        <label class="form-check-label text-success fw-bold" for="setuju{{ $pengajuan->id }}">
                                                            <i class="bi bi-check-circle-fill me-1"></i> Setujui / Rekomendasikan
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="aksi" id="tolak{{ $pengajuan->id }}" value="tolak">
                                                        <label class="form-check-label text-danger fw-bold" for="tolak{{ $pengajuan->id }}">
                                                            <i class="bi bi-x-circle-fill me-1"></i> Tolak Pengajuan
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-2">
                                                <label for="catatan{{ $pengajuan->id }}" class="form-label fw-semibold text-dark">Catatan / Evaluasi</label>
                                                <textarea name="catatan" id="catatan{{ $pengajuan->id }}" rows="3" class="form-control" placeholder="Tuliskan catatan verifikasi atau pertimbangan anggaran..."></textarea>
                                            </div>

                                            @if($pengajuan->status == 'diverifikasi_hc')
                                                <div class="alert alert-info py-2 px-3 small rounded-3 mt-3 mb-0">
                                                    <i class="bi bi-info-circle me-1"></i> Jika disetujui HC Pusat, sistem akan secara otomatis mendaftarkan pemohon ke dalam data <strong>Peserta Pelatihan</strong> resmi.
                                                </div>
                                            @endif
                                        </div>
                                        <div class="modal-footer bg-light">
                                            <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            <button type="submit" class="btn btn-sm btn-scf-primary px-3">
                                                Simpan Keputusan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 text-secondary d-block mb-2"></i>
                        Tidak ada antrean pengajuan yang sesuai dengan pencarian atau filter.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-center">
    {{ $pengajuans->links('pagination::bootstrap-5') }}
</div>
