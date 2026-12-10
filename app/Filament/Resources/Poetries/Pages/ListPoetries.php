<?php

namespace App\Filament\Resources\Poetries\Pages;

use App\Filament\Resources\Poetries\PoetryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPoetries extends ListRecords
{
    protected static string $resource = PoetryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
