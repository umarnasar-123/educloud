<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\WebMenu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class GeneralSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
//        $employees = Employee::where('emp_id', '1005713')->with('department', 'designation')->get();

        $employees = Employee::where('emp_status','Active')->get();
        foreach ($employees as $employee) {
            $main_module_permission = Permission::where('module_id', 1)->pluck('id')->toArray();
            $sub_module_permission = Permission::where('module_id', 2)->pluck('id')->toArray();

            $modules_permissions = Permission::where('module_id', 260)->pluck('id')->toArray();
//        dd($main_module_permission,$sub_module_permission,$modules_permissions);
            $employee_permissions_exisist = $employee->permissions->pluck('id')->toArray();
            $syncPermissions = array_merge($main_module_permission, $sub_module_permission, $modules_permissions, $employee_permissions_exisist);
            $employee->syncPermissions($syncPermissions);
            echo " Completed Successfully ".$employee->emp_id;
        }
        echo "   Completely Generated";


    }
}
