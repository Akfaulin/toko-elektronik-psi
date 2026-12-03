<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';

    protected $fillable = [
        'kode',
        'nama',
        'kategori',
        'kategori_id',
        'tipe',
        'merk',
        'stok',
        'stok_minimum',
        'satuan',
        'harga_beli',
        'harga_jual',
        'garansi_hari',
        'deskripsi',
        'aktif',
    ];

    protected $casts = [
        'stok' => 'integer',
        'stok_minimum' => 'integer',
        'harga_beli' => 'decimal:2',
        'harga_jual' => 'decimal:2',
        'garansi_hari' => 'integer',
        'aktif' => 'boolean',
    ];

    public function getGaransiLabelAttribute(): string
    {
        $hari = (int) ($this->garansi_hari ?? 0);
        if ($hari <= 0) {
            return 'Tanpa Garansi';
        }
        if ($hari === 365) {
            return '1 Tahun';
        }
        if ($hari % 30 === 0 && $hari >= 30) {
            return ($hari / 30) . ' Bulan';
        }
        return $hari . ' Hari';
    }

    public function kategoriBarang()
    {
        return $this->belongsTo(KategoriBarang::class, 'kategori_id');
    }

    public function detailPenjualan()
    {
        return $this->hasMany(DetailPenjualan::class);
    }

    public function detailBarangMasuk()
    {
        return $this->hasMany(DetailBarangMasuk::class);
    }

    public function penyesuaianStok()
    {
        return $this->hasMany(PenyesuaianStok::class, 'barang_id');
    }

    public function returBarang()
    {
        return $this->hasMany(ReturBarang::class, 'barang_id');
    }
}
