<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        DB::transaction(function () {

            // Preserve existing role IDs while standardizing names.
            $renames = [
                'contributor' => 'Contributor',
                'lover' => 'Lover',
                'moderator' => 'Moderator',
                'poet' => 'Poet',
            ];

            foreach ($renames as $old => $new) {
                Role::where('guard_name', 'web')
                    ->where('name', $old)
                    ->update(['name' => $new]);
            }

            // Master permission list (alphabetical order).
            $permissions = [
                'access admin panel',
                'assign user roles',
                'create poetry',
                'edit all poetry',
                'edit own poetry',
                'manage articles',
                'manage books',
                'manage comments',
                'manage poets',
                'manage reports',
                'manage roles',
                'manage settings',
                'manage users',
                'manage poetry structure',
                'moderate comments',
                'moderate replies',
                'publish poetry',
                'review poetry',
                'save favorites',
                'submit articles',
                'view reports',
                'view research tools',
            ];

            foreach ($permissions as $permission) {
                Permission::findOrCreate($permission, 'web');
            }

            // Role permissions (each list in alphabetical order).
            $rolePermissions = [

                // Full system access.
                'Super Admin' => $permissions,

                'Administrator' => [
                    'access admin panel',
                    'assign user roles',
                    'create poetry',
                    'edit all poetry',
                    'manage articles',
                    'manage books',
                    'manage comments',
                    'manage poets',
                    'manage reports',
                    'manage settings',
                    'manage users',
                    'manage poetry structure',
                    'moderate comments',
                    'moderate replies',
                    'publish poetry',
                    'review poetry',
                    'view reports',
                    'view research tools',
                ],

                'Contributor' => [
                    'create poetry',
                    'edit own poetry',
                    'save favorites',
                    'submit articles',
                ],

                'Lover' => [
                    'save favorites',
                ],

                'Moderator' => [
                    'access admin panel',
                    'manage comments',
                    'manage reports',
                    'moderate comments',
                    'moderate replies',
                    'view reports',
                ],

                'Poet' => [
                    'create poetry',
                    'edit own poetry',
                    'save favorites',
                    'view research tools',
                ],

                'Poetry Editor' => [
                    'access admin panel',
                    'create poetry',
                    'edit all poetry',
                    'manage books',
                    'manage comments',
                    'manage poets',
                    'manage poetry structure',
                    'moderate comments',
                    'moderate replies',
                    'publish poetry',
                    'review poetry',
                ],
            ];

            foreach ($rolePermissions as $roleName => $grants) {
                $role = Role::findOrCreate($roleName, 'web');

                $role->syncPermissions($grants);
            }
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}