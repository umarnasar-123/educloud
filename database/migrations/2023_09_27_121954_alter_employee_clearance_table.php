<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterEmployeeClearanceTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('clearance_employees', function (Blueprint $table) {
            
            $table->integer('faculty_id')->default(0);
            $table->integer('department_id')->default(0);

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('clearance_employees', function (Blueprint $table) {
            $table->dropColumn('faculty_id');
            $table->dropColumn('department_id');
        });
    }
}
