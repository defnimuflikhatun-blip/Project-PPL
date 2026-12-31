<div class="scf-card overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table scf-table align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Peserta / NIK</th>
                    <th>Unit Kerja &amp; Jabatan</th>
                    <th>Program Pelatihan</th>
                    <th>Status Peserta</th>
                    <th>Tanggal Terdaftar</th>
                    <th class="text-end">Hasil &amp; Sertifikat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pesertas as $index => $peserta)
                @php
                    $karyawan = $peserta->pengajuanPelatihan?->karyawan;
                    $jadwal = $peserta->pengajuanPelatihan?->jadwalPelatihan;
                @endphp
                <tr>
                    <td class="text-muted small">{{ $pesertas->firstItem() + $index }}</td>
                    <td>
                        <div class="fw-bold text-dark">{{ $karyawan?->nama }}</div>
                        <small class="text-muted">{{ $karyawan?->nomor_induk }}</small>
                    </td>
                    <td>
                        <div class="text-dark small">{{ $karyawan?->unit_kerja }}</div>
                        <small class="text-muted">{{ $karyawan?->jabatan }}</small>
                    </td>
                    <td>
                        <div class="fw-semibold text-dark">{{ $jadwal?->pelatihan?->nama }}</div>
                        <small class="text-muted">{{ $jadwal?->mulai_pada?->format('d M Y') }} &bull; {{ $jadwal?->lokasi?->nama ?? 'Sucofindo' }}</small>
                    </td>
                    <td>
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">
                            <i class="bi bi-check-circle-fill me-1"></i> Terdaftar Aktif
                        </span>
                    </td>
                    <td class="text-muted small">
                        {{ $peserta->terdaftar_pada?->format('d M Y H:i') ?? $peserta->created_at->format('d M Y') }}
                    </td>
                    <td class="text-end">
                        @if($peserta->hasil && $peserta->hasil->status_kelulusan === 'lulus')
                            <a href="{{ route('pelatihan.sertifikat.show', $peserta->hasil->id) }}" class="btn btn-sm btn-outline-success rounded-pill px-3" target="_blank">
                                <i class="bi bi-patch-check me-1"></i> Sertifikat
                            </a>
                        @elseif($peserta->hasil)
                            <span class="badge bg-secondary-subtle text-secondary rounded-pill">Nilai: {{ $peserta->hasil->nilai }}</span>
                        @else
                            <span class="badge bg-light text-muted border">Belum dinilai</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-people fs-1 text-secondary d-block mb-2"></i>
                        Tidak ada data peserta pelatihan yang sesuai.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-center">
    {{ $pesertas->links('pagination::bootstrap-5') }}
</div>
