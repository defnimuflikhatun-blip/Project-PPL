<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode', 'nama', 'deskripsi'])]
class Kompetensi extends Model
{
    protected $table = 'kompetensi';

    public function karyawan(): HasMany
    {
        return $this->hasMany(KompetensiKaryawan::class);
    }

    public function penilaian(): HasMany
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
