<?php

namespace App\Http\Controllers;

use App\Models\HasilPelatihan;
use App\Models\JadwalPelatihan;
use App\Models\PesertaPelatihan;
use App\Models\PresensiPelatihan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PesertaPresensiController extends Controller
{
    /**
     * Daftar Peserta Pelatihan yang telah resmi terdaftar.
     */
    public function pesertaIndex(Request $request): View|string
    {
        $user = Auth::user();
        $query = PesertaPelatihan::with([
            'pengajuanPelatihan.karyawan',
            'pengajuanPelatihan.jadwalPelatihan.pelatihan.kategori',
            'pengajuanPelatihan.jadwalPelatihan.lokasi',
            'hasil',
        ]);

        if ($user->isPPTProyek() && $user->karyawan) {
            $karyawanId = $user->karyawan->id;
            $query->whereHas('pengajuanPelatihan', function ($q) use ($karyawanId) {
                $q->where('karyawan_id', $karyawanId);
            });
        }

        if ($request->filled('jadwal_id')) {
            $query->whereHas('pengajuanPelatihan', function ($q) use ($request) {
                $q->where('jadwal_pelatihan_id', $request->jadwal_id);
            });
        }

        if ($request->filled('search') || $request->filled('q')) {
            $search = trim((string) ($request->search ?? $request->q));
            $query->where(function ($q) use ($search) {
                $q->whereHas('pengajuanPelatihan.karyawan', function ($qk) use ($search) {
                    $qk->where('nama', 'like', "%{$search}%")
                        ->orWhere('nomor_induk', 'like', "%{$search}%")
                        ->orWhere('unit_kerja', 'like', "%{$search}%")
                        ->orWhere('jabatan', 'like', "%{$search}%");
                })
                    ->orWhereHas('pengajuanPelatihan.jadwalPelatihan.pelatihan', function ($qp) use ($search) {
                        $qp->where('nama', 'like', "%{$search}%")
                            ->orWhere('kode', 'like', "%{$search}%");
                    });
            });
        }

        $pesertas = $query->latest('terdaftar_pada')->paginate(10)->withQueryString();
        $jadwalList = JadwalPelatihan::with('pelatihan')->orderBy('mulai_pada')->get();

        if ($request->ajax()) {
            return view('pelatihan.partials.peserta-table', compact('pesertas'))->render();
        }

        return view('pelatihan.peserta-index', compact('pesertas', 'jadwalList'));
    }

    /**
     * Halaman Presensi Peserta Pelatihan.
     */
    public function presensiIndex(Request $request): View
    {
        $user = Auth::user();
        $query = PresensiPelatihan::with([
            'pesertaPelatihan.pengajuanPelatihan.karyawan',
            'pesertaPelatihan.pengajuanPelatihan.jadwalPelatihan.pelatihan',
        ]);

        if ($user->isPPTProyek() && $user->karyawan) {
            $karyawanId = $user->karyawan->id;
            $query->whereHas('pesertaPelatihan.pengajuanPelatihan', function ($q) use ($karyawanId) {
                $q->where('karyawan_id', $karyawanId);
            });
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        $presensis = $query->latest('tanggal')->paginate(10)->withQueryString();

        // Daftar peserta untuk form catat presensi baru
        $pesertaList = PesertaPelatihan::with([
            'pengajuanPelatihan.karyawan',
            'pengajuanPelatihan.jadwalPelatihan.pelatihan',
        ])->get();

        return view('pelatihan.presensi-index', compact('presensis', 'pesertaList'));
    }

    /**
     * Simpan data presensi peserta.
     */
    public function presensiStore(Request $request): RedirectResponse
    {
        $request->validate([
            'peserta_pelatihan_id' => ['required', 'exists:peserta_pelatihan,id'],
            'tanggal' => ['required', 'date'],
            'status' => ['required', 'in:hadir,izin,sakit,alpa'],
            'waktu_masuk' => ['nullable', 'date_format:H:i'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ], [
            'peserta_pelatihan_id.required' => 'Pilih peserta pelatihan.',
            'tanggal.required' => 'Tanggal presensi wajib diisi.',
            'status.required' => 'Pilih status kehadiran.',
        ]);

        PresensiPelatihan::updateOrCreate(
            [
                'peserta_pelatihan_id' => $request->peserta_pelatihan_id,
                'tanggal' => $request->tanggal,
            ],
            [
                'status' => $request->status,
                'waktu_masuk' => $request->waktu_masuk ?: now()->format('H:i'),
                'catatan' => $request->catatan,
            ]
        );

        return back()->with('success', 'Presensi peserta berhasil dicatat!');
    }

    /**
     * Halaman Hasil Pelatihan & Sertifikat.
     */
    public function hasilIndex(Request $request): View
    {
        $user = Auth::user();
        $query = HasilPelatihan::with([
            'pesertaPelatihan.pengajuanPelatihan.karyawan',
            'pesertaPelatihan.pengajuanPelatihan.jadwalPelatihan.pelatihan.kategori',
        ]);

        if ($user->isPPTProyek()) {
            if ($user->karyawan) {
                $karyawanId = $user->karyawan->id;
                $query->whereHas('pesertaPelatihan.pengajuanPelatihan', function ($q) use ($karyawanId) {
                    $q->where('karyawan_id', $karyawanId);
                });
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($request->filled('q')) {
            $search = trim($request->q);
            $query->where(function ($q) use ($search) {
                $q->where('nomor_sertifikat', 'like', "%{$search}%")
                    ->orWhere('status_kelulusan', 'like', "%{$search}%")
                    ->orWhereHas('pesertaPelatihan.pengajuanPelatihan.karyawan', function ($qk) use ($search) {
                        $qk->where('nama', 'like', "%{$search}%")
                            ->orWhere('nomor_induk', 'like', "%{$search}%");
                    })
                    ->orWhereHas('pesertaPelatihan.pengajuanPelatihan.jadwalPelatihan.pelatihan', function ($qp) use ($search) {
                        $qp->where('nama', 'like', "%{$search}%")
                            ->orWhere('kode', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status_kelulusan')) {
            $query->where('status_kelulusan', $request->status_kelulusan);
        }

        $hasils = $query->latest()->paginate(10)->withQueryString();

        if ($request->ajax()) {
            return view('pelatihan.partials.hasil-table', compact('hasils'));
        }

        // Peserta yang belum memiliki input hasil pelatihan (untuk form input)
        $pesertaTanpaHasil = PesertaPelatihan::whereDoesntHave('hasil')
            ->with([
                'pengajuanPelatihan.karyawan',
                'pengajuanPelatihan.jadwalPelatihan.pelatihan',
            ])
            ->get();

        $pesertaTanpaHasilJson = $pesertaTanpaHasil->map(function ($p) {
            return [
                'id' => $p->id,
                'nama' => $p->pengajuanPelatihan?->karyawan?->nama ?? '',
                'nik' => $p->pengajuanPelatihan?->karyawan?->nomor_induk ?? '',
                'pelatihan' => $p->pengajuanPelatihan?->jadwalPelatihan?->pelatihan?->nama ?? '',
                'unit' => $p->pengajuanPelatihan?->karyawan?->unit_kerja ?? '',
            ];
        })->values();

        return view('pelatihan.hasil-index', compact('hasils', 'pesertaTanpaHasil', 'pesertaTanpaHasilJson'));
    }

    /**
     * Input nilai, evaluasi, dan terbitkan sertifikat pelatihan.
     */
    public function hasilStore(Request $request): RedirectResponse
    {
        $request->validate([
            'nilai' => ['required', 'numeric', 'min:0', 'max:100'],
            'evaluasi' => ['nullable', 'string', 'max:1000'],
        ], [
            'nilai.required' => 'Nilai ujian atau praktik wajib diisi.',
            'nilai.min' => 'Nilai minimal adalah 0.',
            'nilai.max' => 'Nilai maksimal adalah 100.',
        ]);

        $pesertaId = $request->peserta_pelatihan_id;

        // Jika ID belum terisi dari klik autocomplete, cari berdasarkan nama atau NIK yang diketik
        if (! $pesertaId && $request->filled('nama_peserta')) {
            $search = trim($request->nama_peserta);
            $foundPeserta = PesertaPelatihan::whereHas('pengajuanPelatihan.karyawan', function ($qk) use ($search) {
                $qk->where('nama', $search)
                    ->orWhere('nomor_induk', $search);
            })->first();

            if ($foundPeserta) {
                $pesertaId = $foundPeserta->id;
            }
        }

        if (! $pesertaId) {
            return back()->withInput()->with('error', 'Peserta tidak ditemukan. Pastikan mengetik dan memilih peserta yang valid dari data resmi.');
        }

        $peserta = PesertaPelatihan::with('hasil')->find($pesertaId);
        if (! $peserta) {
            return back()->withInput()->with('error', 'Data peserta pelatihan tidak ditemukan.');
        }

        if ($peserta->hasil) {
            return back()->withInput()->with('error', 'Peserta ini sudah memiliki hasil evaluasi dan sertifikat.');
        }

        $statusKelulusan = ($request->nilai >= 70) ? 'lulus' : 'tidak_lulus';
        $nomorSertifikat = null;
        $tglTerbit = null;

        if ($statusKelulusan === 'lulus') {
            $randomCode = strtoupper(Str::random(4));
            $nomorSertifikat = 'CERT/SCF/'.date('Y').'/'.$randomCode.'-'.str_pad((string) $pesertaId, 4, '0', STR_PAD_LEFT);
            $tglTerbit = now();
        }

        HasilPelatihan::updateOrCreate(
            ['peserta_pelatihan_id' => $pesertaId],
            [
                'nilai' => $request->nilai,
                'status_kelulusan' => $statusKelulusan,
                'nomor_sertifikat' => $nomorSertifikat,
                'sertifikat_diterbitkan_pada' => $tglTerbit,
                'evaluasi' => $request->evaluasi,
            ]
        );

        return back()->with('success', 'Hasil pelatihan berhasil disimpan! Status: '.strtoupper($statusKelulusan).($nomorSertifikat ? ' (Sertifikat diterbitkan: '.$nomorSertifikat.')' : ''));
    }

    /**
     * Tampilkan Sertifikat Pelatihan resmi PT SUCOFINDO.
     */
    public function sertifikatShow(HasilPelatihan $hasil): View
    {
        $hasil->load([
            'pesertaPelatihan.pengajuanPelatihan.karyawan',
            'pesertaPelatihan.pengajuanPelatihan.jadwalPelatihan.pelatihan.kategori',
            'pesertaPelatihan.pengajuanPelatihan.jadwalPelatihan.instruktur',
        ]);

        return view('pelatihan.sertifikat-show', compact('hasil'));
    }

    /**
     * Simpan evaluasi / umpan balik pelatihan oleh peserta (PTT Proyek).
     */
    public function evaluasiStore(Request $request, HasilPelatihan $hasil): RedirectResponse
    {
        $user = Auth::user();

        // Verifikasi kepemilikan jika PPT Proyek
        if ($user->isPPTProyek()) {
            $pesertaKaryawanId = $hasil->pesertaPelatihan?->pengajuanPelatihan?->karyawan_id;
            if ($user->karyawan?->id !== $pesertaKaryawanId) {
                abort(403, 'Anda hanya dapat mengisi evaluasi untuk pelatihan yang Anda ikuti.');
            }
        }

        $request->validate([
            'evaluasi' => ['required', 'string', 'max:1500'],
        ]);

        $hasil->update([
            'evaluasi' => $request->evaluasi,
        ]);

        return back()->with('success', 'Terima kasih! Ulasan & evaluasi pelatihan Anda berhasil disimpan.');
    }
}
