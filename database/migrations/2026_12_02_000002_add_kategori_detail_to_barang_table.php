<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('barang', function (Blueprint $table) {
            $table->foreignId('kategori_id')
                ->nullable()
                ->after('kategori')
                ->constrained('kategori_barang')
                ->nullOnDelete();
            $table->string('tipe')->nullable()->after('kategori_id');
            $table->string('merk')->nullable()->after('tipe');
            $table->unsignedInteger('stok_minimum')->default(5)->after('stok');
        });
    }

    public function down(): void
    {
        Schema::table('barang', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kategori_id');
            $table->dropColumn(['tipe', 'merk', 'stok_minimum']);
        });
    }
};
