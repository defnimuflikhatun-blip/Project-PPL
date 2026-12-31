<div class="scf-card overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table scf-table align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pemohon / Karyawan</th>
                    <th>Program Pelatihan &amp; Jadwal</th>
                    <th>Alasan Pengajuan</th>
                    <th>Status Persetujuan</th>
                    <th>Tanggal Diajukan</th>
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
                            <i class="bi bi-calendar-event me-1"></i>
                            {{ $pengajuan->jadwalPelatihan?->mulai_pada?->format('d M Y') }} &bull;
                            {{ $pengajuan->jadwalPelatihan?->lokasi?->nama ?? 'Sucofindo' }}
                        </small>
                    </td>
                    <td>
                        <span class="text-muted small" title="{{ $pengajuan->alasan }}">
                            {{ Str::limit($pengajuan->alasan, 60, '...') }}
                        </span>
                        @if($pengajuan->catatan)
                            <div class="text-info" style="font-size: 0.75rem;">
                                <i class="bi bi-chat-left-dots me-1"></i> Catatan: {{ $pengajuan->catatan }}
                            </div>
                        @endif
                    </td>
                    <td>
                        @if($pengajuan->status == 'diajukan')
                            <span class="badge bg-warning text-dark border border-warning-subtle rounded-pill px-3 py-1">
                                <i class="bi bi-clock me-1"></i> Menunggu HC Wilayah
                            </span>
                        @elseif($pengajuan->status == 'diverifikasi_hc')
                            <span class="badge bg-info text-dark border border-info-subtle rounded-pill px-3 py-1">
                                <i class="bi bi-check2 me-1"></i> Diverifikasi HC &bull; Menunggu Pusat
                            </span>
                        @elseif($pengajuan->status == 'disetujui_pusat')
                            <span class="badge bg-success rounded-pill px-3 py-1">
                                <i class="bi bi-check-circle-fill me-1"></i> Disetujui HC Pusat (Peserta Terdaftar)
                            </span>
                        @elseif($pengajuan->status == 'ditolak_hc')
                            <span class="badge bg-danger rounded-pill px-3 py-1">
                                <i class="bi bi-x-circle me-1"></i> Ditolak oleh HC Wilayah
                            </span>
                        @elseif($pengajuan->status == 'ditolak_pusat')
                            <span class="badge bg-danger rounded-pill px-3 py-1">
                                <i class="bi bi-x-circle me-1"></i> Ditolak oleh HC Pusat
                            </span>
                        @else
                            <span class="badge bg-secondary rounded-pill px-3 py-1">{{ ucfirst($pengajuan->status) }}</span>
                        @endif
                    </td>
                    <td class="text-muted small">
                        {{ $pengajuan->created_at->format('d M Y H:i') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 text-secondary d-block mb-2"></i>
                        Tidak ada data pengajuan pelatihan yang ditemukan.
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
