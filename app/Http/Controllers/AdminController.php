<?php

namespace App\Http\Controllers;

use App\Models\Instruktur;
use App\Models\JenisPelatihan;
use App\Models\KategoriPelatihan;
use App\Models\Kompetensi;
use App\Models\LokasiPelatihan;
use App\Models\Pelatihan;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    /**
     * Manajemen Pengguna.
     */
    public function users(Request $request): View
    {
        $query = User::with(['role', 'karyawan']);

        if ($request->filled('q')) {
            $search = trim($request->q);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('karyawan', function ($qk) use ($search) {
                        $qk->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        $users = $query->paginate(10)->withQueryString();
        $roles = Role::all();

        if ($request->ajax()) {
            return view('admin.partials.users-table', compact('users', 'roles'));
        }

        return view('admin.users', compact('users', 'roles'));
    }

    /**
     * Ubah Role Pengguna.
     */
    public function updateUserRole(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'role_id' => ['required', 'exists:roles,id'],
        ]);

        $newRole = Role::findOrFail($request->role_id);

        // Validasi agar akun Admin terakhir tidak bisa kehilangan akses administrator secara tidak sengaja
        if ($user->role?->slug === 'admin' && $newRole->slug !== 'admin') {
            $adminCount = User::whereHas('role', function ($q) {
                $q->where('slug', 'admin');
            })->count();

            if ($adminCount <= 1) {
                return back()->with('error', 'Tidak dapat mengubah role. Akun Administrator terakhir tidak dapat diubah agar sistem tetap memiliki administrator.');
            }
        }

        $user->update(['role_id' => $newRole->id]);

        return back()->with('success', "Role pengguna {$user->name} berhasil diperbarui.");
    }

    /**
     * Manajemen Role & Hak Akses.
     */
    public function roles(): View
    {
        $roles = Role::withCount('users')->with('permissions')->get();

        return view('admin.roles', compact('roles'));
    }

    /**
     * Data Master (Kategori, Jenis, Instruktur, Lokasi, Kompetensi).
     */
    public function masterData(Request $request): View
    {
        $tab = $request->query('tab', 'kategori');

        $kategoris = KategoriPelatihan::withCount('pelatihan')->get();
        $jeniss = JenisPelatihan::withCount('pelatihan')->get();
        $instrukturs = Instruktur::withCount('jadwalPelatihan')->get();
        $lokasis = LokasiPelatihan::withCount('jadwalPelatihan')->get();
        $kompetensis = Kompetensi::all();

        return view('admin.master-data', compact('tab', 'kategoris', 'jeniss', 'instrukturs', 'lokasis', 'kompetensis'));
    }

    /**
     * Tambah Kategori Pelatihan.
     */
    public function storeKategori(Request $request): RedirectResponse
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:255', 'unique:kategori_pelatihan,nama'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ]);

        KategoriPelatihan::create([
            'nama' => $request->nama,
            'slug' => Str::slug($request->nama),
            'deskripsi' => $request->deskripsi,
            'aktif' => true,
        ]);

        return back()->with('success', 'Kategori Pelatihan berhasil ditambahkan.');
    }

    /**
     * Tambah Jenis Pelatihan Baru.
     */
    public function storeJenis(Request $request): RedirectResponse
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:255', 'unique:jenis_pelatihan,nama'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ]);

        JenisPelatihan::create([
            'nama' => $request->nama,
            'slug' => Str::slug($request->nama),
            'deskripsi' => $request->deskripsi,
            'aktif' => true,
        ]);

        return back()->with('success', 'Jenis Pelatihan berhasil ditambahkan.');
    }

    /**
     * Tambah Standar Kompetensi Baru.
     */
    public function storeKompetensi(Request $request): RedirectResponse
    {
        $request->validate([
            'kode' => ['required', 'string', 'max:32', 'unique:kompetensi,kode'],
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ]);

        Kompetensi::create([
            'kode' => strtoupper($request->kode),
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
        ]);

        return back()->with('success', 'Standar Kompetensi berhasil ditambahkan.');
    }

    /**
     * Tambah Instruktur Baru.
     */
    public function storeInstruktur(Request $request): RedirectResponse
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'instansi' => ['nullable', 'string', 'max:255'],
            'keahlian' => ['nullable', 'string', 'max:500'],
            'kontak' => ['nullable', 'string', 'max:32'],
        ]);

        Instruktur::create($request->only('nama', 'instansi', 'keahlian', 'kontak'));

        return back()->with('success', 'Data instruktur berhasil ditambahkan.');
    }

    /**
     * Laporan & Rekapitulasi Pelatihan & SDM.
     */
    public function laporan(Request $request): View
    {
        $tahun = $request->query('tahun', date('Y'));

        $laporanPelatihan = Pelatihan::with([
            'kategori',
            'jenis',
            'jadwalPelatihan.pengajuanPelatihan.peserta.hasil',
        ])->get();

        return view('admin.laporan', compact('tahun', 'laporanPelatihan'));
    }

    /**
     * Export Laporan & Rekapitulasi Pelatihan SDM ke File Excel (.xlsx).
     */
    public function exportLaporanExcel(Request $request): StreamedResponse
    {
        $tahun = $request->query('tahun', date('Y'));

        $laporanPelatihan = Pelatihan::with([
            'kategori',
            'jenis',
            'jadwalPelatihan.pengajuanPelatihan.peserta.hasil',
        ])->get();

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Rekapitulasi Pelatihan');
        $sheet->setShowGridlines(true);

        // Header Dokumen / Metadata Laporan
        $sheet->mergeCells('A1:J1');
        $sheet->setCellValue('A1', 'PT SUCOFINDO (PERSERO)');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14)->setColor(new Color('0A2540'));

        $sheet->mergeCells('A2:J2');
        $sheet->setCellValue('A2', 'LAPORAN & REKAPITULASI PELAKSANAAN PELATIHAN SDM');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12)->setColor(new Color('0A2540'));

        $sheet->setCellValue('A4', 'Periode / Tahun:');
        $sheet->setCellValue('B4', $tahun);
        $sheet->getStyle('A4')->getFont()->setBold(true);

        $sheet->setCellValue('A5', 'Tanggal Ekspor:');
        $sheet->setCellValue('B5', date('d F Y, H:i').' WIB');
        $sheet->getStyle('A5')->getFont()->setBold(true);

        $sheet->setCellValue('E4', 'Divisi Pengelola:');
        $sheet->setCellValue('F4', 'Human Capital Division');
        $sheet->getStyle('E4')->getFont()->setBold(true);

        // Header Kolom Tabel
        $headerRow = 7;
        $headers = [
            'A' => 'No',
            'B' => 'Kode Program',
            'C' => 'Nama Program Pelatihan',
            'D' => 'Kategori Pelatihan',
            'E' => 'Jenis Pelatihan',
            'F' => 'Total Batch',
            'G' => 'Peserta Terdaftar',
            'H' => 'Peserta Lulus',
            'I' => 'Tingkat Kelulusan',
            'J' => 'Status',
        ];

        foreach ($headers as $col => $title) {
            $sheet->setCellValue("{$col}{$headerRow}", $title);
        }

        // Style Table Header
        $sheet->getStyle("A{$headerRow}:J{$headerRow}")->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 10,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '0A2540'], // SUCOFINDO Corporate Blue
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CBD5E1'],
                ],
            ],
        ]);
        $sheet->getRowDimension($headerRow)->setRowHeight(28);

        $currentRow = $headerRow + 1;
        $totalAllBatch = 0;
        $totalAllPeserta = 0;
        $totalAllLulus = 0;

        if ($laporanPelatihan->isEmpty()) {
            $sheet->mergeCells("A{$currentRow}:J{$currentRow}");
            $sheet->setCellValue("A{$currentRow}", 'Belum ada data laporan pelatihan yang tersedia.');
            $sheet->getStyle("A{$currentRow}")->applyFromArray([
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'font' => ['italic' => true, 'color' => ['rgb' => '64748B']],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'E2E8F0'],
                    ],
                ],
            ]);
            $sheet->getRowDimension($currentRow)->setRowHeight(24);
            $currentRow++;
        } else {
            foreach ($laporanPelatihan as $idx => $item) {
                $batchCount = $item->jadwalPelatihan->count();
                $pesertaCount = 0;
                $lulusCount = 0;

                foreach ($item->jadwalPelatihan as $j) {
                    foreach ($j->pengajuanPelatihan as $pengajuan) {
                        if ($pengajuan->peserta) {
                            $pesertaCount++;
                            if ($pengajuan->peserta->hasil && $pengajuan->peserta->hasil->status_kelulusan === 'lulus') {
                                $lulusCount++;
                            }
                        }
                    }
                }

                $persenLulus = $pesertaCount > 0 ? round(($lulusCount / $pesertaCount) * 100, 1).'%' : '0%';

                $totalAllBatch += $batchCount;
                $totalAllPeserta += $pesertaCount;
                $totalAllLulus += $lulusCount;

                $sheet->setCellValue("A{$currentRow}", $idx + 1);
                $sheet->setCellValueExplicit("B{$currentRow}", $item->kode, DataType::TYPE_STRING);
                $sheet->setCellValue("C{$currentRow}", $item->nama);
                $sheet->setCellValue("D{$currentRow}", $item->kategori?->nama ?? '-');
                $sheet->setCellValue("E{$currentRow}", $item->jenis?->nama ?? '-');
                $sheet->setCellValue("F{$currentRow}", $batchCount);
                $sheet->setCellValue("G{$currentRow}", $pesertaCount);
                $sheet->setCellValue("H{$currentRow}", $lulusCount);
                $sheet->setCellValue("I{$currentRow}", $persenLulus);
                $sheet->setCellValue("J{$currentRow}", ucfirst($item->status ?? 'aktif'));

                $rowStyle = [
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'E2E8F0'],
                        ],
                    ],
                    'alignment' => [
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ];

                if ($idx % 2 === 1) {
                    $rowStyle['fill'] = [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'F8FAFC'],
                    ];
                }

                $sheet->getStyle("A{$currentRow}:J{$currentRow}")->applyFromArray($rowStyle);
                $sheet->getStyle("A{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("B{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("F{$currentRow}:J{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getRowDimension($currentRow)->setRowHeight(22);

                $currentRow++;
            }

            // Baris Total Keseluruhan
            $sheet->mergeCells("A{$currentRow}:E{$currentRow}");
            $sheet->setCellValue("A{$currentRow}", 'TOTAL KESELURUHAN');
            $sheet->setCellValue("F{$currentRow}", $totalAllBatch);
            $sheet->setCellValue("G{$currentRow}", $totalAllPeserta);
            $sheet->setCellValue("H{$currentRow}", $totalAllLulus);
            $overallPercent = $totalAllPeserta > 0 ? round(($totalAllLulus / $totalAllPeserta) * 100, 1).'%' : '0%';
            $sheet->setCellValue("I{$currentRow}", $overallPercent);
            $sheet->setCellValue("J{$currentRow}", '-');

            $sheet->getStyle("A{$currentRow}:J{$currentRow}")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => '0A2540']],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'E0F2FE'],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_MEDIUM,
                        'color' => ['rgb' => '0284C7'],
                    ],
                ],
            ]);
            $sheet->getStyle("A{$currentRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getRowDimension($currentRow)->setRowHeight(24);
        }

        // Auto-fit kolom agar rapi
        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $fileName = "Laporan_Pelatihan_SDM_{$tahun}.xlsx";

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * Pengaturan Sistem.
     */
    public function pengaturan(): View
    {
        return view('admin.pengaturan');
    }
}
