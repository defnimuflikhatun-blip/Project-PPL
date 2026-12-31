@extends('layouts.app')

@section('title', 'Data Master')
@section('page_title', 'Pengelolaan Data Master')

@section('content')
<div class="row align-items-center mb-4 g-3">
    <div class="col-md-7">
        <h3 class="fw-bold text-dark mb-1">Pengelolaan Data Master</h3>
        <p class="text-muted mb-0" style="font-size: 0.9rem;">
            Referensi kategori pelatihan, jenis penyelenggaraan, data instruktur, lokasi diklat, dan standar kompetensi.
        </p>
    </div>
        <button type="button" class="btn btn-scf-gold me-2" data-bs-toggle="modal" data-bs-target="#modalTambahKategori">
            <i class="bi bi-plus-circle me-1"></i> Tambah Kategori
        </button>
        <button type="button" class="btn btn-scf-primary me-2" data-bs-toggle="modal" data-bs-target="#modalTambahJenis">
            <i class="bi bi-diagram-2 me-1"></i> Tambah Jenis
        </button>
        <button type="button" class="btn btn-outline-warning text-dark me-2" data-bs-toggle="modal" data-bs-target="#modalTambahKompetensiMaster">
            <i class="bi bi-award me-1"></i> Tambah Kompetensi
        </button>
        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalTambahInstruktur">
            <i class="bi bi-person-plus me-1"></i> Tambah Instruktur
        </button>
    </div>
</div>

