<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('retur_barang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penjualan_id')->constrained('penjualan')->cascadeOnDelete();
            $table->foreignId('barang_id')->constrained('barang');
            $table->foreignId('pengguna_id')->nullable()->constrained('pengguna')->nullOnDelete();
            $table->dateTime('tanggal');
            $table->unsignedInteger('jumlah');
            $table->string('alasan');
            $table->enum('tindakan', ['tukar_baru', 'kembali_uang'])->default('tukar_baru');
            $table->enum('kondisi_barang', ['rusak', 'layak_jual'])->default('rusak');
            $table->decimal('nominal_kembali', 12, 2)->default(0);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retur_barang');
    }
};
