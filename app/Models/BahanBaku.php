<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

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

    public function detailResep(): HasMany
{
    return $this->hasMany(DetailResep::class, 'id_bahan', 'id_bahan');
}

// Menipis = stok <= batas minimum ATAU stok < takaran 1 porsi resep
public function scopeMenipis(Builder $query): Builder
{
    return $query->where(function (Builder $q): void {
        $q->whereColumn('bahan_baku.stok', '<=', 'bahan_baku.batas_minimum')
            ->orWhereExists(function ($sub): void {
                $sub->selectRaw('1')
                    ->from('detail_resep')
                    ->whereColumn('detail_resep.id_bahan', 'bahan_baku.id_bahan')
                    ->whereColumn('detail_resep.jumlah_kebutuhan', '>', 'bahan_baku.stok');
            });
    });
}

public function scopeDenganKebutuhanResep(Builder $query): Builder
{
    return $query->withMax('detailResep as kebutuhan_resep_terbesar', 'jumlah_kebutuhan');
}

public function menipisKarenaBatasMinimum(): bool
{
    return (float) $this->stok <= (float) $this->batas_minimum;
}

public function menipisKarenaResep(): bool
{
    $kebutuhan = $this->kebutuhan_resep_terbesar
        ?? $this->detailResep()->max('jumlah_kebutuhan');

    return $kebutuhan !== null && (float) $kebutuhan > (float) $this->stok;
}

public function isMenipis(): bool
{
    return $this->menipisKarenaBatasMinimum() || $this->menipisKarenaResep();
}

public function alasanMenipis(): ?string
{
    $alasan = [];
    if ($this->menipisKarenaBatasMinimum()) $alasan[] = 'Di bawah batas minimum';
    if ($this->menipisKarenaResep()) $alasan[] = 'Tidak cukup untuk 1 porsi resep';

    return $alasan === [] ? null : implode(' & ', $alasan);
}

}
