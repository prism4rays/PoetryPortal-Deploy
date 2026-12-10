<?php
namespace App\Filament\Resources\PoetBooks\Schemas;
use App\Enums\PoetryLayoutType;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PoetBookForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('poet_id')
                    ->required()
                    ->numeric(),
                TextInput::make('title_urdu')
                    ->required(),
                TextInput::make('title_english')
                    ->default(null),
                TextInput::make('slug')
                    ->required(),
                Textarea::make('description_urdu')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('description_english')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('year')
                    ->default(null),
				Select::make('default_layout_type')
					->label('Default poetry layout')
					->options(PoetryLayoutType::options())
					->default('auto')
					->required()
					->helperText(
						'Automatic lets each poem use its own genre and structure. A selected layout becomes the default for poems in this book.'
					),
                FileUpload::make('cover_image')
                    ->image(),
                Toggle::make('is_featured')
                    ->required(),
                Toggle::make('is_published')
                    ->required(),
                TextInput::make('meta_title')
                    ->default(null),
                Textarea::make('meta_description')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('views')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
