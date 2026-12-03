<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Catatan penyesuaian stok fisik vs stok sistem (stok opname sederhana).
 */
class PenyesuaianStok extends Model
{
    use HasFactory;

    protected $table = 'penyesuaian_stok';

    protected $fillable = [
        'barang_id',
        'pengguna_id',
        'tanggal',
        'stok_sistem',
        'stok_fisik',
        'selisih',
        'alasan',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'stok_sistem' => 'integer',
        'stok_fisik' => 'integer',
        'selisih' => 'integer',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }

    public function pengguna()
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }
}
