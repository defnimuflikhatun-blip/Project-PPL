<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['karyawan_id', 'kompetensi_id', 'penilai_id', 'tingkat', 'catatan', 'dinilai_pada'])]
class PenilaianKompetensi extends Model
{
    protected $table = 'penilaian_kompetensi';

    protected function casts(): array
    {
        return ['dinilai_pada' => 'datetime'];
    }

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class);
    }

    public function kompetensi(): BelongsTo
    {
        return $this->belongsTo(Kompetensi::class);
    }

    public function penilai(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penilai_id');
    }
}
