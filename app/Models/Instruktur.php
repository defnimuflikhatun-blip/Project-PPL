<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama', 'email', 'kontak', 'instansi', 'keahlian'])]
class Instruktur extends Model
{
    protected $table = 'instruktur';

    public function jadwalPelatihan(): HasMany
    {
        return $this->hasMany(JadwalPelatihan::class);
    }
}
