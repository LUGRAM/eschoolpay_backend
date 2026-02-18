<?php

namespace App\Filament\Resources\FraisMensuelResource\Pages;

use App\Filament\Resources\FraisMensuelResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFraisMensuels extends ListRecords
{
    protected static string $resource = FraisMensuelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
