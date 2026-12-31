<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['karyawan_id', 'kompetensi_id', 'tingkat_saat_ini', 'tingkat_dibutuhkan', 'dinilai_pada'])]
class KompetensiKaryawan extends Model
{
    protected $table = 'kompetensi_karyawan';

    protected function casts(): array
    {
        return ['dinilai_pada' => 'date'];
    }

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class);
    }

    public function kompetensi(): BelongsTo
    {
        return $this->belongsTo(Kompetensi::class);
    }
}
