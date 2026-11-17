<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_penggunaan_bahan', function (Blueprint $table) {
            $table->id('id_detail_penggunaan');
            $table->foreignId('id_pesanan')
                ->constrained('pesanan', 'id_pesanan')
                ->cascadeOnDelete();
            $table->foreignId('id_bahan')
                ->constrained('bahan_baku', 'id_bahan')
                ->restrictOnDelete();
            $table->decimal('jumlah', 10, 2);
            $table->string('satuan');
            $table->timestamps();

            $table->unique(['id_pesanan', 'id_bahan']);
        });

        Schema::create('log_status_pesanan', function (Blueprint $table) {
            $table->id('id_log_status');
            $table->foreignId('id_pesanan')
                ->constrained('pesanan', 'id_pesanan')
                ->cascadeOnDelete();
            $table->string('status_sebelum')->nullable();
            $table->string('status_sesudah');
            $table->foreignId('id_user')
                ->nullable()
                ->constrained('users', 'id')
                ->nullOnDelete();
            $table->timestamp('waktu')->useCurrent();
            $table->timestamps();
        });

        DB::table('pesanan')
            ->orderBy('id_pesanan')
            ->chunk(500, function ($orders): void {
                $logs = $orders->map(fn ($order): array => [
                    'id_pesanan' => $order->id_pesanan,
                    'status_sebelum' => null,
                    'status_sesudah' => $order->status,
                    'id_user' => null,
                    'waktu' => $order->created_at ?? now(),
                    'created_at' => $order->created_at ?? now(),
                    'updated_at' => $order->updated_at ?? now(),
                ])->all();

                if ($logs !== []) {
                    DB::table('log_status_pesanan')->insert($logs);
                }
            });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->foreignId('id_pesanan')
                ->unique()
                ->constrained('pesanan', 'id_pesanan')
                ->cascadeOnDelete();
            $table->foreignId('id_kasir')
                ->nullable()
                ->constrained('users', 'id')
                ->nullOnDelete();
            $table->string('metode');
            $table->string('status')->default('Menunggu');
            $table->decimal('jumlah_tagihan', 12, 2);
            $table->decimal('uang_diterima', 12, 2)->nullable();
            $table->decimal('kembalian', 12, 2)->default(0);
            $table->string('referensi_gateway')->nullable();
            $table->timestamp('dibayar_pada')->nullable();
            $table->timestamps();
        });

        DB::table('pesanan')
            ->orderBy('id_pesanan')
            ->chunk(500, function ($orders): void {
                $now = now();
                $payments = $orders->map(fn ($order): array => [
                    'id_pesanan' => $order->id_pesanan,
                    'metode' => $order->metode_pembayaran,
                    'status' => 'Menunggu',
                    'jumlah_tagihan' => $order->total,
                    'kembalian' => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])->all();

                if ($payments !== []) {
                    DB::table('pembayaran')->insert($payments);
                }
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('log_status_pesanan');
        Schema::dropIfExists('detail_penggunaan_bahan');
    }
};
