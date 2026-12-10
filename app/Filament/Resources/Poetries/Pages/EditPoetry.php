<?php

namespace App\Filament\Resources\Poetries\Pages;

use App\Filament\Resources\Poetries\PoetryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPoetry extends EditRecord
{
    protected static string $resource = PoetryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
