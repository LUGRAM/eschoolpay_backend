<?php

namespace App\Filament\Resources\FraisMensuelResource\Pages;

use App\Filament\Resources\FraisMensuelResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFraisMensuel extends EditRecord
{
    protected static string $resource = FraisMensuelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
