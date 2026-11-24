<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Tahap "Siap diambil" dihapus dari alur pesanan (Baru > Diproses > Selesai).
     * Pesanan lama yang masih berstatus "Siap diambil" dipindahkan ke "Selesai".
     */
    public function up(): void
    {
        DB::table('pesanan')
            ->where('status', 'Siap diambil')
            ->update(['status' => 'Selesai']);
    }

    public function down(): void
    {
        // Tidak dapat dikembalikan: data lama tidak dibedakan dari pesanan Selesai biasa.
    }
};
