<?php

namespace App\Observers;

use App\Models\Transaksi;
use App\Models\Stok;
use Illuminate\Support\Facades\Auth;
class TransaksiObserver
{
    /**
     * Handle the Transaksi "created" event.
     */
    public function creating(Transaksi $transaksi): void
    {
        if (Auth::check()) {
            // $transaksi->user_id = Auth::id();
        }
    }

    public function created(Transaksi $transaksi): void
    {
        
        $multiplier = ($transaksi->tipe == 'IN') ? 1 : -1;
        $jumlahUpdate = $transaksi->qty * $multiplier;

        
        $stok = Stok::firstOrCreate(
            [
                'barang_id' => $transaksi->barang_id,
                'lokasi_id' => $transaksi->lokasi_id,
            ],
            ['qty' => 0] 
        );

        // 3. Update stok di lokasi spesifik tersebut
        $stok->increment('qty', $jumlahUpdate);
        
        $transaksi->stok_sisa_setelah = $stok->qty;
        $transaksi->saveQuietly(); 

      
        $barang = $stok->barang; 
        

        $totalStokBaru = $barang->stoks()->sum('qty');

        // Simpan total baru ke kolom 'total_stok' di tabel 'barangs'
        $barang->total_stok = $totalStokBaru;
        $barang->saveQuietly(); // Simpan tanpa memicu observer lagi
    }


    /**
     * Handle the Transaksi "updated" event.
     */
    public function updated(Transaksi $transaksi): void
    {
        //
    }

    /**
     * Handle the Transaksi "deleted" event.
     */
    public function deleted(Transaksi $transaksi): void
    {
        //
    }

    /**
     * Handle the Transaksi "restored" event.
     */
    public function restored(Transaksi $transaksi): void
    {
        //
    }

    /**
     * Handle the Transaksi "force deleted" event.
     */
    public function forceDeleted(Transaksi $transaksi): void
    {
        //
    }
}
