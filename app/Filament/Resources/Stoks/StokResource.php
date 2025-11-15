<?php

namespace App\Filament\Resources\Stoks;

use App\Filament\Resources\Stoks\Pages\CreateStok;
use App\Filament\Resources\Stoks\Pages\EditStok;
use App\Filament\Resources\Stoks\Pages\ListStoks;
use App\Filament\Resources\Stoks\Schemas\StokForm;
use App\Filament\Resources\Stoks\Tables\StoksTable;
use App\Models\Stok;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;

class StokResource extends Resource
{
    protected static ?string $model = Stok::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static UnitEnum|string|null $navigationGroup = 'Sirkulasi';
    protected static ?string $navigationLabel = 'Stok per Lokasi'; // Label di sidebar
    protected static ?int $navigationSort = 2;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return StokForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            Tables\Columns\TextColumn::make('barang.kode')
                ->label('Kode')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('barang.nama')
                ->label('Nama Barang')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('lokasi.nama')
                ->label('Lokasi')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('qty')
                ->label('Stok di Lokasi')
                ->numeric()
                ->sortable(),
            Tables\Columns\TextColumn::make('barang.satuan')
                ->label('Satuan')
                ->sortable(),
        ])
        ->defaultSort('barang.nama', 'asc')
        ->filters([
            Tables\Filters\SelectFilter::make('lokasi')
                ->relationship('lokasi', 'nama'),
            Tables\Filters\SelectFilter::make('barang')
                ->relationship('barang', 'nama')
                ->searchable()
        ])
        ->actions([

        ])
        ->bulkActions([
            //
        ])
        ->headerActions([
            // ExportAction::make()
            //     ->label('Export Snapshot Stok')
            //     ->exporter(StokExporter::class)
            //     ->formats([
            //         ExportFormat::Xlsx, // Export ke Excel
            //         ExportFormat::Csv,  // Export ke CSV
            //     ])
            //     ->fileName(fn (): string => 'snapshot-stok-' . now()->format('Y-m-d'))
        ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStoks::route('/'),
            'create' => CreateStok::route('/create'),
            'edit' => EditStok::route('/{record}/edit'),
        ];
    }
}
