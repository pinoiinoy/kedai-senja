<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BahanBaku extends Model
{
    protected $table = 'bahan_baku';

    protected $primaryKey = 'id_bahan';

    protected $fillable = [
        'nama_bahan',
        'stok',
        'satuan',
        'batas_minimum',
    ];

}
