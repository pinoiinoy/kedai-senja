<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PembelianBahan extends Model
{
    protected $table = 'pembelian_bahan';

    protected $primaryKey = 'id_pembelian';

    protected $fillable = [
        'id_supplier',
        'id_manajer',
        'tanggal_pembelian',
        'total_pembelian',
        'status_pembelian',
        'catatan_pengajuan',
    ];

    protected $casts = [
        'tanggal_pembelian' => 'date',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'id_supplier', 'id_supplier');
    }

    public function manajer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_manajer', 'id');
    }

    public function detailPembelian(): HasMany
    {
        return $this->hasMany(DetailPembelianBahan::class, 'id_pembelian', 'id_pembelian');
    }
}
