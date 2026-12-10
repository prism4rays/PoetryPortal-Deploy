<?php

namespace App\Filament\Resources\Poetries\Pages;

use App\Filament\Resources\Poetries\PoetryResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePoetry extends CreateRecord
{
    protected static string $resource = PoetryResource::class;
}
