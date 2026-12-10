<?php
namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Administration';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';

    public static function canViewAny(): bool
    {
        return auth()->user()?->can('manage users') ?? false;
    }

    public static function canView(Model $record): bool
    {
        return auth()->user()?->can('manage users') ?? false;
    }

    public static function canCreate(): bool
    {
        $actor = auth()->user();

        return $actor?->can('manage users')
            && $actor->can('assign user roles');
    }

    public static function canEdit(Model $record): bool
    {
        $actor = auth()->user();

        if (! $actor?->can('manage users')) {
            return false;
        }

        // Only a Super Admin may edit a Super Admin account.
        if ($record->hasRole('Super Admin')) {
            return $actor->hasRole('Super Admin');
        }

        return true;
    }

    public static function canDelete(Model $record): bool
    {
        $actor = auth()->user();

        if (! $actor?->can('manage users')) {
            return false;
        }

        // Only a Super Admin may delete a Super Admin account.
        if ($record->hasRole('Super Admin')) {
            return $actor->hasRole('Super Admin');
        }

        return true;
    }

    /**
     * Disable bulk deletion until a protected-record-aware
     * bulk deletion workflow is implemented.
     */
    public static function canDeleteAny(): bool
    {
        return false;
    }

    /**
     * Role options available to the current user.
     */
    public static function getAssignableRoleOptions(): array
    {
        $actor = auth()->user();

        if (! $actor?->can('assign user roles')) {
            return [];
        }

        $query = Role::query()
            ->where('guard_name', 'web');

        if (! $actor->hasRole('Super Admin')) {
            $query->where('name', '!=', 'Super Admin');
        }

        return $query
            ->orderBy('name')
            ->pluck('name', 'id')
            ->all();
    }

    /**
     * Validate submitted role IDs before saving a user.
     *
     * Returns validated role IDs.
     */
    public static function validateRoleSelection(
        mixed $roleIds,
        ?User $target = null
    ): array {
        $actor = auth()->user();

        if (! $actor?->can('assign user roles')) {
            throw new AuthorizationException(
                'You are not authorized to assign user roles.'
            );
        }

        $validated = Validator::make(
            ['roles' => $roleIds],
            [
                'roles' => ['required', 'array', 'min:1'],
                'roles.*' => ['required', 'integer', 'distinct'],
            ]
        )->validate();

        $ids = array_map('intval', $validated['roles']);

        $roles = Role::query()
            ->where('guard_name', 'web')
            ->whereIn('id', $ids)
            ->get();

        if ($roles->count() !== count($ids)) {
            throw ValidationException::withMessages([
                'roles' => 'One or more selected roles are invalid.',
            ]);
        }

        $assigningSuperAdmin = $roles->contains(
            fn (Role $role): bool => $role->name === 'Super Admin'
        );

        if ($assigningSuperAdmin && ! $actor->hasRole('Super Admin')) {
            throw new AuthorizationException(
                'Only a Super Admin can assign the Super Admin role.'
            );
        }

        if ($target?->hasRole('Super Admin') && ! $actor->hasRole('Super Admin')) {
            throw new AuthorizationException(
                'You cannot modify a Super Admin account.'
            );
        }

        // Protect the current Super Admin from accidental self-demotion.
        if (
            $target
            && $target->is($actor)
            && $target->hasRole('Super Admin')
            && ! $assigningSuperAdmin
        ) {
            throw ValidationException::withMessages([
                'roles' => 'You cannot remove your own Super Admin role.',
            ]);
        }

        // Never allow the last Super Admin account to lose its role.
        if (
            $target?->hasRole('Super Admin')
            && ! $assigningSuperAdmin
        ) {
            $superAdminCount = User::query()
                ->whereHas('roles', function ($query) {
                    $query->where('name', 'Super Admin')
                        ->where('guard_name', 'web');
                })
                ->count();

            if ($superAdminCount <= 1) {
                throw ValidationException::withMessages([
                    'roles' => 'At least one Super Admin account must remain.',
                ]);
            }
        }

        return $ids;
    }

    /**
     * Synchronize roles after validation.
     */
    public static function syncValidatedRoles(
        User $user,
        array $roleIds
    ): void {
        $user->syncRoles($roleIds);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->required()
                ->maxLength(255),

            TextInput::make('email')
                ->email()
                ->required()
                ->unique(ignoreRecord: true),

            TextInput::make('password')
                ->password()
                ->revealable()
                ->required(fn (string $operation): bool => $operation === 'create')
                ->dehydrated(fn (?string $state): bool => filled($state))
                ->maxLength(255),

            Select::make('roles')
                ->label('Roles')
                ->multiple()
                ->options(fn (): array => static::getAssignableRoleOptions())
                ->afterStateHydrated(
                    function (Select $component, ?User $record): void {
                        if ($record) {
                            $component->state(
                                $record->roles()
                                    ->pluck('roles.id')
                                    ->all()
                            );
                        }
                    }
                )
                ->preload()
                ->searchable()
                ->required()
                ->helperText(
                    'Only a Super Admin can assign or revoke the Super Admin role.'
                ),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')
                ->searchable()
                ->sortable(),

            TextColumn::make('email')
                ->searchable(),

            TextColumn::make('roles.name')
                ->badge(),

            TextColumn::make('created_at')
                ->dateTime()
                ->sortable(),
        ])->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}