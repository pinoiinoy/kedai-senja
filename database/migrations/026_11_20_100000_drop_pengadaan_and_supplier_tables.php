<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Fitur pengadaan bahan baku dan kelola supplier sudah dihapus.
     * Urutan drop: anak dulu (detail), lalu induk (pembelian), lalu supplier.
     */
    public function up(): void
    {
        Schema::dropIfExists('detail_pembelian_bahan');
        Schema::dropIfExists('pembelian_bahan');
        Schema::dropIfExists('supplier');
    }

    /**
     * Rollback membuat ulang struktur tabel (kosong, tanpa data lama).
     */
    public function down(): void
    {
        Schema::create('supplier', function (Blueprint $table) {
            $table->id('id_supplier');
            $table->string('nama_supplier');
            $table->string('no_hp');
            $table->text('alamat');
            $table->timestamps();
        });

        Schema::create('pembelian_bahan', function (Blueprint $table) {
            $table->id('id_pembelian');
            $table->unsignedBigInteger('id_supplier');
            $table->foreign('id_supplier')->references('id_supplier')->on('supplier');
            $table->unsignedBigInteger('id_manajer');
            $table->foreign('id_manajer')->references('id')->on('users');
            $table->date('tanggal_pembelian');
            $table->decimal('total_pembelian', 12, 2);
            $table->string('status_pembelian');
            $table->text('catatan_pengajuan')->nullable();
            $table->timestamps();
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
    }
};