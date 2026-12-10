<?php
namespace App\Filament\Resources\Poets;

use App\Filament\Resources\Poets\Pages;
use App\Filament\Resources\Poets\Pages\CreatePoet;
use App\Filament\Resources\Poets\Pages\EditPoet;
use App\Filament\Resources\Poets\Pages\ListPoets;
use App\Filament\Resources\Poets\Schemas\PoetForm;
use App\Filament\Resources\Poets\Tables\PoetsTable;

use App\Models\Poet;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PoetResource extends Resource
{
    protected static ?string $model = Poet::class;

	protected static bool $shouldRegisterNavigation = true;


    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PoetForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PoetsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPoets::route('/'),
            'create' => CreatePoet::route('/create'),
            'edit' => EditPoet::route('/{record}/edit'),
        ];
    }
}
