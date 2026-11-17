<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bahan_baku', function (Blueprint $table) {
            $table->decimal('harga_per_satuan', 12, 2)->default(0);
            $table->timestamp('harga_diperbarui_pada')->nullable();
        });

        Schema::create('detail_pembelian_bahan', function (Blueprint $table) {
            $table->id('id_detail_pembelian');
            $table->foreignId('id_pembelian')
                ->constrained('pembelian_bahan', 'id_pembelian')
                ->cascadeOnDelete();
            $table->foreignId('id_bahan')
                ->constrained('bahan_baku', 'id_bahan')
                ->restrictOnDelete();
            $table->decimal('jumlah_dipesan', 10, 2);
            $table->decimal('harga_satuan', 12, 2)->default(0);
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->timestamps();

            $table->unique(['id_pembelian', 'id_bahan']);
        });

        Schema::create('catatan_restok', function (Blueprint $table) {
            $table->id('id_catatan_restok');
            $table->foreignId('id_bahan')
                ->constrained('bahan_baku', 'id_bahan')
                ->restrictOnDelete();
            $table->foreignId('id_manajer')
                ->constrained('users', 'id')
                ->restrictOnDelete();
            $table->text('catatan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catatan_restok');
        Schema::dropIfExists('detail_pembelian_bahan');

        Schema::table('bahan_baku', function (Blueprint $table) {
            $table->dropColumn(['harga_per_satuan', 'harga_diperbarui_pada']);
        });
    }
};
