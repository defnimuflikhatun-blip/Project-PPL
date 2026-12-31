<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['karyawan_id', 'kompetensi_id', 'pelatihan_id', 'target_kompetensi', 'mulai_pada', 'target_selesai_pada', 'progres', 'status', 'catatan'])]
class RencanaPengembangan extends Model
{
    protected $table = 'rencana_pengembangan';

    protected function casts(): array
    {
        return [
            'mulai_pada' => 'date',
            'target_selesai_pada' => 'date',
        ];
    }

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class);
    }

    public function kompetensi(): BelongsTo
    {
        return $this->belongsTo(Kompetensi::class);
    }

    public function pelatihan(): BelongsTo
    {
        return $this->belongsTo(Pelatihan::class);
    }
}
