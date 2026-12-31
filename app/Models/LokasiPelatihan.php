<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama', 'alamat', 'kota', 'kapasitas'])]
class LokasiPelatihan extends Model
{
    protected $table = 'lokasi_pelatihan';

    public function jadwalPelatihan(): HasMany
    {
        return $this->hasMany(JadwalPelatihan::class);
    }
}
