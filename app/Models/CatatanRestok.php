<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CatatanRestok extends Model
{
    protected $table = 'catatan_restok';

    protected $primaryKey = 'id_catatan_restok';

    protected $fillable = [
        'id_bahan',
        'id_manajer',
        'catatan',
    ];

    public function bahanBaku(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan', 'id_bahan');
    }
}
