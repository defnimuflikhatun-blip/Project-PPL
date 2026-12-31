<div class="scf-card overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table scf-table align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pengguna</th>
                    <th>Alamat Email</th>
                    <th>Role Akses</th>
                    <th>Profil Karyawan</th>
                    <th>Tanggal Terdaftar</th>
                    <th class="text-end">Aksi Ubah Role</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $index => $user)
                <tr>
                    <td class="text-muted small">{{ $users->firstItem() + $index }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; font-size: 0.85rem;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div class="fw-bold text-dark">{{ $user->name }}</div>
                        </div>
                    </td>
                    <td>
                        <span class="text-dark small">{{ $user->email }}</span>
                    </td>
                    <td>
                        <span class="badge badge-role-{{ $user->role?->slug ?? 'user' }} px-3 py-1 rounded-pill">
                            {{ $user->role?->name ?? 'Belum ada role' }}
                        </span>
                    </td>
                    <td>
                        @if($user->karyawan)
                            <span class="fw-semibold text-dark small">{{ $user->karyawan->nama }}</span>
                            <div class="text-muted" style="font-size: 0.72rem;">NIK: {{ $user->karyawan->nomor_induk }} &bull; {{ $user->karyawan->unit_kerja }}</div>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                    <td class="text-muted small">
                        {{ $user->created_at->format('d M Y') }}
                    </td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalRole{{ $user->id }}">
                            <i class="bi bi-shield-shaded me-1"></i> Ganti Role
                        </button>

                        <!-- MODAL GANTI ROLE -->
                        <div class="modal fade text-start" id="modalRole{{ $user->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header bg-light">
                                        <h5 class="modal-title fw-bold text-dark fs-6">Ubah Role Pengguna</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('admin.users.role', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menyimpan perubahan role untuk pengguna ini?');">
                                        @csrf
                                        @method('PATCH')
                                        <div class="modal-body p-4">
                                            <div class="bg-light p-3 rounded-3 mb-3 border">
                                                <div class="fw-bold text-dark">{{ $user->name }}</div>
                                                <small class="text-muted">{{ $user->email }}</small>
                                            </div>

                                            <div class="mb-3">
                                                <label for="role_id_{{ $user->id }}" class="form-label fw-semibold text-dark">Pilih Role Baru</label>
                                                <select name="role_id" id="role_id_{{ $user->id }}" class="form-select" required>
                                                    @foreach($roles as $r)
                                                        <option value="{{ $r->id }}" {{ $user->role_id == $r->id ? 'selected' : '' }}>
                                                            {{ $r->name }} — {{ $r->description }}
                                                        </option>
                                                    @endforeach
                                                </select>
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
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-person-x fs-2 d-block mb-2 text-secondary"></i>
                        <span class="fw-semibold text-dark fs-6">Pengguna tidak ditemukan</span>
                        <div class="small text-muted mt-1">Tidak ada data pengguna yang cocok dengan kata kunci pencarian.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($users->hasPages())
    <div class="d-flex justify-content-center mb-4 pagination-container">
        {{ $users->links('pagination::bootstrap-5') }}
    </div>
@endif
