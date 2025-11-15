<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel; 
use App\Models\Transaksi;
use App\Exports\ExportTransaksi;

class ExportController extends Controller
{
    public function export(Request $request){
        // mengambil semua filter dari URL
        $filters = $request->input('filters', []);

        // start query dasar
        $query = Transaksi::query();

        // === 1. FILTER ALL DATA ===
        if (
            isset($filters['all_data']['value']) 
            && $filters['all_data']['value'] === 'all'
        ) {
            $data = $query->get();
            return $this->exportData($data);
        }

        // === 2. FILTER TANGGAL ===
        if (!empty($filters['tanggal']['dari'])) {
            $query->whereDate('tanggal', '>=', $filters['tanggal']['dari']);
        }

        if (!empty($filters['tanggal']['sampai'])) {
            $query->whereDate('tanggal', '<=', $filters['tanggal']['sampai']);
        }

        // === 3. FILTER BARANG ===
        if (!empty($filters['barang']['value'])) {
            $query->where('barang_id', $filters['barang']['value']);
        }

        // === 4. FILTER LOKASI ===
        if (!empty($filters['lokasi']['value'])) {
            $query->where('lokasi_id', $filters['lokasi']['value']);
        }

        // === 5. FILTER TIPE ===
        if (!empty($filters['tipe']['value'])) {
            $query->where('tipe', $filters['tipe']['value']);
        }

        // Ambil hasil
        $data = $query->get();

        return Excel::download(new ExportTransaksi($data), 'transaksi.xlsx');
    }
}
