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
        'harga_per_satuan',
        'harga_diperbarui_pada',
    ];

    protected $casts = [
        'harga_diperbarui_pada' => 'datetime',
        'harga_per_satuan' => 'decimal:2',
    ];

    public function detailPenggunaan(): HasMany
    {
        return $this->hasMany(
            DetailPenggunaanBahan::class,
            'id_bahan',
            'id_bahan'
        );
    }

    public function detailPembelian(): HasMany
    {
        return $this->hasMany(
            DetailPembelianBahan::class,
            'id_bahan',
            'id_bahan'
        );
    }
}
