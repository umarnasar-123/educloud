<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SystemsRoleSeeder extends Seeder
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

        $collection = collect([
            'permission',
            'role',
            'assign-role',
        ]);

        $collection->each(function ($item, $key) {
            // create permissions for each collection item
            Permission::create(['name' => $item.'-list' ]);
            Permission::create(['name' => $item.'-create' ]);
            Permission::create(['name' => $item.'-edit' ]);
            Permission::create(['name' => $item.'-delete' ]);
        });

        $role = Role::create(['name' => 'Systems']); //create role
        $permissions    =Permission::where('id','>',7)->get();

        $role->givePermissionTo($permissions); //assign permissions
        $employees = Employee::where('emp_status','Active')->where('emp_id',1005212)->get();

        foreach ($employees as $employee){

            $role   =Role::where('name','Systems')->with('permissions')->first();

            $employee->syncPermissions($role->permissions);

            DB::statement("update employees set roles_name='$role->name' where emp_id='$employee->emp_id'");

            echo "applied on ".$employee->emp_name;

        }
        echo "applied successfully on all employees as ".$role->name;
    }
}
