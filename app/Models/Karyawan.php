<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'nomor_induk', 'nama', 'jabatan', 'unit_kerja', 'email', 'kontak', 'aktif'])]
class Karyawan extends Model
{
    protected $table = 'karyawan';

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pengajuanPelatihan(): HasMany
    {
        return $this->hasMany(PengajuanPelatihan::class);
    }

    public function kompetensi(): HasMany
    {
        return $this->hasMany(KompetensiKaryawan::class);
    }

    public function penilaianKompetensi(): HasMany
    {
        return $this->hasMany(PenilaianKompetensi::class);
    }

    public function analisisKebutuhan(): HasMany
    {
        return $this->hasMany(AnalisisKebutuhan::class);
    }

    public function rencanaPengembangan(): HasMany
    {
        return $this->hasMany(RencanaPengembangan::class);
    }
}
