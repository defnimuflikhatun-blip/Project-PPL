<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode', 'nama', 'kategori_pelatihan_id', 'jenis_pelatihan_id', 'deskripsi', 'tujuan', 'durasi_jam', 'status'])]
class Pelatihan extends Model
{
    protected $table = 'pelatihan';

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriPelatihan::class, 'kategori_pelatihan_id');
    }

    public function jenis(): BelongsTo
    {
        return $this->belongsTo(JenisPelatihan::class, 'jenis_pelatihan_id');
    }

    public function jadwalPelatihan(): HasMany
    {
        return $this->hasMany(JadwalPelatihan::class);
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
