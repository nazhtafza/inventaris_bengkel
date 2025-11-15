<?php

namespace App\Filament\Resources\Barangs;

use App\Filament\Resources\Barangs\Pages\CreateBarang;
use App\Filament\Resources\Barangs\Pages\EditBarang;
use App\Filament\Resources\Barangs\Pages\ListBarangs;
use App\Filament\Resources\Barangs\Schemas\BarangForm;
use App\Filament\Resources\Barangs\Tables\BarangsTable;
use App\Models\Barang;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class BarangResource extends Resource
{
    protected static ?string $model = Barang::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static UnitEnum|string|null $navigationGroup = 'Master';
    protected static ?string $navigationLabel = 'Barang';
    protected static ?string $pluralModelLabel = 'Barang';
    protected static ?string $recordTitleAttribute = 'Barang';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                TextInput::make('kode')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('nama')
                    ->required()
                    ->maxLength(255),
               TextInput::make('satuan')
                    ->required()
                    ->maxLength(255),
                TextInput::make('min_stock')
                    ->required()
                    ->numeric()
                    ->default(0),
                    TextInput::make('total_stok')
                    ->required()
                    ->numeric()
                    ->disabled()
                    ->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            TextColumn::make('kode')
                ->searchable(),
            TextColumn::make('nama')
                ->searchable(),
            TextColumn::make('satuan'),
            TextColumn::make('total_stok')
                ->label('Total Stok')
                ->numeric(),
            TextColumn::make('min_stock')
                ->label('Min. Stok')
                ->numeric(),
            // Notifikasi jika stok di bawah minimum
           IconColumn::make('status')
                ->label('Status')
                ->boolean()
                ->getStateUsing(fn (Barang $record): bool => $record->total_stok < $record->min_stock)
                ->trueIcon('heroicon-o-exclamation-triangle')
                ->trueColor('danger')
                ->falseIcon('heroicon-o-check-circle')
                ->falseColor('success'),
            
        ])
        ->filters([
            //
        ])
        ->actions([
            EditAction::make(),
            ViewAction::make(),
        ])
        ->bulkActions([
            BulkActionGroup::make([
            DeleteBulkAction::make(),
            ]),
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
            'index' => ListBarangs::route('/'),
            'create' => CreateBarang::route('/create'),
            'edit' => EditBarang::route('/{record}/edit'),
        ];
    }
}
