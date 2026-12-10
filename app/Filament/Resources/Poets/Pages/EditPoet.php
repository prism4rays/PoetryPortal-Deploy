<?php

namespace App\Filament\Resources\Poets\Pages;

use App\Filament\Resources\Poets\PoetResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPoet extends EditRecord
{
    protected static string $resource = PoetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
