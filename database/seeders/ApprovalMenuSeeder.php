<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class ApprovalMenuSeeder extends Seeder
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
        $approval_role = "Approval Menu";

        $approval_authorities = DB::table('leave_hierarchy')->select('level_id')->distinct('level_id')->where('level_id', '!=', 'null')->get();
        foreach ($approval_authorities as $authority) {

            $employee = Employee::find($authority->level_id);
            if (!is_null($employee->roles_name)) {

                $role_names_array = explode(',', $employee->roles_name);
                $role_names_array[] = $approval_role;
                $roles = Role::whereIn('name', $role_names_array)->with('permissions')->get();
                $roles_name = $employee->roles_name . ',' . $approval_role;
                $add_permission = [];

                foreach ($roles as $role) {

                    $add_permission[] = $role->permissions;

                }

                $employee->syncPermissions($add_permission);

                DB::statement("update employees set roles_name='$roles_name' where emp_id='$employee->emp_id'");
                echo "applied on " . $employee->emp_name . ' as ' . $role->name;

            }else{

            }

        }
        echo "applied successfully on all employees";
    }
}
