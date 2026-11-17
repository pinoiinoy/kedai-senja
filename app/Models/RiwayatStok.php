<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatStok extends Model
{
    protected $table ='riwayat_stok';

    protected $primaryKey = 'id_riwayat_stok';

    protected $fillable = [
        'id_bahan',
        'id_manajer',
        'jenis_transaksi',
        'jumlah',
        'tanggal',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'jumlah' => 'decimal:2',
    ];
}
