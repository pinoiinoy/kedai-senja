<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pesanan extends Model
{
    
    protected $table = 'pesanan';

    
    protected $primaryKey = 'id_pesanan';

    
    protected $fillable = [
        'id_user',
        'nomor_meja',
        'metode_pembayaran',
        'status',
        'subtotal',
        'diskon',
        'biaya_layanan',
        'pajak',
        'total',
    ];

    public const TAMBAHAN_HARGA_LARGE = 5000;


public static function happyHourAktif(?\Carbon\CarbonInterface $waktu = null): bool
{
    $waktu ??= now();

    return $waktu->hour >= 14 && $waktu->hour < 16;
}


public static function takaranHundredths(float|string $jumlah, ?string $satuan, bool $large): int
{
    $nilai = (int) round((float) $jumlah * 100);
    $satuan = strtolower(trim((string) $satuan));

    if ($large && in_array($satuan, ['g', 'ml'], true)) {
        $nilai = (int) round($nilai * 1.5);
    }

    return $nilai;
}

  
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

  
    public function detailPesanan(): HasMany
    {
        return $this->hasMany(
            DetailPesanan::class,
            'id_pesanan',
            'id_pesanan'
        );
    }

    public function detailPenggunaanBahan(): HasMany
    {
        return $this->hasMany(
            DetailPenggunaanBahan::class,
            'id_pesanan',
            'id_pesanan'
        );
    }

    public function logStatus(): HasMany
    {
        return $this->hasMany(
            LogStatusPesanan::class,
            'id_pesanan',
            'id_pesanan'
        )->orderBy('waktu');
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(
            Pembayaran::class,
            'id_pesanan',
            'id_pesanan'
        );
    }
}
