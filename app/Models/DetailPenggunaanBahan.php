<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPenggunaanBahan extends Model
{
    protected $table = 'detail_penggunaan_bahan';

    protected $primaryKey = 'id_detail_penggunaan';

    protected $fillable = [
        'id_pesanan',
        'id_bahan',
        'jumlah',
        'satuan',
    ];

    public function bahanBaku(): BelongsTo
    {
        return $this->belongsTo(BahanBaku::class, 'id_bahan', 'id_bahan');
    }
}
