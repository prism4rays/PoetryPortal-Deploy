<?php
namespace App\Filament\Resources\PoetBooks;

use App\Filament\Resources\PoetBooks\Pages\CreatePoetBook;
use App\Filament\Resources\PoetBooks\Pages\EditPoetBook;
use App\Filament\Resources\PoetBooks\Pages\ListPoetBooks;
use App\Filament\Resources\PoetBooks\Pages\ViewPoetBook;
use App\Filament\Resources\PoetBooks\Schemas\PoetBookForm;
use App\Filament\Resources\PoetBooks\Schemas\PoetBookInfolist;
use App\Filament\Resources\PoetBooks\Tables\PoetBooksTable;
use App\Models\PoetBook;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PoetBookResource extends Resource
{
    protected static ?string $model = PoetBook::class;
	public static function canViewAny(): bool
	{
		return auth()->user()?->can('manage books') ?? false;
	}

	public static function canView(\Illuminate\Database\Eloquent\Model $record): bool
	{
		return auth()->user()?->can('manage books') ?? false;
	}

	public static function canCreate(): bool
	{
		return auth()->user()?->can('manage books') ?? false;
	}

	public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
	{
		return auth()->user()?->can('manage books') ?? false;
	}

	public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
	{
		return auth()->user()?->hasAnyRole([
			'Super Admin',
			'Administrator',
		]) ?? false;
	}

	public static function canDeleteAny(): bool
	{
		return auth()->user()?->hasAnyRole([
			'Super Admin',
			'Administrator',
		]) ?? false;
	}
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Verse';

    public static function form(Schema $schema): Schema
    {
        return PoetBookForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PoetBookInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PoetBooksTable::configure($table);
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
            'index' => ListPoetBooks::route('/'),
            'create' => CreatePoetBook::route('/create'),
            'view' => ViewPoetBook::route('/{record}'),
            'edit' => EditPoetBook::route('/{record}/edit'),
        ];
    }
}
