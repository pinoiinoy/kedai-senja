<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('riwayat_stok', function (Blueprint $table) {
            $table->unsignedBigInteger('id_manajer')->nullable()->change();
            $table->foreignId('id_kasir')
                ->nullable()
                ->constrained('users', 'id')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        if (DB::table('riwayat_stok')->whereNotNull('id_kasir')->exists()) {
            throw new RuntimeException(
                'Migration tidak dapat dibatalkan karena riwayat stok Kasir sudah tercatat.'
            );
        }

        Schema::table('riwayat_stok', function (Blueprint $table) {
            $table->dropForeign(['id_kasir']);
            $table->dropColumn('id_kasir');
        });

        Schema::table('riwayat_stok', function (Blueprint $table) {
            $table->unsignedBigInteger('id_manajer')->nullable(false)->change();
        });
    }
};
