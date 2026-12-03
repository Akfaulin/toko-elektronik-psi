<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $table = 'supplier';

    protected $fillable = [
        'nama',
        'telepon',
        'email',
        'kontak',
        'alamat',
        'keterangan',
    ];

    public function barangMasuk()
    {
        return $this->hasMany(BarangMasuk::class, 'supplier_id');
    }
}
