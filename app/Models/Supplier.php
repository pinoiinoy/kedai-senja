<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $table = 'supplier';

    protected $primaryKey = 'id_supplier';

    protected $fillable = [
        'nama_supplier',
        'no_hp',
        'alamat',
    ];

    public function pembelianBahan(): HasMany
    {
        return $this->hasMany(PembelianBahan::class, 'id_supplier', 'id_supplier');
    }
}
