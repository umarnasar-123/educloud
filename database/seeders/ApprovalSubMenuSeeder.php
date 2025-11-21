<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\ModelHasPermission;
use App\Models\RoleHasPermission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class ApprovalSubMenuSeeder extends Seeder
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

        /*add approval menu to authority*/
        $approval_role = "Approval Menu";
        $employees = Employee::where('roles_name', 'like', "%Approval Menu%")->get();
        $permissions    = RoleHasPermission::whereIn('role_id',[1,61])->pluck('permission_id');
        if($employees){

            try {

                foreach ($employees as $employee) {
                    $employee->syncPermissions($permissions);
                    echo "applied on " . $employee->emp_name. "</br";

                }

            }catch (\Exception $e) {
                    $this->command->error("SQL Error: " . $e->getMessage() . "\n");
                    dd($employee);
            }

        }

        echo "Applied On All";
    }
}
