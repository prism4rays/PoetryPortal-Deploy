<?php

namespace App\Filament\Resources\Poets\Pages;

use App\Filament\Resources\Poets\PoetResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPoets extends ListRecords
{
    protected static string $resource = PoetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
