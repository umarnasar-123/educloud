<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();


        Permission::create(['name' => 'dashboard-list' ]);
        Permission::create(['name' => 'leave-listing-list' ]);
        Permission::create(['name' => 'phone-ext-list' ]);
        Permission::create(['name' => 'pay-slip-list' ]);
        Permission::create(['name' => 'my-profile-list' ]);
        Permission::create(['name' => 'hr-policies-list' ]);
        Permission::create(['name' => 'logout-list' ]);


        $role = Role::create(['name' => 'General Employee']);
        $role->givePermissionTo(Permission::all());

    }
}
