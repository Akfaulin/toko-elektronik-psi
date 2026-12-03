<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $table = 'penjualan';

    protected $fillable = [
        'pengguna_id',
        'tanggal',
        'nomor_struk',
        'total',
        'diskon_total',
        'bayar',
        'kembalian',
        'metode_pembayaran',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'total' => 'decimal:2',
        'diskon_total' => 'decimal:2',
        'bayar' => 'decimal:2',
        'kembalian' => 'decimal:2',
    ];

    public function pengguna()
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }

    public function detailPenjualan()
    {
        return $this->hasMany(DetailPenjualan::class);
    }

    public function returBarang()
    {
        return $this->hasMany(ReturBarang::class, 'penjualan_id');
    }

    public function hitungModal(): float
    {
        return (float) $this->detailPenjualan->sum(function ($d) {
            $hpp = (float) ($d->harga_beli > 0 ? $d->harga_beli : ($d->barang->harga_beli ?? 0));
            return $hpp * (int) $d->jumlah;
        });
    }

    public function hitungLaba(): float
    {
        $omzetBersih = (float) ($this->total ?? 0) - (float) ($this->diskon_total ?? 0);
        return $omzetBersih - $this->hitungModal();
    }
}
