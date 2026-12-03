<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barang', function (Blueprint $table) {
            $table->unsignedInteger('garansi_hari')->default(0)->after('harga_jual');
        });

        Schema::table('detail_penjualan', function (Blueprint $table) {
            $table->decimal('harga_beli', 12, 2)->default(0)->after('harga_jual');
        });
    }

    public function down(): void
    {
        Schema::table('detail_penjualan', function (Blueprint $table) {
            $table->dropColumn('harga_beli');
        });

        Schema::table('barang', function (Blueprint $table) {
            $table->dropColumn('garansi_hari');
        });
    }
};
