<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailResep extends Model
{
    protected $table = 'detail_resep';

    protected $primaryKey ='id_detail_resep';

    protected $fillable = [
        'id_resep',
        'id_bahan',
        'jumlah_kebutuhan',
        'satuan',
    ];
}
