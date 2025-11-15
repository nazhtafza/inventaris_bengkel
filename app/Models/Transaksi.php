<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'barang_id',
        'lokasi_id',
        'user_id',
        'tipe',
        'qty',
        'tanggal',
        'referensi',
        'stok_sisa_setelah',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'tipe' => 'string', // Walaupun enum, string lebih aman di Eloquent
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
