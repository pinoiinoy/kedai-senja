<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogStatusPesanan extends Model
{
    protected $table = 'log_status_pesanan';

    protected $primaryKey = 'id_log_status';

    protected $fillable = [
        'id_pesanan',
        'status_sebelum',
        'status_sesudah',
        'id_user',
        'waktu',
    ];

    protected $casts = [
        'waktu' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
}
