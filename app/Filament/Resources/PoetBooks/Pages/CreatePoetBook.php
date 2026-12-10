<?php

namespace App\Filament\Resources\PoetBooks\Pages;

use App\Filament\Resources\PoetBooks\PoetBookResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePoetBook extends CreateRecord
{
    protected static string $resource = PoetBookResource::class;
}
