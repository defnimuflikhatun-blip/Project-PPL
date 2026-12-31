<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['peserta_pelatihan_id', 'nilai', 'status_kelulusan', 'nomor_sertifikat', 'file_sertifikat', 'sertifikat_diterbitkan_pada', 'evaluasi'])]
class HasilPelatihan extends Model
{
    protected $table = 'hasil_pelatihan';

    protected function casts(): array
    {
        return [
            'nilai' => 'decimal:2',
            'sertifikat_diterbitkan_pada' => 'datetime',
        ];
    }

    public function pesertaPelatihan(): BelongsTo
    {
        return $this->belongsTo(PesertaPelatihan::class);
    }
}
