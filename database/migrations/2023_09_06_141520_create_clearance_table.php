<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClearanceTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('clearance_employees', function (Blueprint $table) {
            $table->id();
            $table->mediumInteger('emp_id');
            $table->string('emp_name',191);
            $table->string('father_name',191);
            $table->tinyInteger('designation_id');
            $table->string('cell_no',100);
            $table->string('permanent_address',255);
            $table->string('last_working_date',191);
            $table->string('exit_interview_date',191);
            $table->string('emp_undertake_date',191);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('clearance_employees');
    }
}