<div class="scf-card mb-4">
    <!-- NAV TABS -->
    <ul class="nav nav-tabs px-4 pt-3 border-bottom" id="masterDataTabs" role="tablist">
        <li class="nav-item">
            <button class="nav-link {{ $tab === 'kategori' ? 'active fw-bold text-primary' : 'text-secondary' }}" id="kategori-tab" data-bs-toggle="tab" data-bs-target="#kategori-pane" type="button">
                <i class="bi bi-tags me-1"></i> Kategori Pelatihan ({{ $kategoris->count() }})
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link {{ $tab === 'jenis' ? 'active fw-bold text-primary' : 'text-secondary' }}" id="jenis-tab" data-bs-toggle="tab" data-bs-target="#jenis-pane" type="button">
                <i class="bi bi-diagram-2 me-1"></i> Jenis Pelatihan ({{ $jeniss->count() }})
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link {{ $tab === 'instruktur' ? 'active fw-bold text-primary' : 'text-secondary' }}" id="instruktur-tab" data-bs-toggle="tab" data-bs-target="#instruktur-pane" type="button">
                <i class="bi bi-person-video3 me-1"></i> Instruktur ({{ $instrukturs->count() }})
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link {{ $tab === 'lokasi' ? 'active fw-bold text-primary' : 'text-secondary' }}" id="lokasi-tab" data-bs-toggle="tab" data-bs-target="#lokasi-pane" type="button">
                <i class="bi bi-geo-alt me-1"></i> Lokasi Pelatihan ({{ $lokasis->count() }})
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link {{ $tab === 'kompetensi' ? 'active fw-bold text-primary' : 'text-secondary' }}" id="kompetensi-tab" data-bs-toggle="tab" data-bs-target="#kompetensi-pane" type="button">
                <i class="bi bi-award me-1"></i> Kompetensi ({{ $kompetensis->count() }})
            </button>
        </li>
    </ul>

    <!-- TAB CONTENTS -->
    <div class="tab-content p-4" id="masterDataTabContent">
        <!-- 1. KATEGORI -->
        <div class="tab-pane fade {{ $tab === 'kategori' ? 'show active' : '' }}" id="kategori-pane">
            <div class="table-responsive">
                <table class="table scf-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Slug</th>
                            <th>Deskripsi</th>
                            <th>Jumlah Program</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kategoris as $index => $k)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><div class="fw-bold text-dark">{{ $k->nama }}</div></td>
                            <td><code>{{ $k->slug }}</code></td>
                            <td><span class="text-muted small">{{ $k->deskripsi ?: '-' }}</span></td>
                            <td><span class="badge bg-light text-dark border">{{ $k->pelatihan_count }} Pelatihan</span></td>
                            <td><span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Aktif</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 2. JENIS PELATIHAN -->
        <div class="tab-pane fade {{ $tab === 'jenis' ? 'show active' : '' }}" id="jenis-pane">
            <div class="table-responsive">
                <table class="table scf-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Jenis Pelatihan</th>
                            <th>Slug</th>
                            <th>Deskripsi Penyelenggaraan</th>
                            <th>Jumlah Program</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jeniss as $index => $j)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><div class="fw-bold text-dark">{{ $j->nama }}</div></td>
                            <td><code>{{ $j->slug }}</code></td>
                            <td><span class="text-muted small">{{ $j->deskripsi ?: '-' }}</span></td>
                            <td><span class="badge bg-light text-dark border">{{ $j->pelatihan_count }} Program</span></td>
                            <td><span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Aktif</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 3. INSTRUKTUR -->
        <div class="tab-pane fade {{ $tab === 'instruktur' ? 'show active' : '' }}" id="instruktur-pane">
            <div class="table-responsive">
                <table class="table scf-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Instruktur</th>
                            <th>Instansi / Lembaga</th>
                            <th>Bidang Keahlian</th>
                            <th>Kontak / Telp</th>
                            <th>Jadwal Diampu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($instrukturs as $index => $ins)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><div class="fw-bold text-dark">{{ $ins->nama }}</div></td>
                            <td><span class="badge bg-light text-dark border">{{ $ins->instansi ?: 'Internal Sucofindo' }}</span></td>
                            <td><span class="text-muted small">{{ $ins->keahlian ?: '-' }}</span></td>
                            <td><span class="small text-muted">{{ $ins->kontak ?: '-' }}</span></td>
                            <td><span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ $ins->jadwal_pelatihan_count }} Batch</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 4. LOKASI PELATIHAN -->
        <div class="tab-pane fade {{ $tab === 'lokasi' ? 'show active' : '' }}" id="lokasi-pane">
            <div class="table-responsive">
                <table class="table scf-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Tempat / Gedung</th>
                            <th>Kota</th>
                            <th>Alamat Lengkap</th>
                            <th>Kapasitas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lokasis as $index => $lok)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><div class="fw-bold text-dark">{{ $lok->nama }}</div></td>
                            <td><span class="badge bg-info-subtle text-dark border border-info-subtle">{{ $lok->kota ?: 'Pusat' }}</span></td>
                            <td><span class="text-muted small">{{ $lok->alamat ?: '-' }}</span></td>
                            <td><span class="fw-bold text-dark">{{ $lok->kapasitas ? $lok->kapasitas . ' Orang' : '-' }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 5. KOMPETENSI -->
        <div class="tab-pane fade {{ $tab === 'kompetensi' ? 'show active' : '' }}" id="kompetensi-pane">
            <div class="table-responsive">
                <table class="table scf-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Standar</th>
                            <th>Nama Kompetensi</th>
                            <th>Uraian / Deskripsi Standar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kompetensis as $index => $komp)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><code>{{ $komp->kode }}</code></td>
                            <td><div class="fw-bold text-dark">{{ $komp->nama }}</div></td>
                            <td><span class="text-muted small">{{ $komp->deskripsi ?: '-' }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH KATEGORI -->
<div class="modal fade" id="modalTambahKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-dark fs-6"><i class="bi bi-tag me-2 text-primary"></i>Tambah Kategori Pelatihan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.master-data.kategori') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="kat_nama" class="form-label fw-semibold text-dark">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="kat_nama" class="form-control" placeholder="Contoh: Tata Kelola & Transformasi Digital" required>
                    </div>
                    <div class="mb-2">
                        <label for="kat_deskripsi" class="form-label fw-semibold text-dark">Deskripsi</label>
                        <textarea name="deskripsi" id="kat_deskripsi" rows="3" class="form-control" placeholder="Uraian singkat ruang lingkup materi kategori ini..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-scf-gold px-3">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH INSTRUKTUR -->
<div class="modal fade" id="modalTambahInstruktur" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-dark fs-6"><i class="bi bi-person-plus me-2 text-primary"></i>Tambah Instruktur Pelatihan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.master-data.instruktur') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="ins_nama" class="form-label fw-semibold text-dark">Nama Lengkap &amp; Gelar <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="ins_nama" class="form-control" placeholder="Contoh: Ir. Budi Santoso, IPM." required>
                    </div>
                    <div class="mb-3">
                        <label for="ins_instansi" class="form-label fw-semibold text-dark">Instansi / Lembaga</label>
                        <input type="text" name="instansi" id="ins_instansi" class="form-control" placeholder="Contoh: Sucofindo Academy / Asosiasi Ahli NDT">
                    </div>
                    <div class="mb-3">
                        <label for="ins_keahlian" class="form-label fw-semibold text-dark">Bidang Keahlian / Spesialisasi</label>
                        <input type="text" name="keahlian" id="ins_keahlian" class="form-control" placeholder="Contoh: Pressure Vessel, ISO 45001, Phased Array Ultrasonic">
                    </div>
                    <div class="mb-2">
                        <label for="ins_kontak" class="form-label fw-semibold text-dark">Kontak / No. Telepon</label>
                        <input type="text" name="kontak" id="ins_kontak" class="form-control" placeholder="Contoh: 08123456789">
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-scf-primary px-3">Simpan Instruktur</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH JENIS PELATIHAN -->
<div class="modal fade" id="modalTambahJenis" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-dark fs-6"><i class="bi bi-diagram-2 me-2 text-primary"></i>Tambah Jenis Pelatihan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.master-data.jenis') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="jen_nama" class="form-label fw-semibold text-dark">Nama Jenis Pelatihan <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="jen_nama" class="form-control" placeholder="Contoh: Sertifikasi Eksternal BNSP" required>
                    </div>
                    <div class="mb-2">
                        <label for="jen_deskripsi" class="form-label fw-semibold text-dark">Deskripsi</label>
                        <textarea name="deskripsi" id="jen_deskripsi" rows="3" class="form-control" placeholder="Penjelasan skema penyelenggaraan jenis pelatihan ini..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-scf-primary px-3">Simpan Jenis</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH KOMPETENSI MASTER -->
<div class="modal fade" id="modalTambahKompetensiMaster" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-dark fs-6"><i class="bi bi-award me-2 text-warning"></i>Tambah Standar Kompetensi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.master-data.kompetensi') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="komp_kode" class="form-label fw-semibold text-dark">Kode Kompetensi <span class="text-danger">*</span></label>
                        <input type="text" name="kode" id="komp_kode" class="form-control" placeholder="Contoh: COMP-NDT-03" required>
                    </div>
                    <div class="mb-3">
                        <label for="komp_nama" class="form-label fw-semibold text-dark">Nama Standar Kompetensi <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="komp_nama" class="form-control" placeholder="Contoh: Phased Array Ultrasonic Testing (PAUT)" required>
                    </div>
                    <div class="mb-2">
                        <label for="komp_deskripsi" class="form-label fw-semibold text-dark">Deskripsi &amp; Indikator Kinerja</label>
                        <textarea name="deskripsi" id="komp_deskripsi" rows="3" class="form-control" placeholder="Penjelasan standar keahlian dan kriteria penilaian..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-scf-gold px-3">Simpan Standar Kompetensi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
