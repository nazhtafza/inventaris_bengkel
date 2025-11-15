<?php

namespace App\Filament\Widgets;

use Filament\Actions\BulkActionGroup;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;
use App\Models\Transaksi;

class TransaksiTerakhirWidget extends TableWidget
{
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Transaksi::query()
                ->orderBy('tanggal', 'desc') // urutkan terbaru
                ->limit(5)                  // batasi hanya 5 data
            )
            ->columns([
                TextColumn::make('tanggal_masuk')
                    ->label('Tanggal Masuk')
                    ->date('d/m/Y')
                    ->state(fn (Transaksi $record): ?string => $record->tipe === 'IN' ? $record->tanggal : null)
                    ->sortable(),

                TextColumn::make('tanggal_keluar')
                    ->label('Tanggal Keluar')
                    ->date('d/m/Y')
                    ->state(fn (Transaksi $record): ?string => $record->tipe === 'OUT' ? $record->tanggal : null),

                TextColumn::make('barang.nama')
                    ->label('Nama Barang')
                    ->searchable(),

                TextColumn::make('barang.kode')
                    ->label('Kode Barang')
                    ->searchable(),

                TextColumn::make('lokasi.nama')
                    ->label('Lokasi')
                    ->searchable(),

                TextColumn::make('qty')
                    ->numeric(),

                TextColumn::make('stok_sisa_setelah')
                    ->label('Stok Sisa (Lokasi)')
                    ->numeric(),
            ])
            ->paginated(true); // pagination dimatikan karena pakai limit
    }
}
