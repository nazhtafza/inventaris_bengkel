<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Barang extends Model
{
    use HasFactory;
    protected $fillable = [
        'kode',
        'nama',
        'satuan',
        'min_stock',
        'total_stok',
    ];

    public function stoks()
    {
        return $this->hasMany(Stok::class);
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
}
