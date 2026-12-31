<?php

namespace App\Http\Controllers;

use App\Models\JadwalPelatihan;
use App\Models\JenisPelatihan;
use App\Models\Karyawan;
use App\Models\KategoriPelatihan;
use App\Models\Pelatihan;
use App\Models\PengajuanPelatihan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PelatihanController extends Controller
{
    /**
     * Katalog Pelatihan untuk seluruh role (pencarian nama & kode).
     */
    public function katalog(Request $request): View
    {
        $query = Pelatihan::with(['kategori', 'jenis', 'jadwalPelatihan.instruktur', 'jadwalPelatihan.lokasi'])
            ->withCount('jadwalPelatihan');

        if ($request->filled('q')) {
            $search = trim($request->q);
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('kode', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pelatihans = $query->paginate(9)->withQueryString();
        $kategoris = KategoriPelatihan::where('aktif', true)->get();
        $jeniss = JenisPelatihan::where('aktif', true)->get();

        if ($request->ajax()) {
            return view('pelatihan.partials.katalog-grid', compact('pelatihans', 'kategoris', 'jeniss'));
        }

        return view('pelatihan.katalog', compact('pelatihans', 'kategoris', 'jeniss'));
    }

    /**
     * Detail informasi pelatihan dan daftar jadwal yang tersedia.
     */
    public function detail(Pelatihan $pelatihan): View
    {
        $pelatihan->load(['kategori', 'jenis', 'jadwalPelatihan' => function ($q) {
            $q->with(['instruktur', 'lokasi'])->orderBy('mulai_pada', 'asc');
        }]);

        $user = Auth::user();
        $karyawan = $user->karyawan;

        return view('pelatihan.detail', compact('pelatihan', 'karyawan'));
    }

    /**
     * Daftar Pengajuan Pelatihan (sesuai hak akses role).
     */
    public function pengajuanIndex(Request $request): View|string
    {
        $user = Auth::user();
        $query = PengajuanPelatihan::with(['jadwalPelatihan.pelatihan.kategori', 'jadwalPelatihan.lokasi', 'karyawan', 'persetujuan.user']);

        // Jika PPT Proyek, hanya tampilkan pengajuan miliknya sendiri
        if ($user->isPPTProyek()) {
            if ($user->karyawan) {
                $query->where('karyawan_id', $user->karyawan->id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->whereHas('karyawan', function ($qk) use ($search) {
                    $qk->where('nama', 'like', "%{$search}%")
                        ->orWhere('nomor_induk', 'like', "%{$search}%");
                })
                    ->orWhereHas('jadwalPelatihan.pelatihan', function ($qp) use ($search) {
                        $qp->where('nama', 'like', "%{$search}%")
                            ->orWhere('kode', 'like', "%{$search}%");
                    })
                    ->orWhere('alasan', 'like', "%{$search}%")
                    ->orWhere('catatan', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");
            });
        }

        $pengajuans = $query->latest()->paginate(10)->withQueryString();

        if ($request->ajax()) {
            return view('pelatihan.partials.pengajuan-table', compact('pengajuans'))->render();
        }

        return view('pelatihan.pengajuan-index', compact('pengajuans'));
    }

    /**
     * Form pengajuan pelatihan baru untuk jadwal tertentu.
     */
    public function pengajuanCreate(Request $request): View|RedirectResponse
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            abort(403, 'Fitur pengajuan pelatihan tidak tersedia untuk peran Administrator secara default.');
        }

        $karyawan = $user->karyawan;

        if ($user->isPPTProyek() && ! $karyawan) {
            return redirect()->route('pelatihan.katalog')
                ->with('error', 'Akun Anda belum terhubung dengan profil Karyawan PT SUCOFINDO.');
        }

        $selectedJadwalId = $request->query('jadwal_id');
        $jadwalList = JadwalPelatihan::with(['pelatihan', 'lokasi', 'pengajuanPelatihan.peserta'])
            ->where('status', 'terjadwal')
            ->where('mulai_pada', '>=', now()->startOfDay())
            ->orderBy('mulai_pada')
            ->get();

        $allKaryawans = null;
        if (! $user->isPPTProyek()) {
            // HC dapat mengajukan atas nama karyawan lain
            $allKaryawans = Karyawan::where('aktif', true)->orderBy('nama')->get();
        }

        return view('pelatihan.pengajuan-create', compact('jadwalList', 'selectedJadwalId', 'karyawan', 'allKaryawans'));
    }

    /**
     * Simpan pengajuan pelatihan ke database.
     */
    public function pengajuanStore(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            abort(403, 'Fitur pengajuan pelatihan tidak tersedia untuk peran Administrator secara default.');
        }

        $request->validate([
            'nama_pemohon' => ['required', 'string', 'max:255'],
            'jadwal_pelatihan_id' => ['required', 'exists:jadwal_pelatihan,id'],
            'alasan' => ['required', 'string', 'max:1000'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [
            'nama_pemohon.required' => 'Nama pemohon wajib diisi.',
            'jadwal_pelatihan_id.required' => 'Pilih jadwal pelatihan yang ingin diikuti.',
            'alasan.required' => 'Alasan atau tujuan pengajuan pelatihan wajib diisi.',
        ]);

        if ($user->karyawan) {
            if ($user->karyawan->nama !== $request->nama_pemohon) {
                $user->karyawan->update(['nama' => $request->nama_pemohon]);
            }
            $karyawanId = $user->karyawan->id;
        } else {
            $karyawan = Karyawan::where('nama', $request->nama_pemohon)->first();
            if (! $karyawan) {
                $karyawan = Karyawan::create([
                    'user_id' => $user->id,
                    'nomor_induk' => 'SCF-'.date('Y').'-'.str_pad((string) (Karyawan::count() + 1), 3, '0', STR_PAD_LEFT),
                    'nama' => $request->nama_pemohon,
                    'jabatan' => 'Staff Pemohon',
                    'unit_kerja' => 'Divisi Operasional',
                    'email' => $user->email,
                    'aktif' => true,
                ]);
            }
            $karyawanId = $karyawan->id;
        }

        // Cek ketersediaan dan kuota jadwal
        $jadwal = JadwalPelatihan::with('pengajuanPelatihan.peserta')->findOrFail($request->jadwal_pelatihan_id);
        if ($jadwal->status !== 'terjadwal' || $jadwal->mulai_pada < now()->startOfDay()) {
            return back()->withInput()->with('error', 'Jadwal pelatihan yang dipilih sudah tidak tersedia.');
        }

        $terisi = $jadwal->pengajuanPelatihan->filter(function ($p) {
            return in_array($p->status, ['disetujui', 'disetujui_pusat', 'selesai', 'diajukan']) || $p->peserta !== null;
        })->count();

        if ($terisi >= $jadwal->kuota) {
            return back()->withInput()->with('error', 'Kuota untuk jadwal pelatihan ini sudah penuh.');
        }

        // Cek duplikasi pengajuan
        $exists = PengajuanPelatihan::where('jadwal_pelatihan_id', $request->jadwal_pelatihan_id)
            ->where('karyawan_id', $karyawanId)
            ->exists();

        if ($exists) {
            return back()->withInput()->with('error', 'Pengajuan untuk jadwal pelatihan ini sudah pernah diajukan sebelumnya.');
        }

        PengajuanPelatihan::create([
            'jadwal_pelatihan_id' => $request->jadwal_pelatihan_id,
            'karyawan_id' => $karyawanId,
            'status' => 'diajukan',
            'alasan' => $request->alasan,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('pelatihan.pengajuan.index')
            ->with('success', 'Pengajuan pelatihan berhasil dikirim! Menunggu verifikasi dari tim HC/HR.');
    }

    /**
     * Daftar Jadwal Pelatihan.
     */
    public function jadwalIndex(Request $request): View
    {
        $query = JadwalPelatihan::with(['pelatihan.kategori', 'instruktur', 'lokasi'])
            ->withCount('pengajuanPelatihan');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $jadwals = $query->orderBy('mulai_pada', 'asc')->paginate(10)->withQueryString();

        return view('pelatihan.jadwal-index', compact('jadwals'));
    }

    /**
     * Simpan program pelatihan baru (Khusus HC/HR).
     */
    public function storePelatihan(Request $request): RedirectResponse
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kategori_pelatihan_id' => ['required', 'exists:kategori_pelatihan,id'],
            'jenis_pelatihan_id' => ['required', 'exists:jenis_pelatihan,id'],
            'durasi_jam' => ['required', 'integer', 'min:1'],
            'deskripsi' => ['required', 'string', 'max:1500'],
            'silabus' => ['nullable', 'string', 'max:2000'],
        ]);

        $kode = 'SCF-'.strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $request->nama), 0, 3)).'-'.rand(100, 999);

        Pelatihan::create([
            'kode' => $kode,
            'nama' => $request->nama,
            'kategori_pelatihan_id' => $request->kategori_pelatihan_id,
            'jenis_pelatihan_id' => $request->jenis_pelatihan_id,
            'durasi_jam' => $request->durasi_jam,
            'deskripsi' => $request->deskripsi,
            'silabus' => $request->silabus,
            'status' => 'aktif',
        ]);

        return back()->with('success', "Program pelatihan '{$request->nama}' berhasil ditambahkan ke katalog!");
    }

    /**
     * Update data program pelatihan (Khusus HC/HR).
     */
    public function updatePelatihan(Request $request, Pelatihan $pelatihan): RedirectResponse
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kategori_pelatihan_id' => ['required', 'exists:kategori_pelatihan,id'],
            'jenis_pelatihan_id' => ['required', 'exists:jenis_pelatihan,id'],
            'durasi_jam' => ['required', 'integer', 'min:1'],
            'deskripsi' => ['required', 'string', 'max:1500'],
            'silabus' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        $pelatihan->update($request->only([
            'nama', 'kategori_pelatihan_id', 'jenis_pelatihan_id',
            'durasi_jam', 'deskripsi', 'silabus', 'status',
        ]));

        return back()->with('success', "Data pelatihan '{$pelatihan->nama}' berhasil diperbarui!");
    }

    /**
     * Hapus program pelatihan (Khusus HC/HR).
     */
    public function destroyPelatihan(Pelatihan $pelatihan): RedirectResponse
    {
        if ($pelatihan->jadwalPelatihan()->exists()) {
            return back()->with('error', "Pelatihan '{$pelatihan->nama}' tidak dapat dihapus karena sudah memiliki jadwal pelatihan terkait.");
        }

        $nama = $pelatihan->nama;
        $pelatihan->delete();

        return back()->with('success', "Program pelatihan '{$nama}' berhasil dihapus dari sistem.");
    }
}
