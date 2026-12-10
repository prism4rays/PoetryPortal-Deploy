<?php
namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected array $roleIdsToSync = [];

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->roleIdsToSync = UserResource::validateRoleSelection(
            $data['roles'] ?? [],
            $this->record
        );

        unset($data['roles']);

        return $data;
    }

    protected function afterSave(): void
    {
        UserResource::syncValidatedRoles(
            $this->record,
            $this->roleIdsToSync
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}