<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama', 'slug', 'deskripsi', 'aktif'])]
class KategoriPelatihan extends Model
{
    protected $table = 'kategori_pelatihan';

    protected function casts(): array
    {
        return ['aktif' => 'boolean'];
    }

    public function pelatihan(): HasMany
    {
        return $this->hasMany(Pelatihan::class);
    }
}
