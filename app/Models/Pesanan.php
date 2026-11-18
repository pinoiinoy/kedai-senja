<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pesanan extends Model
{
    // Nama tabel
    protected $table = 'pesanan';

    // Primary key
    protected $primaryKey = 'id_pesanan';

    // Kolom yang boleh diisi
    protected $fillable = [
        'id_user',
        'nomor_meja',
        'metode_pembayaran',
        'status',
        'subtotal',
        'biaya_layanan',
        'pajak',
        'total',
    ];

  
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
