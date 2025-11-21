<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccProgramTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acc_program', function (Blueprint $table) {
            $table->id();
            $table->string('company_code')->nullable();
            $table->string('company_name')->nullable();
            $table->string('project_code')->nullable();
            $table->string('project_name')->nullable();
            $table->string('faculty_code')->nullable();
            $table->string('faculty_name')->nullable();
            $table->string('institute_code')->nullable();
            $table->string('institute_name')->nullable();
            $table->string('dept_group_code')->nullable();
            $table->string('dept_group_name')->nullable();
            $table->string('department_code')->nullable();
            $table->string('department_name')->nullable();
            $table->string('program_code')->nullable();
            $table->string('program_name')->nullable();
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
        Schema::dropIfExists('acc_program');
    }
}
