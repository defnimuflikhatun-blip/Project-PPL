<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['pengajuan_pelatihan_id', 'status', 'terdaftar_pada'])]
class PesertaPelatihan extends Model
{
    protected $table = 'peserta_pelatihan';

    protected function casts(): array
    {
        return ['terdaftar_pada' => 'datetime'];
    }

    public function pengajuanPelatihan(): BelongsTo
    {
        return $this->belongsTo(PengajuanPelatihan::class);
    }

    public function presensi(): HasMany
    {
        return $this->hasMany(PresensiPelatihan::class);
    }

    public function hasil(): HasOne
    {
        return $this->hasOne(HasilPelatihan::class);
    }
}
