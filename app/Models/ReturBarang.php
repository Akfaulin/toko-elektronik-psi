<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Catatan retur/pengembalian atau klaim garansi barang dari transaksi penjualan.
 */
class ReturBarang extends Model
{
    use HasFactory;

    protected $table = 'retur_barang';

    protected $fillable = [
        'penjualan_id',
        'barang_id',
        'pengguna_id',
        'tanggal',
        'jumlah',
        'alasan',
        'tindakan',
        'kondisi_barang',
        'nominal_kembali',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'jumlah' => 'integer',
        'nominal_kembali' => 'decimal:2',
    ];

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'penjualan_id');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function pengguna()
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }
}
