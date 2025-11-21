<?php

namespace Database\Seeders;

use App\Models\EmployeeLeave;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeLeavesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $all_leaves_dates   =EmployeeLeave::select('id','created_at')->get();
        foreach ($all_leaves_dates as $key => $value){

            $date_array =explode(" ",$value->created_at);
            $id = $value->id;
            $old_date =$date_array[0];

           DB::statement("update employee_leaves set applied_at='" . $old_date . "' where id='".$id."'");

            echo "updated";
        }
        echo "updated all";
    }
}
