<?php

namespace App\Filament\Resources\PoetBooks\Pages;

use App\Filament\Resources\PoetBooks\PoetBookResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditPoetBook extends EditRecord
{
    protected static string $resource = PoetBookResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
