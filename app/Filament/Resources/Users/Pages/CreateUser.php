<?php
namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected array $roleIdsToSync = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->roleIdsToSync = UserResource::validateRoleSelection(
            $data['roles'] ?? []
        );

        unset($data['roles']);

        return $data;
    }

    protected function afterCreate(): void
    {
        UserResource::syncValidatedRoles(
            $this->record,
            $this->roleIdsToSync
        );
    }
}