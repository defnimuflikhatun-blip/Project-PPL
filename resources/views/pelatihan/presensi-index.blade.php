@extends('layouts.app')

@section('title', 'Presensi Peserta')
@section('page_title', 'Presensi Peserta Pelatihan')

@section('content')
<div class="row align-items-center mb-4 g-3">
    <div class="col-md-7">
        <h3 class="fw-bold text-dark mb-1">Pencatatan Presensi Peserta</h3>
        <p class="text-muted mb-0" style="font-size: 0.9rem;">
            Catat kehadiran peserta harian sebagai syarat kelulusan dan penerbitan sertifikat.
        </p>
    </div>
    <div class="col-md-5 text-md-end">
        @if(auth()->user()->isHC())
        <button type="button" class="btn btn-scf-gold" data-bs-toggle="modal" data-bs-target="#modalTambahPresensi">
            <i class="bi bi-calendar-plus me-1"></i> Catat Kehadiran Baru
        </button>
        @endif
    </div>
</div>

<div class="scf-card overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table scf-table align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Peserta</th>
                    <th>Program Pelatihan</th>
                    <th>Tanggal</th>
                    <th>Waktu Masuk</th>
                    <th>Status Kehadiran</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($presensis as $index => $presensi)
                @php
                    $karyawan = $presensi->pesertaPelatihan?->pengajuanPelatihan?->karyawan;
                    $pelatihan = $presensi->pesertaPelatihan?->pengajuanPelatihan?->jadwalPelatihan?->pelatihan;
                @endphp
                <tr>
                    <td class="text-muted small">{{ $presensis->firstItem() + $index }}</td>
                    <td>
                        <div class="fw-bold text-dark">{{ $karyawan?->nama }}</div>
                        <small class="text-muted">{{ $karyawan?->nomor_induk }}</small>
                    </td>
                    <td>
                        <div class="fw-semibold text-dark">{{ $pelatihan?->nama }}</div>
                    </td>
                    <td>
                        <span class="fw-medium text-dark">{{ $presensi->tanggal?->format('d M Y') }}</span>
                    </td>
                    <td>
                        <span class="text-muted small"><i class="bi bi-clock me-1"></i> {{ $presensi->waktu_masuk ? $presensi->waktu_masuk->format('H:i') : '-' }} WIB</span>
                    </td>
                    <td>
                        @if($presensi->status == 'hadir')
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">
                                <i class="bi bi-check-circle-fill me-1"></i> Hadir
                            </span>
                        @elseif($presensi->status == 'izin')
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-3 py-1">
                                <i class="bi bi-info-circle me-1"></i> Izin
                            </span>
                        @elseif($presensi->status == 'sakit')
                            <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle rounded-pill px-3 py-1">
                                <i class="bi bi-bandaid me-1"></i> Sakit
                            </span>
                        @else
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1">
                                <i class="bi bi-x-circle me-1"></i> Alpa
                            </span>
                        @endif
                    </td>
                    <td class="text-muted small">
                        {{ $presensi->catatan ?: '-' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-calendar-x fs-1 text-secondary d-block mb-2"></i>
                        Belum ada rekaman data presensi pelatihan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-center">
    {{ $presensis->links('pagination::bootstrap-5') }}
</div>

<!-- MODAL CATAT PRESENSI BARU -->
@if(auth()->user()->isHC())
<div class="modal fade" id="modalTambahPresensi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-dark fs-6"><i class="bi bi-calendar-check me-2 text-primary"></i>Catat Presensi Peserta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('pelatihan.presensi.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="peserta_pelatihan_id" class="form-label fw-semibold text-dark">Pilih Peserta Pelatihan <span class="text-danger">*</span></label>
                        <select name="peserta_pelatihan_id" id="peserta_pelatihan_id" class="form-select" required>
                            <option value="">-- Pilih Peserta --</option>
                            @foreach($pesertaList as $p)
                                <option value="{{ $p->id }}">
                                    {{ $p->pengajuanPelatihan?->karyawan?->nama }} — {{ $p->pengajuanPelatihan?->jadwalPelatihan?->pelatihan?->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-sm-6">
                            <label for="tanggal" class="form-label fw-semibold text-dark">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-sm-6">
                            <label for="waktu_masuk" class="form-label fw-semibold text-dark">Waktu Hadir</label>
                            <input type="time" name="waktu_masuk" id="waktu_masuk" class="form-control" value="{{ date('H:i') }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark">Status Kehadiran <span class="text-danger">*</span></label>
                        <div class="d-flex flex-wrap gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="st_hadir" value="hadir" checked>
                                <label class="form-check-label text-success fw-bold" for="st_hadir">Hadir</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="st_izin" value="izin">
                                <label class="form-check-label text-warning-emphasis fw-bold" for="st_izin">Izin</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="st_sakit" value="sakit">
                                <label class="form-check-label text-info-emphasis fw-bold" for="st_sakit">Sakit</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="st_alpa" value="alpa">
                                <label class="form-check-label text-danger fw-bold" for="st_alpa">Alpa</label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label for="catatan" class="form-label fw-semibold text-dark">Catatan (Opsional)</label>
                        <input type="text" name="catatan" id="catatan" class="form-control" placeholder="Contoh: Terlambat 10 menit karena tugas lapangan">
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-scf-gold px-3">Simpan Presensi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
