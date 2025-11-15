<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ExportTransaksi implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $data;
    protected $totalQty = 0;

    public function __construct($data)
    {
        // load relasi untuk barang & lokasi
        $this->data = $data->load(['barang', 'lokasi']);
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            // 'ID',
            'Kode Barang',
            'Nama Barang',
            'Lokasi',
            'Tipe',
            'Jumlah Stok',
            'Stok Sisa',
            'Tanggal Masuk',
            'Tanggal Keluar',
        ];
    }

    public function map($row): array
    {
        // Total qty
        // $this->totalQty += $row->qty;

        // Format untuk tabel tanggal masuk keluar
        $tanggalMasuk  = $row->tipe === 'IN'  ? \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y') : '-';
        $tanggalKeluar = $row->tipe === 'OUT' ? \Carbon\Carbon::parse($row->tanggal)->format('d-m-Y') : '-';
        $qty = $row->tipe === 'OUT' ? -1 * $row->qty : $row->qty;
        return [
            // $row->id,
            $row->barang->kode ?? '-',
            $row->barang->nama ?? '-',
            $row->lokasi->nama ?? '-',
            strtoupper($row->tipe),
            $row->qty,
            $row->stok_sisa_setelah,
            $tanggalMasuk,
            $tanggalKeluar,
        ];
    }

    // buat styling tabel
    public function styles(Worksheet $sheet)
    {
        $lastRow = count($this->data) + 2;

        // Tambahkan total
        // $sheet->setCellValue("E{$lastRow}", "TOTAL QTY:");
        // $sheet->setCellValue("F{$lastRow}", $this->totalQty);

        // Bold header
        $sheet->getStyle('A1:H1')->getFont()->setBold(true);

        // Border semua tabel
        $sheet->getStyle("A1:H{$lastRow}")
            ->getBorders()->getAllBorders()->setBorderStyle('thin');

        // Bold total row
        $sheet->getStyle("E{$lastRow}:F{$lastRow}")
            ->getFont()->setBold(true);

        return [];
    }
}
