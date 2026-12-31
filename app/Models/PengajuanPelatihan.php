<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['jadwal_pelatihan_id', 'karyawan_id', 'status', 'alasan', 'catatan'])]
class PengajuanPelatihan extends Model
{
    protected $table = 'pengajuan_pelatihan';

    public function jadwalPelatihan(): BelongsTo
    {
        return $this->belongsTo(JadwalPelatihan::class);
    }

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class);
    }

    public function persetujuan(): HasMany
    {
        return $this->hasMany(PersetujuanPelatihan::class);
    }

    public function peserta(): HasOne
    {
        return $this->hasOne(PesertaPelatihan::class);
    }
}
