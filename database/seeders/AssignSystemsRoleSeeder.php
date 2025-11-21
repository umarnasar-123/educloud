<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class AssignSystemsRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $employees = Employee::where('emp_status','Active')->where('emp_id',1005212)->get();

        foreach ($employees as $employee){

            $roles   =Role::with('permissions')->get();

            foreach ($roles as $role){

                $employee->syncPermissions($role->permissions);

                DB::statement("update employees set roles_name='$role->name' where emp_id='$employee->emp_id'");

                echo "applied on ".$employee->emp_name.' as '.$role->name;
            }


        }
        echo "applied successfully on all employees as ";
    }
}
