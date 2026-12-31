<div class="scf-card overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table scf-table align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Peserta</th>
                    <th>Program Pelatihan</th>
                    <th>Nilai Akhir</th>
                    <th>Status Kelulusan</th>
                    <th>Nomor Sertifikat</th>
                    <th class="text-end">Dokumen Sertifikat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($hasils as $index => $hasil)
                @php
                    $karyawan = $hasil->pesertaPelatihan?->pengajuanPelatihan?->karyawan;
                    $pelatihan = $hasil->pesertaPelatihan?->pengajuanPelatihan?->jadwalPelatihan?->pelatihan;
                @endphp
                <tr>
                    <td class="text-muted small">{{ $hasils->firstItem() + $index }}</td>
                    <td>
                        <div class="fw-bold text-dark">{{ $karyawan?->nama ?? '-' }}</div>
                        <small class="text-muted">{{ $karyawan?->nomor_induk }} &bull; {{ $karyawan?->unit_kerja }}</small>
                    </td>
                    <td>
                        <div class="fw-semibold text-dark">{{ $pelatihan?->nama ?? '-' }}</div>
                        <small class="text-muted">{{ $pelatihan?->kategori?->nama ?? '-' }}</small>
                    </td>
                    <td>
                        <span class="fs-6 fw-bold text-dark">{{ number_format($hasil->nilai, 1) }}</span>
                        <span class="text-muted small">/ 100</span>
                    </td>
                    <td>
                        @if($hasil->status_kelulusan === 'lulus')
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">
                                <i class="bi bi-patch-check-fill me-1"></i> LULUS KOMPETEN
                            </span>
                        @else
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1">
                                <i class="bi bi-x-circle me-1"></i> BELUM LULUS
                            </span>
                        @endif
                    </td>
                    <td>
                        @if($hasil->nomor_sertifikat)
                            <code class="text-primary fw-bold" style="font-size: 0.82rem;">{{ $hasil->nomor_sertifikat }}</code>
                            <div class="text-muted" style="font-size: 0.72rem;">Terbit: {{ $hasil->sertifikat_diterbitkan_pada?->format('d M Y') }}</div>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-2">
                            @if(auth()->user()->isPPTProyek())
                                <button type="button" class="btn btn-sm btn-outline-warning rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalEvaluasiPeserta{{ $hasil->id }}">
                                    <i class="bi bi-star-fill me-1"></i> {{ $hasil->evaluasi ? 'Ubah Evaluasi' : 'Isi Evaluasi' }}
                                </button>
                            @endif

                            @if($hasil->status_kelulusan === 'lulus')
                                <a href="{{ route('pelatihan.sertifikat.show', $hasil->id) }}" class="btn btn-sm btn-scf-primary rounded-pill px-3" target="_blank">
                                    <i class="bi bi-file-earmark-pdf me-1"></i> Lihat &amp; Unduh
                                </a>
                            @else
                                <button class="btn btn-sm btn-outline-secondary rounded-pill px-3" disabled>
                                    Tidak Tersedia
                                </button>
                            @endif
                        </div>

                        <!-- MODAL EVALUASI OLEH PESERTA -->
                        <div class="modal fade text-start" id="modalEvaluasiPeserta{{ $hasil->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header bg-light">
                                        <h5 class="modal-title fw-bold text-dark fs-6"><i class="bi bi-chat-heart text-warning me-2"></i>Evaluasi &amp; Umpan Balik Pelatihan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('pelatihan.evaluasi.store', $hasil->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-body p-4">
                                            <div class="bg-light p-3 rounded-3 mb-3 border">
                                                <div class="fw-bold text-dark">{{ $pelatihan?->nama }}</div>
                                                <small class="text-muted d-block">Peserta: {{ $karyawan?->nama }}</small>
                                            </div>
                                            <div class="mb-3">
                                                <label for="evaluasi_text_{{ $hasil->id }}" class="form-label fw-semibold text-dark">Ulasan &amp; Evaluasi Pelaksanaan <span class="text-danger">*</span></label>
                                                <textarea name="evaluasi" id="evaluasi_text_{{ $hasil->id }}" rows="4" class="form-control" placeholder="Bagaimana pemahaman materi, kualitas instruktur, dan fasilitas pelatihan..." required>{{ $hasil->evaluasi }}</textarea>
                                                <small class="text-muted">Umpan balik Anda sangat penting bagi peningkatan mutu diklat PT SUCOFINDO.</small>
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-light">
                                            <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            <button type="submit" class="btn btn-sm btn-scf-gold px-3">Kirim Evaluasi</button>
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
                        <i class="bi bi-patch-question fs-1 text-secondary d-block mb-2"></i>
                        <span class="fw-semibold text-dark fs-6">Data evaluasi &amp; sertifikat tidak ditemukan</span>
                        <div class="small text-muted mt-1">Tidak ada catatan hasil pelatihan yang cocok dengan kata kunci pencarian.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($hasils->hasPages())
    <div class="d-flex justify-content-center mb-4 pagination-container">
        {{ $hasils->links('pagination::bootstrap-5') }}
    </div>
@endif
