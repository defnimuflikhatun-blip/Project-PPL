<div class="scf-card overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table scf-table align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Karyawan</th>
                    <th>Kompetensi Terkait</th>
                    <th>Prioritas</th>
                    <th>Analisis Kesenjangan (Gap)</th>
                    <th>Rekomendasi Pelatihan</th>
                    <th>Dibuat Oleh</th>
                </tr>
            </thead>
            <tbody>
                @forelse($analisisList as $index => $item)
                <tr>
                    <td class="text-muted small">{{ $analisisList->firstItem() + $index }}</td>
                    <td>
                        <div class="fw-bold text-dark">{{ $item->karyawan?->nama }}</div>
                        <small class="text-muted">{{ $item->karyawan?->unit_kerja }}</small>
                    </td>
                    <td>
                        <div class="fw-semibold text-dark">{{ $item->kompetensi?->nama }}</div>
                        <code class="text-secondary small">{{ $item->kompetensi?->kode }}</code>
                    </td>
                    <td>
                        @if($item->prioritas === 'tinggi')
                            <span class="badge bg-danger rounded-pill px-3 py-1">Tinggi</span>
                        @elseif($item->prioritas === 'sedang')
                            <span class="badge bg-warning text-dark border border-warning-subtle rounded-pill px-3 py-1">Sedang</span>
                        @else
                            <span class="badge bg-secondary rounded-pill px-3 py-1">Rendah</span>
                        @endif
                    </td>
                    <td>
                        <span class="text-dark small" style="line-height: 1.5;">{{ $item->kesenjangan }}</span>
                    </td>
                    <td>
                        @if($item->pelatihan)
                            <a href="{{ route('pelatihan.detail', $item->pelatihan->id) }}" class="fw-semibold text-primary text-decoration-none small">
                                <i class="bi bi-journal-check me-1"></i> {{ $item->pelatihan->nama }}
                            </a>
                        @else
                            <span class="text-muted small">{{ $item->rekomendasi ?: 'Belum ditentukan' }}</span>
                        @endif
                    </td>
                    <td class="text-muted small">
                        {{ $item->pembuat?->name ?? 'Tim HC' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        Belum ada data analisis kebutuhan pelatihan (TNA) yang sesuai.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-center">
    {{ $analisisList->links('pagination::bootstrap-5') }}
</div>
