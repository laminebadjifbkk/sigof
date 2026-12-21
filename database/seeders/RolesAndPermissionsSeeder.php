<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'articles.view',
            'articles.create',
            'articles.update-own',
            'articles.update-any',
            'articles.submit-review',
            'articles.publish',
            'articles.delete',
            'users.manage',
            'roles.manage',
            'settings.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $roles = [
            'super-admin' => $permissions,
            'administrateur' => [
                'articles.view',
                'articles.create',
                'articles.update-any',
                'articles.submit-review',
                'articles.publish',
                'articles.delete',
                'users.manage',
                'settings.manage',
            ],
            'redacteur-en-chef' => [
                'articles.view',
                'articles.create',
                'articles.update-any',
                'articles.submit-review',
                'articles.publish',
            ],
            'redacteur' => [
                'articles.view',
                'articles.create',
                'articles.update-own',
                'articles.submit-review',
            ],
            'lecteur' => [
                'articles.view',
            ],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::findOrCreate($roleName, 'web');
            $role->syncPermissions($rolePermissions);
        }

        $superAdmin = User::find(1);

        if (!$superAdmin) {
            throw new RuntimeException(
                'Impossible de trouver le compte utilisateur ID 1.'
            );
        }

        $superAdmin->assignRole('super-admin');

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
