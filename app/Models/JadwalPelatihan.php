<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['pelatihan_id', 'instruktur_id', 'lokasi_pelatihan_id', 'mulai_pada', 'selesai_pada', 'kuota', 'metode', 'status'])]
class JadwalPelatihan extends Model
{
    protected $table = 'jadwal_pelatihan';

    protected function casts(): array
    {
        return [
            'mulai_pada' => 'datetime',
            'selesai_pada' => 'datetime',
        ];
    }

    public function pelatihan(): BelongsTo
    {
        return $this->belongsTo(Pelatihan::class);
    }

    public function instruktur(): BelongsTo
    {
        return $this->belongsTo(Instruktur::class);
    }

    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(LokasiPelatihan::class, 'lokasi_pelatihan_id');
    }

    public function pengajuanPelatihan(): HasMany
    {
        return $this->hasMany(PengajuanPelatihan::class);
    }
}
