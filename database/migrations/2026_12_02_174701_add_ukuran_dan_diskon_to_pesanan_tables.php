<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_pesanan', function (Blueprint $table) {
            $table->string('ukuran', 10)->default('Reguler')->after('nama_menu');
            $table->decimal('diskon', 12, 2)->default(0)->after('subtotal');
        });

        Schema::table('pesanan', function (Blueprint $table) {
            $table->decimal('diskon', 12, 2)->default(0)->after('subtotal');
        });
    }

    public function down(): void
    {
        Schema::table('detail_pesanan', function (Blueprint $table) {
            $table->dropColumn(['ukuran', 'diskon']);
        });

        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropColumn('diskon');
        });
    }
};