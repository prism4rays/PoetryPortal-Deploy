<?php

namespace App\Filament\Resources\PoetBooks\Pages;

use App\Filament\Resources\PoetBooks\PoetBookResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPoetBooks extends ListRecords
{
    protected static string $resource = PoetBookResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
