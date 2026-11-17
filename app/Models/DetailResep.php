<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailResep extends Model
{
    protected $table = 'detail_resep';

    protected $primaryKey = 'id_detail_resep';

    protected $fillable = [
        'id_resep',
        'id_bahan',
        'jumlah_kebutuhan',
        'satuan',
    ];

    public function resep(): BelongsTo
    {
        return $this->belongsTo(
            Resep::class,
            'id_resep',
            'id_resep'
        );
    }

    public function bahanBaku(): BelongsTo
    {
        return $this->belongsTo(
            BahanBaku::class,
            'id_bahan',
            'id_bahan'
        );
    }
}
