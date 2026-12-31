<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['peserta_pelatihan_id', 'tanggal', 'status', 'waktu_masuk', 'catatan'])]
class PresensiPelatihan extends Model
{
    protected $table = 'presensi_pelatihan';

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'waktu_masuk' => 'datetime:H:i',
        ];
    }

    public function pesertaPelatihan(): BelongsTo
    {
        return $this->belongsTo(PesertaPelatihan::class);
    }
}
