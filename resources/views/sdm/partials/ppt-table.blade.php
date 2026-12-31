<div class="scf-card overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table scf-table align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Karyawan / Personil</th>
                    <th>Nomor Induk (NIK)</th>
                    <th>Jabatan &amp; Unit Kerja</th>
                    <th>Kontak / Email</th>
                    <th>Total Pengajuan</th>
                    <th>Status Akun</th>
                </tr>
            </thead>
            <tbody>
                @forelse($karyawans as $index => $karyawan)
                <tr>
                    <td class="text-muted small">{{ $karyawans->firstItem() + $index }}</td>
                    <td>
                        <div class="fw-bold text-dark">{{ $karyawan->nama }}</div>
                        @if($karyawan->user)
                            <span class="badge badge-role-{{ $karyawan->user->role?->slug ?? 'user' }} rounded-pill" style="font-size: 0.68rem;">
                                {{ $karyawan->user->role?->name ?? 'User' }}
                            </span>
                        @else
                            <span class="badge bg-light text-muted border rounded-pill" style="font-size: 0.68rem;">Non-Login</span>
                        @endif
                    </td>
                    <td>
                        <code class="text-primary fw-semibold">{{ $karyawan->nomor_induk }}</code>
                    </td>
                    <td>
                        <div class="fw-medium text-dark">{{ $karyawan->jabatan ?? '-' }}</div>
                        <small class="text-muted">{{ $karyawan->unit_kerja ?? '-' }}</small>
                    </td>
                    <td>
                        <div class="small text-dark">{{ $karyawan->email ?? '-' }}</div>
                        <small class="text-muted">{{ $karyawan->kontak ?? '-' }}</small>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border">{{ $karyawan->pengajuan_pelatihan_count ?? $karyawan->pengajuanPelatihan->count() }} Pelatihan</span>
                    </td>
                    <td>
                        @if($karyawan->aktif)
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Aktif</span>
                        @else
                            <span class="badge bg-secondary rounded-pill">Nonaktif</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 text-secondary d-block mb-2"></i>
                        Tidak ada data karyawan / PPT Proyek yang ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-center">
    {{ $karyawans->links('pagination::bootstrap-5') }}
</div>
