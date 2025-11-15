<?php

namespace App\Filament\Resources\Transaksis;

use App\Filament\Resources\Transaksis\Pages\CreateTransaksi;
use App\Filament\Resources\Transaksis\Pages\EditTransaksi;
use App\Filament\Resources\Transaksis\Pages\ListTransaksis;
use App\Filament\Exports\TransaksiExporter;
use App\Models\Transaksi;
use App\Models\Stok;

use BackedEnum;
use UnitEnum;
use Illuminate\Database\Eloquent\Builder;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Placeholder;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\ExportAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\BulkAction;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Forms\Set;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Actions\Action;

class TransaksiResource extends Resource
{
    protected static ?string $model = Transaksi::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static UnitEnum|string|null $navigationGroup = 'Sirkulasi';
    protected static ?string $navigationLabel = 'Transaksi';
    protected static ?string $pluralModelLabel = 'Transaksi';
    protected static ?string $recordTitleAttribute = 'Transaksi';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Detail Transaksi')
                    ->schema([
                        DatePicker::make('tanggal')
                            ->required()
                            ->default(now()),

                        Select::make('tipe')
                            ->options([
                                'IN' => 'Barang Masuk (IN)',
                                'OUT' => 'Barang Keluar (OUT)',
                            ])
                            ->required()
                            ->reactive(),

                        Select::make('barang_id')
                            ->label('Barang')
                            ->relationship('barang', 'nama', fn (Builder $query) => $query->orderBy('nama'))
                            ->searchable()
                            ->preload()
                            ->required()
                            ->reactive(),

                        Select::make('lokasi_id')
                            ->label('Lokasi')
                            ->relationship('lokasi', 'nama', fn (Builder $query) => $query->orderBy('nama'))
                            ->searchable()
                            ->preload()
                            ->required()
                            ->reactive(),
                    ])->columns(2),

                Section::make('Jumlah')
                    ->schema([
                        //masih eror
                        Placeholder::make('stok_saat_ini')
                            ->label('Total Stok Barang')
                            ->content(function (Get $get) {
                                $barangId = $get('barang_id');
                                $lokasiId = $get('lokasi_id');

                                if (!$barangId || !$lokasiId) {
                                    return 'Pilih barang dan lokasi...';
                                }

                                $stok = Stok::where('barang_id', $barangId)
                                    ->where('lokasi_id', $lokasiId)
                                    ->first();

                                return $stok ? $stok->qty : 0;
                            })
                            ->hidden(fn (Get $get) => $get('tipe') !== 'OUT'),

                        TextInput::make('qty')
                            ->label('Kuantitas')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(function (Get $get) {
                                if ($get('tipe') !== 'OUT') {
                                    return 999999;
                                }

                                $barangId = $get('barang_id');
                                $lokasiId = $get('lokasi_id');

                                if (!$barangId || !$lokasiId) {
                                    return 0;
                                }

                                $stok = Stok::where('barang_id', $barangId)
                                    ->where('lokasi_id', $lokasiId)
                                    ->first();

                                return $stok ? $stok->qty : 0;
                            })
                            ->live(),

                        // TextInput::make('referensi')
                        //     ->label('Referensi (No. PO, No. WO, dll)')
                        //     ->maxLength(255),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tanggal')
                    ->date()
                    ->sortable(),
                TextColumn::make('barang.kode')
                    ->label('Kode Barang')
                    ->searchable(),
                TextColumn::make('barang.nama')
                    ->searchable(),
                TextColumn::make('lokasi.nama'),
                TextColumn::make('tipe')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'IN' => 'success',
                        'OUT' => 'danger',
                    }),
                TextColumn::make('qty')
                    ->numeric(),
                TextColumn::make('stok_sisa_setelah')
                    ->label('Stok Sisa (Lokasi)')
                    ->numeric(),
                TextColumn::make('barang.total_stok')
                    ->label('Total Stok')
                    ->numeric(),
                // TextColumn::make('user.name')
                //     ->label('User'),
                // TextColumn::make('referensi')
                //     ->searchable(),
            ])
            ->filters([
                Filter::make('tanggal')
                    ->form([
                        DatePicker::make('dari'),
                        DatePicker::make('sampai'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['dari'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal', '>=', $date),
                            )
                            ->when(
                                $data['sampai'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal', '<=', $date),
                            );
                    }),
                    // SelectFilter::make('all_data')
                    // ->label('Data')
                    // ->options([
                    //     'all' => 'All Data',
                    //     'filtered' => 'Filtered Only',
                    // ])
                    // ->default('filtered') // default normal
                    // ->query(function (Builder $query, $state) {
                    //     if ($state === 'all') {
                    //         return $query; // abaikan semua filter lain
                    //     }
                
                    //     return $query; // gunakan filter lain
                    // }),
                SelectFilter::make('barang')
                    ->relationship('barang', 'nama')
                    ->searchable(),
                SelectFilter::make('lokasi')
                    ->relationship('lokasi', 'nama'),
                SelectFilter::make('tipe')
                    ->options(['IN' => 'IN', 'OUT' => 'OUT']),
            ])
            ->actions([
                ViewAction::make(),
                DeleteBulkAction::make(),
            ])
            ->bulkActions([])
            ->defaultSort('tanggal', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTransaksis::route('/'),
            'create' => CreateTransaksi::route('/create'),
            'edit' => EditTransaksi::route('/{record}/edit'),
        ];
    }
}
