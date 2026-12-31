<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat Pelatihan - {{ $hasil->nomor_sertifikat }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #e2e8f0;
            padding: 2rem 1rem;
            color: #0f172a;
        }

        .certificate-container {
            max-width: 960px;
            margin: 0 auto;
            background: #ffffff;
            padding: 3.5rem 4rem;
            border-radius: 4px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
            position: relative;
            border: 14px solid #0A2540;
            outline: 3px solid #c69214;
            outline-offset: -8px;
        }

        .cert-header-title {
            font-family: 'Cinzel', serif;
            letter-spacing: 3px;
            color: #0A2540;
            font-weight: 700;
        }

        .cert-name {
            font-family: 'Cinzel', serif;
            font-size: 2.2rem;
            color: #0A2540;
            border-bottom: 2px solid #c69214;
            display: inline-block;
            padding: 0 2rem 0.5rem;
            margin: 1.5rem 0 1rem;
        }

        .gold-badge {
            width: 80px;
            height: 80px;
            background: radial-gradient(circle, #eab308 0%, #ca8a04 100%);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 2.2rem;
            box-shadow: 0 4px 15px rgba(202, 138, 4, 0.4);
            border: 3px solid #fef08a;
        }

        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 8rem;
            font-family: 'Cinzel', serif;
            font-weight: 800;
            color: rgba(10, 37, 64, 0.03);
            pointer-events: none;
            user-select: none;
            letter-spacing: 10px;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .certificate-container {
                box-shadow: none;
                max-width: 100%;
                border-width: 10px;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    @php
        $peserta = $hasil->pesertaPelatihan;
        $karyawan = $peserta->pengajuanPelatihan?->karyawan;
        $jadwal = $peserta->pengajuanPelatihan?->jadwalPelatihan;
        $pelatihan = $jadwal?->pelatihan;
        $instruktur = $jadwal?->instruktur;
    @endphp

    <!-- ACTION BUTTONS -->
    <div class="text-center mb-4 no-print">
        <a href="{{ route('pelatihan.hasil.index') }}" class="btn btn-outline-secondary me-2">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <button onclick="window.print()" class="btn btn-primary px-4 shadow-sm" style="background: #0A2540; border-color: #0A2540;">
            <i class="bi bi-printer me-1"></i> Cetak / Simpan PDF
        </button>
    </div>

    <!-- CERTIFICATE BODY -->
    <div class="certificate-container text-center">
        <div class="watermark">SUCOFINDO</div>

        <!-- HEADER -->
        <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
            <div class="text-start d-flex align-items-center gap-3">
                <img src="{{ asset('images/sucofindo-logo.png') }}" alt="PT SUCOFINDO" style="height: 48px; max-width: 130px; object-fit: contain;">
                <div>
                    <div class="h5 fw-bold text-dark mb-0" style="letter-spacing: 1px;">PT SUCOFINDO (PERSERO)</div>
                    <small class="text-muted">HUMAN CAPITAL &amp; LEARNING CENTER</small>
                </div>
            </div>
            <div class="gold-badge">
                <i class="bi bi-award"></i>
            </div>
            <div class="text-end">
                <small class="text-muted d-block">NOMOR REGISTRASI:</small>
                <code class="fw-bold text-dark fs-6">{{ $hasil->nomor_sertifikat }}</code>
            </div>
        </div>

        <div class="my-4">
            <h2 class="cert-header-title text-uppercase mb-1">Sertifikat Kelulusan</h2>
            <div class="text-muted small text-uppercase" style="letter-spacing: 2px;">Certificate of Completion</div>
        </div>

        <div class="text-muted mb-2">Diberikan secara resmi dan sah kepada:</div>

        <div class="cert-name">
            {{ $karyawan?->nama ?? 'Nama Karyawan' }}
        </div>

        <div class="text-muted mb-4">
            NIK: <strong>{{ $karyawan?->nomor_induk ?? '-' }}</strong> &bull; Unit Kerja: <strong>{{ $karyawan?->unit_kerja ?? '-' }}</strong>
        </div>

        <p class="text-muted mx-auto" style="max-width: 680px; line-height: 1.8;">
            Atas dedikasi, partisipasi aktif, dan kelulusan evaluasi kompetensi pada program pelatihan profesional:
        </p>

        <h4 class="fw-bold text-dark my-3 px-3 py-2 bg-light d-inline-block rounded border">
            {{ $pelatihan?->nama }}
        </h4>

        <div class="text-muted small mb-4">
            Diselenggarakan oleh PT SUCOFINDO pada tanggal <strong>{{ $jadwal?->mulai_pada?->format('d F Y') }} s/d {{ $jadwal?->selesai_pada?->format('d F Y') }}</strong><br>
            dengan total beban pembelajaran <strong>{{ $pelatihan?->durasi_jam ?? '40' }} Jam Pelajaran</strong> dan perolehan predikat <strong>KOMPETEN (Nilai: {{ $hasil->nilai }}/100)</strong>.
        </div>

        <!-- TANDA TANGAN & STEMPEL -->
        <div class="row align-items-end mt-5 pt-3">
            <div class="col-4 text-center">
                <small class="text-muted d-block mb-4">Instruktur / Lead Trainer</small>
                <div class="fw-bold text-dark border-bottom pb-1 mx-auto" style="max-width: 200px;">
                    {{ $instruktur?->nama ?? 'Ir. Hendra Wijaya, IPM.' }}
                </div>
                <small class="text-muted">Master Trainer NDT Level III</small>
            </div>
            <div class="col-4 text-center">
                <div class="p-2 border rounded d-inline-block bg-white shadow-sm mb-2">
                    <i class="bi bi-qr-code fs-1 text-dark"></i>
                </div>
                <div class="text-muted" style="font-size: 0.68rem;">VERIFIKASI DIGITAL SCF-ID: {{ substr(md5($hasil->nomor_sertifikat), 0, 10) }}</div>
            </div>
            <div class="col-4 text-center">
                <small class="text-muted d-block mb-4">Kepala HC PT SUCOFINDO</small>
                <div class="fw-bold text-dark border-bottom pb-1 mx-auto" style="max-width: 200px;">
                    Dr. Ir. R. Hartono, M.M.
                </div>
                <small class="text-muted">Kepala Divisi Human Capital</small>
            </div>
        </div>
    </div>

</body>
</html>
