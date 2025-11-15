<?php

namespace App\Filament\Resources\Transaksis\Pages;

use App\Filament\Resources\Transaksis\TransaksiResource;
use Filament\Actions\CreateAction;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;

class ListTransaksis extends ListRecords
{
    protected static string $resource = TransaksiResource::class;
    protected function getHeaderActions(): array
{
    $query = request()->query();

    return [
        Action::make('Export')
            ->url(url('/export?' . http_build_query($query))), 
        CreateAction::make(),
    ];
}

}
