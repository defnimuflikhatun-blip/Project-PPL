<div class="scf-card overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table scf-table align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Karyawan</th>
                    <th>Bidang Kompetensi</th>
                    <th>Tingkat Saat Ini</th>
                    <th>Tingkat Target</th>
                    <th>Status Kesenjangan (Gap)</th>
                    <th>Tanggal Penilaian</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kompetensiKaryawans as $index => $item)
                @php
                    $gap = ($item->tingkat_dibutuhkan ?? 0) - ($item->tingkat_saat_ini ?? 0);
                @endphp
                <tr>
                    <td class="text-muted small">{{ $kompetensiKaryawans->firstItem() + $index }}</td>
                    <td>
                        <div class="fw-bold text-dark">{{ $item->karyawan?->nama ?? '-' }}</div>
                        <small class="text-muted">{{ $item->karyawan?->nomor_induk }} &bull; {{ $item->karyawan?->unit_kerja }}</small>
                    </td>
                    <td>
                        <div class="fw-semibold text-dark">{{ $item->kompetensi?->nama ?? '-' }}</div>
                        <code class="text-secondary small">{{ $item->kompetensi?->kode }}</code>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height: 8px; width: 70px;">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ ($item->tingkat_saat_ini / 5) * 100 }}%"></div>
                            </div>
                            <span class="fw-bold text-dark">Level {{ $item->tingkat_saat_ini }}/5</span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height: 8px; width: 70px;">
                                <div class="progress-bar bg-warning" role="progressbar" style="width: {{ ($item->tingkat_dibutuhkan / 5) * 100 }}%"></div>
                            </div>
                            <span class="fw-bold text-dark">Level {{ $item->tingkat_dibutuhkan }}/5</span>
                        </div>
                    </td>
                    <td>
                        @if($gap <= 0)
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">
                                <i class="bi bi-check2-circle me-1"></i> Memenuhi Standar (Gap 0)
                            </span>
                        @else
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1">
                                <i class="bi bi-exclamation-triangle me-1"></i> Gap {{ $gap }} Level (Perlu Diklat)
                            </span>
                        @endif
                    </td>
                    <td class="text-muted small">
                        {{ $item->dinilai_pada?->format('d M Y') ?? '-' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-journal-x fs-1 text-secondary d-block mb-2"></i>
                        <span class="fw-semibold text-dark fs-6">Data kompetensi tidak ditemukan</span>
                        <div class="small text-muted mt-1">Tidak ada data kompetensi yang cocok dengan kata kunci pencarian.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($kompetensiKaryawans->hasPages())
    <div class="d-flex justify-content-center mb-4 pagination-container">
        {{ $kompetensiKaryawans->links('pagination::bootstrap-5') }}
    </div>
@endif
