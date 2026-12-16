<?php

namespace App\Filament\Resources\VaksinResource\Pages;

use App\Filament\Resources\VaksinResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListVaksins extends ListRecords
{
    protected static string $resource = VaksinResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Vaksin')
                ->icon('heroicon-o-plus-circle')
                ->modalHeading('Tambah Layanan Vaksin Baru')
                ->modalWidth('md'),
        ];
    }
}