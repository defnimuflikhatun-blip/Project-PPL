<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['pengajuan_pelatihan_id', 'user_id', 'tahap', 'aksi', 'catatan'])]
class PersetujuanPelatihan extends Model
{
    protected $table = 'persetujuan_pelatihan';

    public function pengajuanPelatihan(): BelongsTo
    {
        return $this->belongsTo(PengajuanPelatihan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
