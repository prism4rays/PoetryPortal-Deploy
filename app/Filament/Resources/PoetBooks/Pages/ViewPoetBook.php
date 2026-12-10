<?php

namespace App\Filament\Resources\PoetBooks\Pages;

use App\Filament\Resources\PoetBooks\PoetBookResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPoetBook extends ViewRecord
{
    protected static string $resource = PoetBookResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
