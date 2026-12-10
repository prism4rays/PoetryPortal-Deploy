<?php

namespace App\Filament\Resources\PoetBooks\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PoetBookInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('poet_id')
                    ->numeric(),
                TextEntry::make('title_urdu'),
                TextEntry::make('title_english')
                    ->placeholder('-'),
                TextEntry::make('slug'),
                TextEntry::make('description_urdu')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('description_english')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('year')
                    ->placeholder('-'),
                ImageEntry::make('cover_image')
                    ->placeholder('-'),
                IconEntry::make('is_featured')
                    ->boolean(),
                IconEntry::make('is_published')
                    ->boolean(),
                TextEntry::make('meta_title')
                    ->placeholder('-'),
                TextEntry::make('meta_description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('views')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
