<?php

namespace App\Filament\Resources\Poets\Pages;

use App\Filament\Resources\Poets\PoetResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePoet extends CreateRecord
{
    protected static string $resource = PoetResource::class;
}
