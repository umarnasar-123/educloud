<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class GeneralRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $employees = Employee::where('emp_status','Active')->get();

        foreach ($employees as $employee){

            $role   =Role::where('name','General Employee')->with('permissions')->first();

            $employee->syncPermissions($role->permissions);

            DB::statement("update employees set roles_name='$role->name' where emp_id='$employee->emp_id'");

            echo "applied on ".$employee->emp_name;

        }
        echo "applied successfully on all employees";

    }
}
