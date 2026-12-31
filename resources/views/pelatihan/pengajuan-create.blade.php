@extends('layouts.app')

@section('title', 'Form Pengajuan Pelatihan')
@section('page_title', 'Form Pengajuan Pelatihan')

@section('content')
<div class="mb-3">
    <a href="{{ route('pelatihan.pengajuan.index') }}" class="btn btn-sm btn-link text-decoration-none text-muted p-0">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pengajuan
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="scf-card p-4 p-md-5">
            <div class="d-flex align-items-center gap-3 mb-4 border-bottom pb-3">
                <div class="stat-icon primary">
                    <i class="bi bi-send-plus-fill"></i>
                </div>
                <div>
                    <h4 class="fw-bold text-dark mb-1">Form Pengajuan Pelatihan</h4>
                    <p class="text-muted small mb-0">Isi formulir pengajuan keikutsertaan program pelatihan PT SUCOFINDO.</p>
                </div>
            </div>

            <form action="{{ route('pelatihan.pengajuan.store') }}" method="POST">
                @csrf

                <!-- Pemohon / Peserta Info -->
                <div class="mb-4">
                    <label for="nama_pemohon" class="form-label fw-semibold text-dark">Nama Pemohon / Peserta <span class="text-danger">*</span></label>
                    <input type="text"
                           name="nama_pemohon"
                           id="nama_pemohon"
                           class="form-control @error('nama_pemohon') is-invalid @enderror"
                           value="{{ old('nama_pemohon', '') }}"
                           placeholder="Masukkan nama pemohon"
                           required>
                    @error('nama_pemohon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Pilihan Jadwal Pelatihan -->
                <div class="mb-4">
                    <label for="jadwal_pelatihan_id" class="form-label fw-semibold text-dark">Pilih Program &amp; Jadwal Pelatihan <span class="text-danger">*</span></label>
                    <select name="jadwal_pelatihan_id" id="jadwal_pelatihan_id" class="form-select @error('jadwal_pelatihan_id') is-invalid @enderror" required>
                        <option value="">Pilih Jadwal Tersedia</option>
                        @foreach($jadwalList as $jadwal)
                            @php
                                $terisi = $jadwal->pengajuanPelatihan ? $jadwal->pengajuanPelatihan->filter(fn($p) => in_array($p->status, ['disetujui', 'disetujui_pusat', 'selesai', 'diajukan']) || $p->peserta !== null)->count() : 0;
                                $sisaKuota = max(0, $jadwal->kuota - $terisi);
                                $isPenuh = $sisaKuota <= 0;
                            @endphp
                            <option value="{{ $jadwal->id }}"
                                    {{ (old('jadwal_pelatihan_id') == $jadwal->id || $selectedJadwalId == $jadwal->id) ? 'selected' : '' }}
                                    {{ $isPenuh ? 'disabled' : '' }}>
                                [{{ $jadwal->pelatihan->kode }}] {{ $jadwal->pelatihan->nama }} — {{ $jadwal->mulai_pada->format('d M Y') }} ({{ $jadwal->lokasi?->nama ?? 'Online' }}) - {{ $isPenuh ? 'KUOTA PENUH (Tidak Tersedia)' : 'Sisa Kuota: ' . $sisaKuota }}
                            </option>
                        @endforeach
                    </select>
                    @error('jadwal_pelatihan_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Alasan Pengajuan -->
                <div class="mb-4">
                    <label for="alasan" class="form-label fw-semibold text-dark">Alasan / Relevansi Pengajuan <span class="text-danger">*</span></label>
                    <textarea name="alasan" id="alasan" rows="4" class="form-control @error('alasan') is-invalid @enderror" placeholder="Jelaskan kebutuhan operasional proyek, kesenjangan kompetensi, atau penugasan inspeksi yang melatarbelakangi pengajuan ini..." required>{{ old('alasan') }}</textarea>
                    <small class="text-muted">Contoh: Dibutuhkan untuk penugasan proyek inspeksi pipa transmisi gas Blok Rokan atau pemenuhan sertifikasi lisensi NDT.</small>
                    @error('alasan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Catatan Tambahan -->
                <div class="mb-4">
                    <label for="catatan" class="form-label fw-semibold text-dark">Catatan Tambahan (Opsional)</label>
                    <textarea name="catatan" id="catatan" rows="2" class="form-control @error('catatan') is-invalid @enderror" placeholder="Nomor kontak darurat, koordinasi dengan Project Manager, atau catatan administrasi...">{{ old('catatan') }}</textarea>
                </div>

                <div class="border-top pt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('pelatihan.pengajuan.index') }}" class="btn btn-outline-secondary px-4">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-scf-gold px-4">
                        <i class="bi bi-send-fill me-1"></i> Kirim Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
