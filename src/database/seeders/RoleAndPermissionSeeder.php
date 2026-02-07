<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndPermissionSeeder extends Seeder
{
    public function run()
    {
        // 1) define your permissions
        $perms = [
          'application.create',
          'application.edit',
          'application.delete',
          'application.clone',
          'application.submit',
          'application.review',
          'application.approve',
          'application.reject',
          'application.return',
          'application.view',
          'dashboard.view',
        ];
        foreach ($perms as $p) {
            Permission::firstOrCreate(['name' => $p, 'guard_name' => 'web']);
        }

        // 2) create roles
        $admin     = Role::firstOrCreate(['name' => 'admin']);
        $secretary = Role::firstOrCreate(['name' => 'secretary']);
        $committee = Role::firstOrCreate(['name' => 'committee']);
        $user      = Role::firstOrCreate(['name' => 'user']);

        // 3) assign permissions
        $admin->givePermissionTo($perms);
        $secretary->givePermissionTo([
          'application.create',
          'application.edit',
          'application.delete',
          'application.clone',
          'application.view',
        ]);
        $committee->givePermissionTo([
            'application.review',
            'application.approve',
            'application.reject',
            'application.return',
            'dashboard.view',
            'application.view',
        ]);
        // “user” role has no special app-level perms by default
    }
}